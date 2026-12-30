<?php
// Grau Bike - almacén de productos. Única capa que conoce el JSON (para migrar a MySQL).

defined('GRAU_DATA_DIR') || define('GRAU_DATA_DIR', __DIR__ . '/../data');

const CATEGORIAS = [
    'Bicicletas',
    'Cuadros y horquillas',
    'Ruedas y masas',
    'Cubiertas y cámaras',
    'Manubrios y stems',
    'Puños y cintas',
    'Asientos',
    'Caños de asiento',
    'Pedales',
    'Transmisión',
    'Frenos',
    'Cables y fundas',
    'Cascos',
    'Indumentaria',
    'Luces',
    'Infladores',
    'Candados',
    'Bolsos y portaequipajes',
    'Caramañolas y portacaramañolas',
    'Herramientas',
    'Lubricantes y limpieza',
    'Mantenimiento',
    'Accesorios',
];

// Con 1 a esta cantidad se avisa "últimas unidades"
const ULTIMAS_UNIDADES = 3;

function productos_listar(): array
{
    return con_candado(LOCK_SH, fn() => leer_almacen()['productos']);
}

// Alta si $id es null (queda primero). $imagenAnterior recibe la imagen reemplazada.
function producto_guardar(array $datos, ?int $id, ?string &$imagenAnterior = null): array
{
    $datos = array_intersect_key($datos, array_flip(['nombre', 'descripcion', 'precio', 'imagen', 'emoji', 'categoria', 'precio_oferta', 'promo', 'oferta_hasta', 'cantidad']));

    return con_candado(LOCK_EX, function () use ($datos, $id, &$imagenAnterior) {
        $almacen = leer_almacen();
        if ($id === null) {
            $producto = ['id' => $almacen['siguiente_id']++] + $datos
                + ['nombre' => '', 'descripcion' => '', 'precio' => '', 'imagen' => '', 'emoji' => '🚲',
                    'categoria' => '', 'precio_oferta' => '', 'promo' => '', 'oferta_hasta' => '', 'cantidad' => ''];
            array_unshift($almacen['productos'], $producto);
        } else {
            $i = buscar_indice($almacen['productos'], $id);
            if ($i === null) {
                throw new OutOfBoundsException('Producto inexistente');
            }
            $imagenAnterior = $almacen['productos'][$i]['imagen'] ?? '';
            // Los campos que no llegan se conservan
            $producto = array_replace($almacen['productos'][$i], $datos);
            $almacen['productos'][$i] = $producto;
        }
        escribir_almacen($almacen);
        return $producto;
    });
}

// Devuelve el producto eliminado, o null si no existe
function producto_eliminar(int $id): ?array
{
    return con_candado(LOCK_EX, function () use ($id) {
        $almacen = leer_almacen();
        $i = buscar_indice($almacen['productos'], $id);
        if ($i === null) {
            return null;
        }
        [$eliminado] = array_splice($almacen['productos'], $i, 1);
        escribir_almacen($almacen);
        return $eliminado;
    });
}

// Misma regla que precioNumerico() de assets/js/catalogo.js
function precio_numero(string $precio): ?float
{
    $limpio = str_replace(',', '.', preg_replace('/[^0-9,]/', '', $precio));
    if (!is_numeric($limpio)) {
        return null;
    }
    $n = (float) $limpio;
    return is_finite($n) && $n > 0 ? $n : null;
}

// Vale todo el día indicado, según la hora de Mendoza
function fecha_vigente(string $hasta): bool
{
    if ($hasta === '') {
        return true;
    }
    $hoy = new DateTimeImmutable('now', new DateTimeZone('America/Argentina/Mendoza'));
    return $hoy->format('Y-m-d') <= $hasta;
}

// Producto con los campos de oferta y stock completos y su estado calculado
function producto_publico(array $p): array
{
    $p += ['categoria' => '', 'precio_oferta' => '', 'promo' => '', 'oferta_hasta' => '', 'cantidad' => ''];
    $precio = precio_numero((string) ($p['precio'] ?? ''));
    $oferta = precio_numero((string) $p['precio_oferta']);
    $vigente = fecha_vigente((string) $p['oferta_hasta']);

    $p['oferta_activa'] = $vigente && $precio !== null && $oferta !== null && $oferta < $precio;
    $p['promo_activa'] = $vigente && $p['promo'] !== '';
    // El margen evita que el redondeo de los decimales reste un punto
    $p['descuento'] = $p['oferta_activa'] ? (int) floor(($precio - $oferta) * 100 / $precio + 1e-9) : 0;
    // cantidad '' = no se controla stock
    $p['sin_stock'] = $p['cantidad'] === 0;
    $p['ultimas'] = is_int($p['cantidad']) && $p['cantidad'] >= 1 && $p['cantidad'] <= ULTIMAS_UNIDADES;
    return $p;
}

// Aviso general del catálogo (clave opcional "aviso" del JSON)
function aviso_leer(): array
{
    $aviso = con_candado(LOCK_SH, fn() => leer_almacen()['aviso'] ?? []);
    return [
        'texto' => (string) ($aviso['texto'] ?? ''),
        'hasta' => (string) ($aviso['hasta'] ?? ''),
    ];
}

// Con texto vacío se quita el aviso
function aviso_guardar(string $texto, string $hasta): void
{
    con_candado(LOCK_EX, function () use ($texto, $hasta) {
        $almacen = leer_almacen();
        if ($texto === '') {
            unset($almacen['aviso']);
        } else {
            $almacen['aviso'] = ['texto' => $texto, 'hasta' => $hasta];
        }
        escribir_almacen($almacen);
    });
}

// Texto a mostrar, o '' si no hay aviso o ya venció
function aviso_vigente(): string
{
    $aviso = aviso_leer();
    return fecha_vigente($aviso['hasta']) ? $aviso['texto'] : '';
}

function buscar_indice(array $productos, int $id): ?int
{
    $i = array_search($id, array_column($productos, 'id'), true);
    return $i === false ? null : $i;
}

// El candado va en un archivo aparte porque el JSON se reemplaza con rename
function con_candado(int $modo, callable $accion): mixed
{
    $f = fopen(GRAU_DATA_DIR . '/productos.lock', 'c');
    if (!$f || !flock($f, $modo)) {
        throw new RuntimeException('No se puede bloquear el almacén de productos');
    }
    try {
        return $accion();
    } finally {
        flock($f, LOCK_UN);
        fclose($f);
    }
}

// Si el JSON falta o está dañado lanza excepción: nunca se reemplaza por uno vacío
function leer_almacen(): array
{
    $texto = @file_get_contents(GRAU_DATA_DIR . '/productos.json');
    if ($texto === false) {
        throw new RuntimeException('No se puede leer productos.json');
    }
    $almacen = json_decode($texto, true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($almacen) || !is_array($almacen['productos'] ?? null) || !is_int($almacen['siguiente_id'] ?? null)) {
        throw new RuntimeException('productos.json tiene un formato inválido');
    }
    return $almacen;
}

function escribir_almacen(array $almacen): void
{
    $destino = GRAU_DATA_DIR . '/productos.json';
    $temporal = $destino . '.' . bin2hex(random_bytes(4)) . '.tmp';
    $json = json_encode($almacen, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);

    if (file_put_contents($temporal, $json) === strlen($json)) {
        // En Windows el antivirus puede retener el archivo un instante: reintentar
        for ($i = 0; $i < 5; $i++) {
            if (@rename($temporal, $destino)) {
                return;
            }
            usleep(100000);
        }
    }
    @unlink($temporal);
    throw new RuntimeException('No se pudo guardar productos.json');
}
