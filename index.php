<?php
try {
    require_once __DIR__ . '/includes/almacen.php';
    $productos = array_map('producto_publico', productos_listar());
} catch (Throwable $e) {
    $productos = [];
}

function enlace_whatsapp(string $mensaje): string
{
    return 'https://wa.me/5492615433545?text=' . rawurlencode($mensaje);
}

function esc($texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

/** Misma regla que el catálogo: los números se muestran como pesos y el texto queda tal cual. */
function precio_visible($precio): string
{
    $precio = trim((string) $precio);
    if ($precio === '') {
        return 'Consultar precio';
    }
    if (preg_match('/^[\d.,\s]+$/', $precio)) {
        $numero = (float) str_replace(',', '.', preg_replace('/[^0-9,]/', '', $precio));
        return '$ ' . number_format($numero, 0, ',', '.');
    }
    return $precio;
}

$con_foto = array_slice(array_values(array_filter(
    $productos,
    fn($p) => !empty($p['imagen'])
)), 0, 6);
$total = count($productos);
$enlace_resenas = 'https://share.google/9bjHQrbjFmxGYjIni';

$servicios = [
    ['Service general', 'Para dejar toda la bici a punto.', 'un service general'],
    ['Ajuste de cambios', 'Cuando saltan, raspan o no entran.', 'un ajuste de cambios'],
    ['Purga de frenos hidráulicos', 'Cuando la maneta se siente esponjosa.', 'una purga de frenos hidráulicos'],
    ['Centrado de ruedas', 'Cuando la llanta se mueve o roza el freno.', 'un centrado de ruedas'],
    ['Mantenimiento de transmisión', 'Cadena, piñones y platos.', 'un mantenimiento de transmisión'],
    ['Revisión de suspensión', 'Cuando la horquilla pierde aire, aceite o recorrido.', 'una revisión de suspensión'],
];

$icono_whatsapp = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>';
$trazo = 'viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"';
$estrella = '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 1.8l3.1 6.6 7.2.9-5.3 5 1.4 7.1L12 17.9l-6.4 3.5L7 14.3l-5.3-5 7.2-.9z"/></svg>';
$estrellas = '<span class="estrellas" role="img" aria-label="5 de 5 estrellas">' . str_repeat($estrella, 5) . '</span>';
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Grau Bike: accesorios, repuestos y service de bicicletas en San José, Mendoza.">
  <meta name="theme-color" content="#f6f7f7">
  <title>Grau Bike | Bicicletería y service en San José, Mendoza</title>
  <link rel="icon" href="assets/img/favicon.png">
  <link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">
  <link rel="stylesheet" href="assets/css/base.css">
  <link rel="stylesheet" href="assets/css/index.css">
  <script src="assets/js/tema.js"></script>
  <script src="assets/js/index.js" defer></script>
</head>
<body>
  <a class="saltar" href="#contenido">Saltar al contenido</a>

  <header class="cabecera">
    <div class="contenido">
      <a class="marca" href="#inicio">
        <img class="logo-claro" src="assets/img/logo-claro.webp" alt="" width="56" height="56">
        <img class="logo-oscuro" src="assets/img/logo-oscuro.webp" alt="" width="56" height="56">
        <span>Grau Bike</span>
      </a>
      <nav class="menu" id="menu" aria-label="Principal">
        <a href="#catalogo">Catálogo</a>
        <a href="#service">Taller</a>
        <a href="#opiniones">Opiniones</a>
        <a href="#contacto">Cómo llegar</a>
      </nav>
      <button class="btn-icono" type="button" data-tema-btn aria-label="Cambiar tema">
        <svg class="ico-sol" <?= $trazo ?>><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
        <svg class="ico-luna" <?= $trazo ?>><path d="M20 14.5A8.5 8.5 0 0 1 9.5 4a8.5 8.5 0 1 0 10.5 10.5z"/></svg>
      </button>
      <button class="btn-icono menu-btn" id="menuBtn" type="button" aria-label="Menú" aria-expanded="false" aria-controls="menu">
        <svg <?= $trazo ?>><path class="barras" d="M4 7h16M4 12h16M4 17h16"/><path class="cruz" d="M6 6l12 12M18 6L6 18"/></svg>
      </button>
    </div>
  </header>

  <main id="contenido" tabindex="-1">
    <section class="portada" id="inicio">
      <div class="portada-foto">
        <img src="assets/img/portada-masas.webp" srcset="assets/img/portada-masas-800.webp 800w, assets/img/portada-masas.webp 1440w" sizes="(min-width: 56rem) 64vw, 100vw" alt="Masas anodizadas en verde, violeta y dorado" width="1440" height="1440" fetchpriority="high">
      </div>
      <div class="contenido portada-texto">
        <h1>Todo lo que le falta a tu bici.</h1>
        <p>Repuestos, accesorios y bicicletas en San José, Mendoza. Y un taller que te la deja andando.</p>
        <div class="acciones">
          <a class="btn btn-principal" href="catalogo.php">Ver catálogo</a>
          <a class="btn btn-linea" href="<?= esc(enlace_whatsapp('Hola Grau Bike, quiero hacer una consulta.')) ?>" target="_blank" rel="noopener"><?= $icono_whatsapp ?> Consultar por WhatsApp</a>
        </div>
        <ul class="respaldo">
          <li><a href="#opiniones"><strong>5,0 en Google</strong> 80 opiniones</a></li>
          <li><a href="#service"><strong>Shimano</strong> Service Center</a></li>
          <li><a href="#service"><strong>Specialized</strong> Taller certificado</a></li>
          <li><a href="#service"><strong>SRAM</strong> Más de 4 cursos</a></li>
        </ul>
      </div>
    </section>

    <section class="vidriera contenido" id="catalogo">
      <div class="vidriera-titulo">
        <h2>Lo que hay en el local</h2>
        <p>Tocá un producto y preguntanos por precio, color o medida.</p>
      </div>
<?php if ($con_foto): ?>
      <ul class="mosaico" data-cantidad="<?= count($con_foto) ?>">
<?php foreach ($con_foto as $p): ?>
        <li>
          <a class="pieza" href="<?= esc(enlace_whatsapp('Hola Grau Bike, quiero consultar por: ' . $p['nombre'] . '.')) ?>" target="_blank" rel="noopener">
            <img src="<?= esc($p['imagen']) ?>" alt="" loading="lazy">
<?php $oferta = !empty($p['oferta_activa']) && !empty($p['precio_oferta']); ?>
<?php if (!empty($p['oferta_activa']) || !empty($p['promo_activa']) || !empty($p['ultimas']) || !empty($p['sin_stock'])): ?>
            <span class="carteles">
<?php if (!empty($p['oferta_activa'])): ?>
              <span class="cartel"><?= ($p['descuento'] ?? 0) > 0 ? (int) $p['descuento'] . '% OFF' : 'Oferta' ?></span>
<?php endif; ?>
<?php if (!empty($p['promo_activa']) && !empty($p['promo'])): ?>
              <span class="cartel"><?= esc($p['promo']) ?></span>
<?php endif; ?>
<?php if (!empty($p['sin_stock'])): ?>
              <span class="sin-stock">Sin stock</span>
<?php elseif (!empty($p['ultimas'])): ?>
              <span class="ultimas"><?= $p['cantidad'] === 1 ? '¡Última unidad!' : '¡Últimas ' . (int) $p['cantidad'] . ' unidades!' ?></span>
<?php endif; ?>
            </span>
<?php endif; ?>
            <span class="pieza-texto">
              <strong><?= esc($p['nombre']) ?></strong>
<?php if ($oferta): ?>
              <span class="pieza-oferta">
                <span class="solo-lectores">Precio de oferta: </span><b><?= esc(precio_visible($p['precio_oferta'])) ?></b>
<?php if (!empty($p['precio'])): ?>
                <span class="solo-lectores">Precio anterior: </span><s><?= esc(precio_visible($p['precio'])) ?></s>
<?php endif; ?>
              </span>
<?php else: ?>
              <span><?= esc(precio_visible($p['precio'] ?? '')) ?></span>
<?php endif; ?>
              <span class="solo-lectores">, consultar por WhatsApp</span>
            </span>
          </a>
        </li>
<?php endforeach; ?>
        <li class="todos">
          <a href="catalogo.php">
            <strong><?= $total === 1 ? 'Ver el catálogo' : 'Ver los ' . $total . ' productos' ?></strong>
            <span>También bicicletas rodado 26, 27.5 y 29.</span>
          </a>
        </li>
      </ul>
<?php else: ?>
      <div class="sin-productos">
        <p>Estamos cargando el catálogo. Mientras tanto, contanos qué necesitás y te decimos si lo tenemos.</p>
        <a class="btn btn-whatsapp" href="<?= esc(enlace_whatsapp('Hola Grau Bike, busco un producto.')) ?>" target="_blank" rel="noopener"><?= $icono_whatsapp ?> Preguntar por WhatsApp</a>
      </div>
<?php endif; ?>
    </section>

    <section class="taller" id="service">
      <div class="contenido taller-fila">
        <div class="taller-intro">
          <h2>Un taller certificado, a la vista</h2>
          <p>Gustavo lleva más de 30 años arreglando bicicletas. Trabaja delante tuyo: ves qué se le hace a la bici y por qué.</p>
          <ul class="chapas">
            <li><strong>Shimano</strong><span>Service Center</span></li>
            <li><strong>Specialized</strong><span>Taller certificado</span></li>
            <li><strong>SRAM</strong><span>Más de 4 cursos</span></li>
          </ul>
        </div>
        <ul class="servicios">
<?php foreach ($servicios as [$nombre, $detalle, $pedido]): ?>
          <li>
            <a href="<?= esc(enlace_whatsapp('Hola Grau Bike, quiero consultar por ' . $pedido . '.')) ?>" target="_blank" rel="noopener">
              <span><strong><?= esc($nombre) ?></strong> <span class="servicio-detalle"><?= esc($detalle) ?></span></span>
              <span class="servicio-accion"><?= $icono_whatsapp ?> Consultar</span>
            </a>
          </li>
<?php endforeach; ?>
        </ul>
      </div>
    </section>

    <section class="opiniones contenido" id="opiniones">
      <div class="opiniones-titulo">
        <h2>Cinco estrellas en 80 opiniones</h2>
        <a href="<?= esc($enlace_resenas) ?>" target="_blank" rel="noopener">Leer todas en Google</a>
      </div>
      <div class="citas">
        <figure class="cita-grande">
          <?= $estrellas ?>
          <blockquote><p>Genio Gustavo, me atendió fuera de horas solucionando mi problema en el acto. Recomiendo el taller para urgencias y el taller a la vista da mucha seguridad.</p></blockquote>
          <figcaption>Luciano Ismael Martínez</figcaption>
        </figure>
        <figure>
          <?= $estrellas ?>
          <blockquote><p>Gustavo un especialista, muy buena atención y muy buen profesional, precios accesibles.</p></blockquote>
          <figcaption>Miguel Alfredo Airoldi</figcaption>
        </figure>
        <figure>
          <?= $estrellas ?>
          <blockquote><p>Increíble la atención y lo profesional de Gustavo! Además de buena ubicación y estacionamiento en la puerta</p></blockquote>
          <figcaption>Gastón De Los Ríos</figcaption>
        </figure>
        <figure>
          <?= $estrellas ?>
          <blockquote><p>Excelente servicio y muy honestos reparando!!!! Un grande el gusti!!!!</p></blockquote>
          <figcaption>Cristian Micieli</figcaption>
        </figure>
      </div>
    </section>

    <section class="llegar" id="contacto">
      <iframe class="mapa" src="https://www.google.com/maps?q=O%27Brien+1258,+San+Jos%C3%A9,+M5519+Mendoza&amp;output=embed" title="Mapa: Grau Bike, O'Brien 1258, San José, Mendoza" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
      <div class="contenido llegar-fila">
        <div class="llegar-panel">
          <h2>Estamos en San José</h2>
          <address>O'Brien 1258, San José, Mendoza<br>Al lado del Espacio Cultural Julio Le Parc</address>
          <dl class="horarios">
            <div><dt>Lunes a viernes</dt><dd>9 a 19:30</dd></div>
            <div><dt>Sábados</dt><dd>9 a 12:30</dd></div>
          </dl>
          <div class="acciones">
            <a class="btn btn-principal" href="https://www.google.com/maps/dir/?api=1&amp;destination=O%27Brien+1258,+San+Jos%C3%A9,+M5519+Mendoza" target="_blank" rel="noopener"><svg <?= $trazo ?>><path d="M12 21s-7-6.2-7-11a7 7 0 1 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg> Cómo llegar</a>
            <a class="btn btn-whatsapp" href="<?= esc(enlace_whatsapp('Hola Grau Bike, quiero hacer una consulta.')) ?>" target="_blank" rel="noopener"><?= $icono_whatsapp ?> 261 543 3545</a>
          </div>
          <a class="instagram" href="https://www.instagram.com/tallerbikegrau/" target="_blank" rel="noopener"><svg <?= $trazo ?>><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1" fill="currentColor" stroke="none"/></svg> @tallerbikegrau</a>
        </div>
      </div>
    </section>
  </main>

  <footer class="pie">
    <div class="contenido pie-fila">
      <p><a class="footer-copy" href="admin.php" aria-label="Administración" rel="nofollow">©</a> <?= date('Y') ?> Grau Bike. Todos los derechos reservados.</p>
    </div>
  </footer>

  <a class="wa-float" href="<?= esc(enlace_whatsapp('Hola Grau Bike, quiero hacer una consulta.')) ?>" target="_blank" rel="noopener" aria-label="Escribinos por WhatsApp"><?= $icono_whatsapp ?></a>
</body>
</html>
