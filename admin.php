<?php
require_once __DIR__ . '/includes/sesion.php';
iniciar_sesion();
header('Cache-Control: no-store');
header('X-Frame-Options: DENY');

$configurado = admin_configurado();
$logueado = $configurado && esta_logueado();
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;

// Solo con sesión: categorías y aviso del catálogo
$categorias = [];
$aviso = ['texto' => '', 'hasta' => ''];
$avisoFallo = false;
if ($logueado) {
    try {
        require_once __DIR__ . '/includes/almacen.php';
        $categorias = CATEGORIAS;
        $aviso = aviso_leer();
    } catch (Throwable $e) {
        error_log('admin: ' . $e->getMessage());
        $avisoFallo = true;
    }
}
$esc = fn($texto) => htmlspecialchars((string) $texto, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

// Piezas que se repiten en los tres estados
$svg = 'viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"';
$btnTema = '<button type="button" class="btn-icono" data-tema-btn aria-label="Cambiar tema">'
  . '<svg class="ico-sol" ' . $svg . '><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>'
  . '<svg class="ico-luna" ' . $svg . '><path d="M20.5 14.5A8.5 8.5 0 0 1 9.5 3.5a8.5 8.5 0 1 0 11 11z"/></svg>'
  . '</button>';
$logo = '<img class="logo-claro" src="assets/img/logo-claro.webp" alt="%1$s">'
  . '<img class="logo-oscuro" src="assets/img/logo-oscuro.webp" alt="%1$s">';
$volver = '<a class="volver" href="index.php"><svg ' . $svg . '><path d="M19 12H5M11 6l-6 6 6 6"/></svg>Volver al sitio</a>';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#f6f7f7">
  <meta name="robots" content="noindex, nofollow">
  <meta http-equiv="Content-Security-Policy" content="default-src 'self'; img-src 'self' data: https: blob:; style-src 'self' 'unsafe-inline'; script-src 'self' 'unsafe-inline'; connect-src 'self';">
  <title>Administración | Grau Bike</title>
  <link rel="icon" type="image/png" href="assets/img/favicon.png">
  <link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">
  <link rel="stylesheet" href="assets/css/base.css">
  <link rel="stylesheet" href="assets/css/admin.css">
  <script src="assets/js/tema.js"></script>
</head>
<body>
<?php if (!$configurado): ?>
  <main class="acceso">
    <div class="acceso-tema"><?= $btnTema ?></div>
    <div class="acceso-caja">
      <div class="acceso-logo"><?= sprintf($logo, 'Grau Bike') ?></div>
      <h1>Administrar el catálogo</h1>
      <div class="acceso-panel">
        <p>Todavía no hay una clave definida.</p>
        <p>Ejecutá <code>php generar-hash.php</code> en la terminal, dentro de la carpeta del sitio, y volvé a cargar esta página.</p>
      </div>
      <?= $volver ?>
    </div>
  </main>
<?php elseif (!$logueado): ?>
  <main class="acceso">
    <div class="acceso-tema"><?= $btnTema ?></div>
    <div class="acceso-caja">
      <div class="acceso-logo"><?= sprintf($logo, 'Grau Bike') ?></div>
      <h1>Administrar el catálogo</h1>
      <form id="loginForm" class="acceso-panel" novalidate>
        <input type="text" name="usuario" value="admin" autocomplete="username" hidden>
        <div class="campo">
          <label for="clave">Clave</label>
          <div class="clave-fila">
            <input id="clave" name="clave" type="password" autocomplete="current-password" autofocus required aria-describedby="loginError">
            <button id="verClave" class="btn-icono" type="button" aria-controls="clave" aria-label="Mostrar clave">
              <svg class="ico-ver" <?= $svg ?>><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
              <svg class="ico-ocultar" <?= $svg ?>><path d="M9.9 5.2A10 10 0 0 1 12 5c6.5 0 10 7 10 7a18 18 0 0 1-2.4 3.3M6.6 6.6A17 17 0 0 0 2 12s3.5 7 10 7a9.7 9.7 0 0 0 5.4-1.6M9.9 9.9a3 3 0 0 0 4.2 4.2M3 3l18 18"/></svg>
            </button>
          </div>
        </div>
        <div id="loginError" class="error" role="alert"></div>
        <button id="ingresar" class="btn btn-principal" type="submit">Ingresar</button>
      </form>
      <?= $volver ?>
    </div>
  </main>
  <script>window.GRAU_CSRF = <?= json_encode(token_csrf(), $jsonFlags) ?>;</script>
  <script src="assets/js/admin-login.js" defer></script>
<?php else: ?>
  <a class="saltar" href="#contenidoPanel">Saltar al contenido</a>
  <header class="cabecera">
    <div class="contenido">
      <div class="marca">
        <?= sprintf($logo, '') ?>
        <span>Grau Bike</span>
      </div>
      <a class="btn accion-cabecera" href="catalogo.php" target="_blank" rel="noopener">
        <svg <?= $svg ?>><path d="M14 4h6v6M20 4l-9 9M19 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h5"/></svg>
        <span>Ver catálogo</span>
      </a>
      <?= $btnTema ?>
      <button id="salir" class="btn accion-cabecera" type="button">
        <svg <?= $svg ?>><path d="M9 4H5a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h4M16 8l4 4-4 4M20 12H9"/></svg>
        <span>Salir</span>
      </button>
    </div>
  </header>

  <main id="contenidoPanel">
    <div class="franja">
      <div class="contenido panel-ancho">
        <div class="titulo-fila">
          <h1>Productos</h1>
          <button id="agregar" class="btn btn-principal" type="button">
            <svg <?= $svg ?>><path d="M12 5v14M5 12h14"/></svg>
            Agregar producto
          </button>
        </div>
        <div class="campo">
          <label for="buscador">Buscar producto</label>
          <input id="buscador" type="search" placeholder="Nombre o descripción" autocomplete="off">
        </div>
        <p id="contador" class="contador" aria-live="polite"></p>
      </div>
    </div>

    <div class="contenido panel-ancho listado">
      <details class="aviso-bloque">
        <summary>Aviso del catálogo <span id="avisoEstado"></span></summary>
        <form id="formAviso" novalidate>
<?php if ($avisoFallo): ?>
          <p class="error">No se pudo leer el aviso actual.</p>
<?php endif; ?>
          <div class="campo">
            <label for="avisoTexto">Texto</label>
            <input id="avisoTexto" type="text" maxlength="120" autocomplete="off" aria-describedby="avisoAyuda" value="<?= $esc($aviso['texto'] ?? '') ?>">
            <p id="avisoAyuda" class="ayuda">Se muestra en una franja arriba del catálogo. Hasta 120 caracteres.</p>
          </div>
          <div class="campo">
            <label for="avisoHasta">Válido hasta (opcional)</label>
            <input id="avisoHasta" type="date" value="<?= $esc($aviso['hasta'] ?? '') ?>">
          </div>
          <div id="errorAviso" class="error" role="alert"></div>
          <div class="dialogo-acciones">
            <button id="quitarAviso" class="btn btn-linea" type="button">Quitar</button>
            <button id="guardarAviso" class="btn btn-principal" type="submit">Guardar</button>
          </div>
        </form>
      </details>
      <div id="cargando" class="estado" role="status">
        <span class="girando" aria-hidden="true"></span>
        <p>Cargando productos...</p>
      </div>
      <div id="errorCarga" class="estado" role="alert" hidden>
        <p id="errorCargaTexto" class="error"></p>
        <button id="reintentar" class="btn btn-linea" type="button">Reintentar</button>
      </div>
      <div id="vacio" class="estado" hidden>
        <h2>Todavía no hay productos</h2>
        <p>Cargá el primero con su foto y va a aparecer en el catálogo.</p>
        <button id="agregarPrimero" class="btn btn-principal" type="button">Agregar el primer producto</button>
      </div>
      <div id="sinResultados" class="estado" hidden>
        <h2>Sin resultados</h2>
        <p>No se encontraron productos con esa búsqueda.</p>
        <button id="borrarBusqueda" class="btn btn-linea" type="button">Borrar búsqueda</button>
      </div>
      <ul id="lista" class="lista" hidden></ul>
    </div>
  </main>

  <template id="tplSinFoto">
    <svg class="sin-foto" <?= $svg ?>><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="1.5"/><path d="M21 16l-5-5-9 9"/></svg>
  </template>

  <div class="avisos" role="status" aria-live="polite"><span id="aviso"></span></div>

  <dialog id="dlgProducto" aria-labelledby="tituloProducto">
    <h2 id="tituloProducto">Agregar producto</h2>
    <form id="formProducto">
      <div class="campo">
        <label for="nombre">Nombre</label>
        <input id="nombre" type="text" maxlength="100" required autocomplete="off">
      </div>
      <div class="campo">
        <label for="categoria">Categoría</label>
        <select id="categoria">
          <option value="">Sin categoría</option>
<?php foreach ($categorias as $c): ?>
          <option value="<?= $esc($c) ?>"><?= $esc($c) ?></option>
<?php endforeach; ?>
        </select>
      </div>
      <div class="campo">
        <label for="precio">Precio (opcional)</label>
        <input id="precio" type="text" maxlength="40" placeholder="Ej: $ 42.000" autocomplete="off" aria-describedby="precioAyuda">
        <p id="precioAyuda" class="ayuda">Si lo dejás vacío, en esta lista figura como "Sin precio".</p>
      </div>
      <div class="campo">
        <label for="cantidad">Cantidad disponible (opcional)</label>
        <input id="cantidad" type="number" min="0" max="9999" step="1" inputmode="numeric" autocomplete="off" aria-describedby="cantidadAyuda">
        <p id="cantidadAyuda" class="ayuda">Con <?= defined('ULTIMAS_UNIDADES') ? (int) ULTIMAS_UNIDADES : 3 ?> o menos se muestra "Últimas unidades". Con 0, "Sin stock". Vacío: no se muestra nada.</p>
      </div>
      <fieldset class="grupo">
        <legend>Promoción (opcional)</legend>
        <div class="campo">
          <label for="precioOferta">Precio de oferta</label>
          <input id="precioOferta" type="text" maxlength="40" placeholder="Ej: $ 35.000" autocomplete="off" aria-describedby="descuentoVista">
          <p id="descuentoVista" class="ayuda" aria-live="polite"></p>
        </div>
        <div class="campo">
          <label for="promo">Cartel de promo</label>
          <input id="promo" type="text" maxlength="30" placeholder="Ej: 2x1" autocomplete="off">
        </div>
        <div class="campo">
          <label for="ofertaHasta">Válida hasta</label>
          <input id="ofertaHasta" type="date" aria-describedby="hastaAyuda">
          <p id="hastaAyuda" class="ayuda">Vacío: sin vencimiento.</p>
        </div>
      </fieldset>
      <div class="campo">
        <label for="descripcion">Descripción</label>
        <textarea id="descripcion" rows="3" maxlength="500" required aria-describedby="descripcionAyuda"></textarea>
        <p id="descripcionAyuda" class="ayuda">Hasta 500 caracteres.</p>
      </div>
      <div class="campo">
        <label id="fotoLabel" for="foto">Foto</label>
        <input id="foto" type="file" accept="image/*" aria-describedby="fotoAyuda">
        <p id="fotoAyuda" class="ayuda"></p>
        <div class="vista">
          <img id="vistaImg" alt="Vista previa de la foto" hidden>
          <span id="vistaVacia">
            <svg <?= $svg ?>><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="1.5"/><path d="M21 16l-5-5-9 9"/></svg>
            Sin foto
          </span>
        </div>
      </div>
      <div id="errorProducto" class="error" role="alert"></div>
      <div class="dialogo-acciones">
        <button id="cancelar" class="btn btn-linea" type="button">Cancelar</button>
        <button id="guardar" class="btn btn-principal" type="submit">Guardar</button>
      </div>
    </form>
  </dialog>

  <dialog id="dlgEliminar" aria-labelledby="tituloEliminar" aria-describedby="textoEliminar">
    <h2 id="tituloEliminar">Eliminar producto</h2>
    <p id="textoEliminar">¿Eliminar "<strong id="nombreEliminar"></strong>" del catálogo? Esta acción no se puede deshacer.</p>
    <div id="errorEliminar" class="error" role="alert"></div>
    <div class="dialogo-acciones">
      <button id="noEliminar" class="btn btn-linea" type="button" autofocus>Cancelar</button>
      <button id="siEliminar" class="btn btn-peligro" type="button">Eliminar</button>
    </div>
  </dialog>

  <script>window.GRAU_CSRF = <?= json_encode(token_csrf(), $jsonFlags) ?>;</script>
  <script src="assets/js/admin-panel.js" defer></script>
<?php endif; ?>
</body>
</html>
