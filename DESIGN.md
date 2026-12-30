# Diseño de Grau Bike

**Idea:** un taller de aluminio anodizado. De día, aluminio frío; de noche, carbón neutro. El color de venta es el naranja anodizado, que complementa el marino del logo; el marino y el celeste acompañan en el taller. La audacia está en la foto real de portada con el título grande y ancho; el resto es sobrio.

- **Colores:** variables en `assets/css/base.css`; no escribir colores sueltos en las páginas. Texto con contraste de 4,5:1 o más.
  - Claro: fondo `#f6f7f7`, superficie `#ffffff`, hundido `#e7eaeb`, línea `#d3d8da`, tinta `#16191b`, acción `#f26a1b`, enlace `#963600`. Fondo casi blanco para que resalten las fotos.
  - Oscuro: fondo `#121315`, superficie `#1d2023`, hundido `#292d31`, tinta `#eceeee`, acción `#ff8a3d`, enlace `#ffa066`. Es carbón, no azul.
  - Texto rojo de oferta sobre el fondo: `--oferta-texto` (`#c81e1e` de día, `#ff7a6e` de noche). `--oferta` queda para rellenos.
  - Sobre el naranja va texto oscuro. Para texto naranja usar `--enlace`, no `--accion`.
  - Ofertas: sobrias. El rojo relleno `--oferta` (`#c81e1e`) con `--sobre-oferta` (blanco) queda para superficies chicas: el cartel del porcentaje, el chip "Ofertas" elegido y la franja fina de aviso. Nunca como fondo de una tarjeta o bloque. El naranja relleno es solo para agregar al carrito y para el aviso de stock `.ultimas` (chip lleno con `--sobre-accion`, arriba del precio, sin animación; "Sin stock" va en neutro). El precio rebajado va en `--oferta-texto`, con el anterior tachado arriba. Sobre la foto: "-9%" arriba a la izquierda y la promo como franja al pie, sobre `--superficie`. "Consultar precio" y "Consultar stock" son botones de línea.
  - Paño del taller: `#102d43` de día, `#0f2536` de noche.
- **Letras:** solo Saira variable en ancho (títulos y precios) y Asap (texto y nombre del producto), servidas desde `assets/fonts/`. La portada usa Saira ancha; en el catálogo va normal o angosta, nunca expandida (títulos al 85%, precio al 80%). Usar los tamaños `--t-*`; el precio usa `--t-precio` (2rem; 3rem en la ficha, 1.5rem en el celular). La oferta destacada usa el mismo `--t-precio`, sin agrandarlo.
- **Composición:** catálogo de portada en mosaico, armado por PHP y sin carrusel; tres chapas de aluminio para Shimano, Specialized y SRAM; servicios en filas; reseñas asimétricas; mapa con panel de datos, invertido en modo oscuro.
- **Página del catálogo,** de arriba abajo:
  - Cabecera fija con marca, buscador, Inicio, tema y carrito (de línea). En celular el buscador va en una segunda línea.
  - Aviso general en franja fina.
  - "Todo para tu bici" con el contador al lado, y categorías en chips: "Todos", "Ofertas" (en rojo) y el resto según `data-orden`.
  - Ofertas destacadas (`#destacadas`): tarjeta sobre `--superficie` con borde fino, foto, anterior tachado, precio en `--oferta-texto`, ahorro, promo, fecha y botón naranja. Solo sin búsqueda, categoría ni precio; hasta 3 con stock, que no se repiten en la grilla. La foto va siempre vertical, al costado del precio, para que el producto se vea entero (con tres ofertas en compu, arriba). Una sola ocupa todo el ancho; dos o tres, en columnas; en celular, apiladas.
  - Barra de precio y orden sobre la grilla. No hay columna lateral. En celular el precio se pliega.
  - Grilla de 4, 3 y 2 columnas.
  - Respaldo del taller y pie.
- **Producto:** tarjeta sin caja ni borde, foto 4:5 recortada (`cover`), y foto y nombre abren la ficha (`<dialog>`), donde se ve entera (`contain`). Orden: nombre (hasta 2 líneas), descripción (1 línea, oculta en celular), bloque de compra (`.compra`) al pie y botón; el rubro solo se muestra en la ficha. El precio pesa más que el nombre. Sin precio, la acción es consultar por WhatsApp.
- **Radios:** `--radio` (6 px) para controles y `--radio-g` (14 px) para piezas grandes.
- **Iconos:** SVG de trazo, sin emojis. WhatsApp lleva su glifo oficial.
- **Movimiento:** cada efecto tiene un motivo.
  - Tema: el modo nuevo se abre en círculo desde el botón, y el sol y la luna giran.
  - Al bajar: línea de avance bajo la cabecera, profundidad en la portada, fotos del mosaico que se acomodan, reflejo sobre las chapas. Las estrellas se encienden una sola vez.
  - Al tocar: los botones ceden; el carrito late cuando se agrega un producto.
  - Con `prefers-reduced-motion` todo eso queda sin animación.
- **No usar:** rótulos chicos sobre los títulos, tarjetas idénticas con icono, numeración 01/02/03, letras con degradado, vidrio decorativo, franjas de color al costado, monoespaciada de adorno, flechas de texto en botones, puntos medios como separador, una sola palabra del título en otro color, secciones que aparecen subiendo.
- **Tema:** `data-theme` en `<html>`, lo maneja `assets/js/tema.js` y se guarda en `localStorage`.
