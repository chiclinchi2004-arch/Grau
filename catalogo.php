<?php
// El aviso y las categorías son un extra: si fallan, la página carga igual
$promo = '';
$categorias = [];
try {
    require_once __DIR__ . '/includes/almacen.php';
    $categorias = CATEGORIAS;
    $promo = aviso_vigente();
} catch (Throwable $e) {
    error_log('catalogo: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#f6f7f7">
  <meta http-equiv="Content-Security-Policy" content="default-src 'self'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline'; script-src 'self' 'unsafe-inline'; connect-src 'self';">
  <title>Catálogo | Grau Bike</title>
  <link rel="icon" href="assets/img/favicon.png">
  <link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">
  <link rel="stylesheet" href="assets/css/base.css">
  <link rel="stylesheet" href="assets/css/catalogo.css">
  <script src="assets/js/tema.js"></script>
  <script src="assets/js/catalogo.js" defer></script>
</head>
<body>
  <a class="saltar" href="#contenido">Saltar al contenido</a>

  <header class="cabecera">
    <div class="contenido">
      <a class="marca" href="index.php">
        <img class="logo-claro" src="assets/img/logo-claro.webp" alt="" width="56" height="56">
        <img class="logo-oscuro" src="assets/img/logo-oscuro.webp" alt="" width="56" height="56">
        <span>Grau Bike</span>
      </a>
      <div class="busqueda" role="search">
        <label for="buscador" class="solo-lectores">Buscar en el catálogo</label>
        <input id="buscador" class="entrada" type="search" placeholder="Buscar en el catálogo" autocomplete="off">
      </div>
      <a class="enlace-nav" href="index.php">Inicio</a>
      <button type="button" class="btn-icono" data-tema-btn aria-label="Cambiar tema">
        <svg class="ico-sol" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
        <svg class="ico-luna" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 14.5A8.5 8.5 0 0 1 9.5 4a8.5 8.5 0 1 0 10.5 10.5z"/></svg>
      </button>
      <button type="button" class="btn cart-btn" id="cartBtn" aria-haspopup="dialog" aria-controls="cartPanel" aria-label="Mi carrito, 0 productos">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h3l2.5 12h11L21 7H6"/><circle cx="9" cy="20" r="1.5"/><circle cx="17" cy="20" r="1.5"/></svg>
        <span class="cart-count" id="cartCount">0</span>
        <span class="cart-subtotal" id="cartSubtotal"></span>
      </button>
    </div>
  </header>

  <main id="contenido" tabindex="-1">
<?php if ($promo !== ''): ?>
    <div class="promo">
      <p class="contenido"><?= htmlspecialchars($promo, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
    </div>
<?php endif; ?>
    <div class="contenido catalogo">
      <div class="titulo">
        <h1>Todo para tu bici</h1>
        <p id="contador" aria-live="polite"></p>
      </div>

      <p id="cargando" class="estado" role="status">Cargando productos...</p>
      <div id="errorCarga" class="estado" role="alert" hidden>
        <p>No pudimos cargar el catálogo. Probá de nuevo en unos minutos.</p>
        <button type="button" class="btn btn-linea" id="reintentar">Reintentar</button>
      </div>

      <div id="explorar" hidden>
        <div class="categorias" id="categorias" role="group" aria-label="Categorías" data-orden="<?= htmlspecialchars((string) json_encode($categorias, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8') ?>"></div>

        <section id="destacadas" class="destacadas" aria-label="Ofertas destacadas" hidden></section>

        <div class="barra">
          <details class="filtros" id="filtros">
            <summary>Precio</summary>
            <div class="filtros-cuerpo">
              <div class="campo">
                <label for="desde">Desde ($)</label>
                <input id="desde" type="number" min="0" step="any" inputmode="numeric">
              </div>
              <div class="campo">
                <label for="hasta">Hasta ($)</label>
                <input id="hasta" type="number" min="0" step="any" inputmode="numeric">
              </div>
            </div>
          </details>
          <div class="campo ordenar">
            <label for="orden">Ordenar por</label>
            <select id="orden">
              <option value="destacados">Destacados</option>
              <option value="menor">Menor precio</option>
              <option value="mayor">Mayor precio</option>
              <option value="nombre">Nombre A-Z</option>
            </select>
          </div>
          <button type="button" class="btn btn-linea" id="borrarFiltros" hidden>Borrar filtros</button>
          <p id="notaPrecio" role="status"></p>
        </div>

        <div id="grilla" class="grilla"></div>
        <p id="vacio" class="estado" hidden></p>
      </div>

      <ul class="confianza" aria-label="Respaldo del taller">
        <li><strong>Shimano</strong> Service Center</li>
        <li><strong>Specialized</strong> Taller certificado</li>
        <li><strong>SRAM</strong> Más de 4 cursos realizados</li>
      </ul>
    </div>
  </main>

  <footer class="pie">
    <div class="contenido pie-fila">
      <p>Grau Bike, O'Brien 1258, San José, Mendoza</p>
      <a class="enlace-nav" href="index.php">Volver al inicio</a>
    </div>
  </footer>

  <p id="aviso" class="solo-lectores" role="status"></p>

  <div class="cart-backdrop" id="cartBackdrop" hidden></div>

  <div class="cart-panel" id="cartPanel" role="dialog" aria-modal="true" aria-labelledby="cartTitulo" tabindex="-1" inert>
    <div class="cart-head">
      <h2 id="cartTitulo">Tu carrito</h2>
      <button type="button" class="btn-icono close-cart" aria-label="Cerrar carrito">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
      </button>
    </div>
    <div class="cart-cuerpo">
      <div id="cartItems"></div>
      <div class="cart-datos" id="cartDatos" hidden>
        <button type="button" class="btn btn-linea" id="vaciarBtn">Vaciar carrito</button>
        <div class="campo">
          <label for="pedidoNombre">Tu nombre (opcional)</label>
          <input id="pedidoNombre" type="text" maxlength="60" autocomplete="name">
        </div>
        <div class="campo">
          <label for="pedidoNotas">Aclaraciones (medida, color, rodado)</label>
          <textarea id="pedidoNotas" rows="3" maxlength="300"></textarea>
        </div>
      </div>
    </div>
    <div class="cart-deshacer">
      <p id="deshacerTexto" role="status"></p>
      <button type="button" class="btn btn-linea" id="deshacerBtn" hidden>Deshacer</button>
    </div>
    <div class="cart-summary" id="cartSummary" hidden>
      <dl>
        <div><dt>Subtotal</dt><dd id="cartRegular"></dd></div>
        <div id="filaAhorro" class="ahorro" hidden><dt>Ahorrás</dt><dd id="cartAhorro"></dd></div>
        <div class="cart-total"><dt>Total</dt><dd id="cartTotal"></dd></div>
      </dl>
      <p class="cart-note" id="cartNote" hidden>El total no incluye los productos con precio a consultar.</p>
      <button type="button" class="btn checkout-btn" id="checkoutBtn">Enviar pedido por WhatsApp</button>
      <p class="cart-note">No se paga en la página. El precio y la disponibilidad se confirman por WhatsApp.</p>
    </div>
  </div>

  <dialog id="ficha" class="ficha" aria-labelledby="fichaNombre"></dialog>
</body>
</html>
