<?php
// Grau Bike - alta, edición y baja de productos (POST: accion, csrf)
ini_set('display_errors', '0');
require_once __DIR__ . '/../includes/sesion.php';
require_once __DIR__ . '/../includes/almacen.php';

const FOTO_MAX_BYTES = 5 * 1024 * 1024;

// Texto validado de un campo del formulario
function campo(string $nombre, string $etiqueta, int $max, bool $obligatorio): string
{
    $valor = post_texto($nombre);
    if (!mb_check_encoding($valor, 'UTF-8')) {
        responder_error("El campo $etiqueta tiene caracteres inválidos.", 400);
    }
    $valor = trim(str_replace("\r\n", "\n", $valor));
    if ($obligatorio && $valor === '') {
        responder_error("Completá el campo $etiqueta.", 400);
    }
    if (mb_strlen($valor, 'UTF-8') > $max) {
        responder_error("El campo $etiqueta admite hasta $max caracteres.", 400);
    }
    return $valor;
}

// Fecha opcional en formato YYYY-MM-DD
function campo_fecha(string $nombre, string $etiqueta): string
{
    $valor = campo($nombre, $etiqueta, 10, false);
    if ($valor !== '' && (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $valor, $m)
        || !checkdate((int) $m[2], (int) $m[3], (int) $m[1]))) {
        responder_error("La fecha del campo $etiqueta no es válida.", 400);
    }
    return $valor;
}

// Cantidad disponible opcional: '' (sin control de stock) o entero de 0 a 9999
function campo_cantidad(string $nombre, string $etiqueta): int|string
{
    $valor = campo($nombre, $etiqueta, 20, false);
    if ($valor === '') {
        return '';
    }
    if (!preg_match('/^\d{1,4}$/D', $valor)) {
        responder_error("El campo $etiqueta tiene que ser un número entero de 0 a 9999.", 400);
    }
    return (int) $valor;
}

// Valida y guarda la foto subida. Devuelve su ruta relativa, o null si no se envió
function subir_foto(): ?string
{
    $foto = $_FILES['foto'] ?? null;
    if ($foto === null || $foto['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($foto['error'] === UPLOAD_ERR_INI_SIZE || $foto['error'] === UPLOAD_ERR_FORM_SIZE) {
        responder_error('La foto es demasiado grande (máximo 5 MB).', 413);
    }
    if ($foto['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($foto['tmp_name'])) {
        responder_error('No se pudo recibir la foto. Intentá de nuevo.', 400);
    }
    if (filesize($foto['tmp_name']) > FOTO_MAX_BYTES) {
        responder_error('La foto es demasiado grande (máximo 5 MB).', 413);
    }

    $tipos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($foto['tmp_name']);
    $info = @getimagesize($foto['tmp_name']);
    if (!isset($tipos[$mime]) || $info === false || $info['mime'] !== $mime) {
        responder_error('La foto debe ser una imagen JPG, PNG o WEBP.', 415);
    }

    $ruta = 'fotos/prod_' . bin2hex(random_bytes(12)) . '.' . $tipos[$mime];
    if (!move_uploaded_file($foto['tmp_name'], dirname(__DIR__) . '/' . $ruta)) {
        throw new RuntimeException('No se pudo mover la foto subida');
    }
    return $ruta;
}

// Borra solo fotos subidas desde el panel y que ya no use ningún producto
function borrar_foto_subida(string $ruta): void
{
    if (!preg_match('#^fotos/prod_[a-f0-9]+\.(jpg|png|webp)$#D', $ruta)) {
        return;
    }
    try {
        if (!in_array($ruta, array_column(productos_listar(), 'imagen'), true)) {
            @unlink(dirname(__DIR__) . '/' . $ruta);
        }
    } catch (Throwable $e) {
        // El cambio ya se guardó: solo queda una foto sin usar
        error_log('admin_productos (foto): ' . $e->getMessage());
    }
}

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        responder_error('Método no permitido.', 405);
    }
    if (!esta_logueado()) {
        responder_error('Tu sesión venció. Volvé a ingresar.', 401);
    }
    // Si se supera post_max_size, PHP entrega $_POST y $_FILES vacíos
    $limite = ini_parse_quantity((string) ini_get('post_max_size'));
    if ($limite > 0 && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > $limite) {
        responder_error('El envío es demasiado grande. Usá una foto de hasta 5 MB.', 413);
    }
    if (!verificar_csrf(post_texto('csrf'))) {
        responder_error('La página venció. Recargala e intentá de nuevo.', 403);
    }
    // Libera la sesión para no frenar otros pedidos durante la subida
    session_write_close();

    $accion = post_texto('accion');
    $textoId = post_texto('id');
    $id = null;
    if ($textoId !== '') {
        $id = filter_var($textoId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            responder_error('Producto inválido.', 400);
        }
    }

    if ($accion === 'eliminar') {
        if ($id === null) {
            responder_error('Falta indicar el producto.', 400);
        }
        $eliminado = producto_eliminar($id);
        if ($eliminado === null) {
            responder_error('El producto no existe.', 404);
        }
        borrar_foto_subida($eliminado['imagen'] ?? '');
        responder_json(['ok' => true]);
    }

    if ($accion === 'guardar_aviso') {
        aviso_guardar(campo('texto', 'texto del aviso', 120, false), campo_fecha('hasta', 'vigencia del aviso'));
        responder_json(['ok' => true]);
    }

    if ($accion !== 'guardar') {
        responder_error('Acción no válida.', 400);
    }

    $datos = [
        'nombre'      => campo('nombre', 'nombre', 100, true),
        'precio'      => campo('precio', 'precio', 40, false),
        'descripcion' => campo('descripcion', 'descripción', 500, true),
        'categoria'     => post_texto('categoria'),
        'precio_oferta' => campo('precio_oferta', 'precio de oferta', 40, false),
        'promo'         => campo('promo', 'promo', 30, false),
        'oferta_hasta'  => campo_fecha('oferta_hasta', 'vencimiento de la oferta'),
    ];
    // Si no llega se conserva el valor guardado; vacío quita el control de stock
    if (isset($_POST['cantidad'])) {
        $datos['cantidad'] = campo_cantidad('cantidad', 'cantidad disponible');
    }
    if ($datos['categoria'] !== '' && !in_array($datos['categoria'], CATEGORIAS, true)) {
        responder_error('Elegí una categoría de la lista.', 400);
    }
    if ($datos['precio_oferta'] !== '') {
        $precio = precio_numero($datos['precio']);
        $oferta = precio_numero($datos['precio_oferta']);
        if ($precio === null) {
            responder_error('Para cargar una oferta, primero poné el precio normal en números.', 400);
        }
        if ($oferta === null) {
            responder_error('El precio de oferta tiene que ser un número mayor que cero.', 400);
        }
        if ($oferta >= $precio) {
            responder_error('El precio de oferta tiene que ser menor que el precio normal.', 400);
        }
    }
    $foto = subir_foto();
    if ($foto !== null) {
        $datos['imagen'] = $foto;
    } elseif ($id === null) {
        responder_error('Elegí una foto para el producto.', 400);
    }

    $anterior = null;
    try {
        $producto = producto_guardar($datos, $id, $anterior);
    } catch (Throwable $e) {
        if ($foto !== null) {
            @unlink(dirname(__DIR__) . '/' . $foto);
        }
        if ($e instanceof OutOfBoundsException) {
            responder_error('El producto no existe.', 404);
        }
        throw $e;
    }
    if ($foto !== null && $anterior !== null) {
        borrar_foto_subida($anterior);
    }
    responder_json(['ok' => true, 'producto' => $producto]);
} catch (Throwable $e) {
    error_log('admin_productos: ' . $e->getMessage());
    responder_error('Error interno. Intentá más tarde.', 500);
}
