/* Catálogo y carrito de Grau Bike. */
(function () {
  "use strict";

  // WhatsApp de Grau Bike (formato internacional, solo dígitos)
  const WHATSAPP_NUMERO = "5492615433545";
  const CLAVE_CARRITO = "graubike_carrito_v2"; // [[id, cantidad], ...]
  const CLAVE_VIEJA = "graubike_carrito";      // {nombre: cantidad}
  const MAXIMO = 99;
  const OFERTAS = "_ofertas";
  const ORDENES = ["destacados", "menor", "mayor", "nombre"];

  const porId = id => document.getElementById(id);
  const buscador = porId("buscador");
  const desde = porId("desde");
  const hasta = porId("hasta");
  const orden = porId("orden");
  const categorias = porId("categorias");
  const filtros = porId("filtros");
  const grilla = porId("grilla");
  const destacadas = porId("destacadas");
  const MAX_DESTACADAS = 3;
  const cartBtn = porId("cartBtn");
  const cartPanel = porId("cartPanel");
  const cartBackdrop = porId("cartBackdrop");
  const cartItems = porId("cartItems");
  const cerrarBtn = cartPanel.querySelector(".close-cart");
  // Todo lo que queda fuera del diálogo mientras está abierto
  const fondo = document.querySelectorAll(".saltar, .cabecera, main, .pie");
  const ficha = porId("ficha");
  const sinMovimiento = window.matchMedia("(prefers-reduced-motion: reduce)");
  const pantallaAncha = window.matchMedia("(min-width: 60rem)");

  const svg = trazos => `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${trazos}</svg>`;
  const ICONO_MENOS = svg('<path d="M5 12h14"/>');
  const ICONO_MAS = svg('<path d="M5 12h14M12 5v14"/>');
  const ICONO_QUITAR = svg('<path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v5M14 11v5"/>');
  const ICONO_SIN_FOTO = svg('<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="1.5"/><path d="M4 18l5-5 4 4 3-3 4 4"/>');

  const ICONO_CERRAR = svg('<path d="M6 6l12 12M18 6L6 18"/>');
  const ICONO_WHATSAPP = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>';

  let PRODUCTOS = [];
  let indice = new Map(); // id (texto) -> producto
  let catalogoCargado = false;
  let categoria = "";     // "" = todos

  /* ---- Utilidades ---- */
  function escaparHtml(valor) {
    return String(valor ?? "").replace(/[&<>"']/g, c => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
  }
  const sinAcentos = texto => String(texto ?? "").normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase();
  function precioNumerico(precio) {
    if (!precio) return null;
    const n = Number(String(precio).replace(/[^0-9,]/g, "").replace(/,/g, "."));
    return Number.isFinite(n) && n > 0 ? n : null;
  }
  function formatoPrecio(n) {
    return "$ " + Math.round(n).toLocaleString("es-AR");
  }
  // Si en el panel cargaron "1500" o "$1.500", se muestra como "$ 1.500".
  function textoPrecio(precio) {
    const n = /^\s*\$?[\d.,\s]+$/.test(precio) ? precioNumerico(precio) : null;
    return n === null ? String(precio ?? "") : formatoPrecio(n);
  }
  // Stock: cantidad es '' (no se controla) o un número
  const conStock = p => typeof p?.cantidad === "number";
  const tope = p => conStock(p) ? Math.min(MAXIMO, p.cantidad) : MAXIMO;
  const SIN_MAS = "No hay más unidades disponibles.";
  const ultimasHtml = p => p.ultimas
    ? `<p class="ultimas">${p.cantidad === 1 ? "¡Última unidad!" : `¡Últimas ${Number(p.cantidad)} unidades!`}</p>`
    : "";
  const enOferta = p => Boolean(p.oferta_activa && p.precio_oferta);
  const destacado = p => Boolean(p.oferta_activa || p.promo_activa);
  // El precio que cuenta: el de oferta si está activa
  const precioEfectivo = p => precioNumerico(enOferta(p) ? p.precio_oferta : p.precio);
  function textoHasta(p) {
    const partes = /^\d{4}-(\d{2})-(\d{2})$/.exec(p.oferta_hasta || "");
    return partes && destacado(p) ? `Hasta el ${Number(partes[2])}/${Number(partes[1])}` : "";
  }
  const tienePrecio = p => Boolean(enOferta(p) || p.precio);
  // Solo presentación: la descripción arranca con mayúscula
  const conMayuscula = texto => {
    const t = String(texto ?? "").trim();
    return t.charAt(0).toLocaleUpperCase("es-AR") + t.slice(1);
  };
  // Lleva la descripción porque hay varios productos con el mismo nombre
  function enlaceWhatsapp(p) {
    const descripcion = String(p.descripcion ?? "").trim();
    const mensaje = `¡Hola, Grau Bike! Quiero consultar por: ${p.nombre}` + (descripcion ? ` (${descripcion})` : "") +
      (p.sin_stock ? ". Vi que está sin stock, ¿cuándo vuelven a tener?"
        : tienePrecio(p) ? ` (${textoPrecio(enOferta(p) ? p.precio_oferta : p.precio)}). ¿Está disponible?` : ". ¿Me pasan precio y disponibilidad?");
    return escaparHtml(`https://wa.me/${WHATSAPP_NUMERO}?text=${encodeURIComponent(mensaje)}`);
  }
  const consultaHtml = (p, clase, texto) =>
    `<a class="btn ${clase}" href="${enlaceWhatsapp(p)}" target="_blank" rel="noopener" aria-label="${texto} por WhatsApp: ${escaparHtml(p.nombre)}">${ICONO_WHATSAPP} ${clase === "btn-consulta" ? texto : texto + " por WhatsApp"}</a>`;

  /* ---- Carga ---- */
  async function cargarProductos() {
    porId("errorCarga").hidden = true;
    porId("cargando").hidden = false;
    try {
      const resp = await fetch("api/productos.php");
      if (!resp.ok) throw new Error("HTTP " + resp.status);
      const data = await resp.json();
      if (!Array.isArray(data)) throw new Error("Respuesta inválida");
      PRODUCTOS = data;
      indice = new Map(data.map(p => [String(p.id), p]));
      catalogoCargado = true;
      porId("cargando").hidden = true;
      porId("explorar").hidden = false;
      migrarCarrito();
      ajustarCarrito();
      pintarCategorias();
      render();
      pintarCarrito();
    } catch (e) {
      console.error("Error cargando productos:", e);
      porId("cargando").hidden = true;
      porId("errorCarga").hidden = false;
      pintarCarrito();
    }
  }

  /* ---- Filtros ---- */
  const numeroCampo = input => {
    const n = input.value === "" ? NaN : Number(input.value);
    return Number.isFinite(n) && n >= 0 ? n : null;
  };

  function leerUrl() {
    const p = new URLSearchParams(location.search);
    buscador.value = p.get("q") || "";
    categoria = p.get("cat") || "";
    desde.value = p.get("desde") || "";
    hasta.value = p.get("hasta") || "";
    orden.value = ORDENES.includes(p.get("orden")) ? p.get("orden") : "destacados";
  }
  function escribirUrl() {
    const p = new URLSearchParams();
    if (buscador.value.trim()) p.set("q", buscador.value.trim());
    if (categoria) p.set("cat", categoria);
    if (desde.value) p.set("desde", desde.value);
    if (hasta.value) p.set("hasta", hasta.value);
    if (orden.value !== "destacados") p.set("orden", orden.value);
    const consulta = p.toString();
    history.replaceState(null, "", location.pathname + (consulta ? "?" + consulta : "") + location.hash);
  }

  function pintarCategorias() {
    const cuenta = new Map();
    PRODUCTOS.forEach(p => { if (p.categoria) cuenta.set(p.categoria, (cuenta.get(p.categoria) || 0) + 1); });
    let conocidas = [];
    try { conocidas = JSON.parse(categorias.dataset.orden || "[]"); } catch { conocidas = []; }
    const nombres = [...new Set([...conocidas, ...cuenta.keys()])].filter(c => cuenta.has(c));
    const opciones = [["", "Todos", PRODUCTOS.length], ...nombres.map(c => [c, c, cuenta.get(c)])];
    const ofertas = PRODUCTOS.filter(destacado).length;
    if (ofertas) opciones.splice(1, 0, [OFERTAS, "Ofertas", ofertas]);
    if (!opciones.some(([valor]) => valor === categoria)) categoria = "";
    categorias.innerHTML = opciones.map(([valor, texto, n]) =>
      `<button type="button" class="chip${valor === OFERTAS ? " chip-ofertas" : ""}" data-cat="${escaparHtml(valor)}" aria-pressed="${valor === categoria}">${escaparHtml(texto)} <span>${n}</span></button>`
    ).join("");
  }
  function elegirCategoria(valor) {
    categoria = valor;
    categorias.querySelectorAll("button").forEach(b => b.setAttribute("aria-pressed", String(b.dataset.cat === valor)));
  }

  function filtrar() {
    const q = sinAcentos(buscador.value.trim());
    let lista = PRODUCTOS.filter(p =>
      (!q || sinAcentos(p.nombre + " " + p.descripcion).includes(q)) &&
      (!categoria || (categoria === OFERTAS ? destacado(p) : p.categoria === categoria)));

    let min = numeroCampo(desde), max = numeroCampo(hasta);
    if (min !== null && max !== null && min > max) [min, max] = [max, min];
    let sinPrecio = 0;
    if (min !== null || max !== null) {
      lista = lista.filter(p => {
        const precio = precioEfectivo(p);
        if (precio === null) { sinPrecio++; return false; }
        return (min === null || precio >= min) && (max === null || precio <= max);
      });
    }

    const porPrecio = sentido => (a, b) => {
      const x = precioEfectivo(a), y = precioEfectivo(b);
      if (x === null || y === null) return (x === null) - (y === null); // sin precio, al final
      return (x - y) * sentido;
    };
    const comparar = {
      destacados: (a, b) => destacado(b) - destacado(a),
      menor: porPrecio(1),
      mayor: porPrecio(-1),
      nombre: (a, b) => String(a.nombre).localeCompare(String(b.nombre), "es", { numeric: true, sensitivity: "base" })
    }[orden.value];
    return { lista: lista.sort(comparar), sinPrecio };
  }

  /* ---- Tarjetas ---- */
  // Sin precio, la tarjeta ofrece consultar; en la ficha la consulta va aparte y acá queda "Agregar al pedido"
  function controlHtml(p, cantidad, enFicha) {
    const id = escaparHtml(p.id), nombre = escaparHtml(p.nombre);
    if (cantidad) return selectorHtml(id, nombre, cantidad, "en el carrito", tope(p));
    if (p.sin_stock) return consultaHtml(p, "btn-consulta", "Consultar stock");
    const conPrecio = tienePrecio(p);
    if (!conPrecio && !enFicha) return consultaHtml(p, "btn-consulta", "Consultar precio");
    const texto = conPrecio ? "Agregar al carrito" : "Agregar al pedido";
    return `<button type="button" class="btn ${conPrecio ? "btn-principal" : "btn-linea"} add-btn" data-accion="agregar" data-id="${id}" aria-label="${texto}: ${nombre}">${texto}</button>`;
  }
  function selectorHtml(id, nombre, cantidad, contexto, maximo) {
    return `<div class="selector" role="group" aria-label="Cantidad de ${nombre}"><button type="button" class="btn-icono" data-accion="menos" data-id="${id}" aria-label="Restar una unidad de ${nombre}">${ICONO_MENOS}</button><span><b>${cantidad}</b><span class="solo-lectores"> ${contexto}</span></span><button type="button" class="btn-icono" data-accion="mas" data-id="${id}" aria-label="Sumar una unidad de ${nombre}" aria-disabled="${cantidad >= maximo}">${ICONO_MAS}</button></div>`;
  }

  function precioHtml(p) {
    if (enOferta(p)) {
      const antes = p.precio ? `<span class="antes"><span class="solo-lectores">Precio anterior: </span><s>${escaparHtml(textoPrecio(p.precio))}</s></span>` : "";
      const lista = precioNumerico(p.precio), oferta = precioNumerico(p.precio_oferta);
      const ahorras = lista && oferta && lista - oferta > 0 ? `<span class="ahorras">Ahorrás ${formatoPrecio(lista - oferta)}</span>` : "";
      const anterior = antes || ahorras ? `<p class="anterior">${antes} ${ahorras}</p>` : "";
      return `${anterior}<p class="precio"><span class="solo-lectores">Precio de oferta: </span>${escaparHtml(textoPrecio(p.precio_oferta))}</p>`;
    }
    return p.precio
      ? `<p class="precio">${escaparHtml(textoPrecio(p.precio))}</p>`
      : '<p class="precio consultar">Precio a consultar</p>';
  }
  // Vencimiento, precio anterior y ahorro, y precio: el mismo bloque en la tarjeta y en la ficha
  function compraHtml(p) {
    const vence = textoHasta(p);
    const stock = p.sin_stock ? '<p class="sin-stock">Sin stock</p>' : ultimasHtml(p);
    return `<div class="compra">${stock}${vence ? `<p class="vence">${vence}</p>` : ""}${precioHtml(p)}</div>`;
  }

  // Si falla la carga se quita la imagen y queda el marcador
  function fotoHtml(p, carga) {
    if (!p.imagen) return ICONO_SIN_FOTO;
    return `${ICONO_SIN_FOTO}<img src="${escaparHtml(p.imagen)}" alt="${escaparHtml(p.nombre)}" width="600" height="750" loading="${carga}">`;
  }
  function partesHtml(p) {
    return {
      rebaja: p.oferta_activa ? `<span class="cartel cartel-foto">${p.descuento > 0 ? "-" + escaparHtml(p.descuento) + "%" : "Oferta"}</span>` : "",
      rubro: p.categoria ? `<p class="rubro">${escaparHtml(p.categoria)}</p>` : "",
      promo: p.promo_activa && p.promo ? `<p class="promo-foto">${escaparHtml(p.promo)}</p>` : "",
      descripcion: p.descripcion ? `<p class="descripcion">${escaparHtml(conMayuscula(p.descripcion))}</p>` : ""
    };
  }
  function contenedorControl(p, enFicha) {
    const cantidad = carrito.get(String(p.id)) || 0;
    return `<div class="control" data-id="${escaparHtml(p.id)}" data-tipo="${cantidad ? "cantidad" : "agregar"}">${controlHtml(p, cantidad, enFicha)}</div>`;
  }

  const nombreHtml = p => `<h2><button type="button" class="ver-producto" data-accion="ver" data-id="${escaparHtml(p.id)}" aria-haspopup="dialog"><span>${escaparHtml(p.nombre)}</span></button></h2>`;
  const marcoFotoHtml = (p, carga, extra) =>
    `<div class="foto${p.sin_stock ? " agotada" : ""}" data-accion="ver" data-id="${escaparHtml(p.id)}">${fotoHtml(p, carga)}${extra}</div>`;

  function tarjetaHtml(p) {
    const { rebaja, promo, descripcion } = partesHtml(p);
    return `<article class="producto${enOferta(p) ? " en-oferta" : ""}">${marcoFotoHtml(p, "lazy", rebaja + promo)}<div class="datos">${nombreHtml(p)}${descripcion}${compraHtml(p)}${contenedorControl(p, false)}</div></article>`;
  }

  // Oferta destacada: tarjeta sobria arriba de la grilla, con el rojo solo en porcentaje y precio
  function destacadaHtml(p) {
    const { rebaja } = partesHtml(p);
    const lista = precioNumerico(p.precio), oferta = precioNumerico(p.precio_oferta);
    const antes = p.precio ? `<p class="antes"><span class="solo-lectores">Precio anterior: </span><s>${escaparHtml(textoPrecio(p.precio))}</s></p>` : "";
    const ahorras = lista && oferta && lista - oferta > 0 ? `<p class="ahorras">Ahorrás ${formatoPrecio(lista - oferta)}</p>` : "";
    const promo = p.promo_activa && p.promo ? `<p class="destacada-promo">${escaparHtml(p.promo)}</p>` : "";
    const vence = textoHasta(p) ? `<p class="vence">${textoHasta(p)}</p>` : "";
    return `<article class="destacada">${marcoFotoHtml(p, "eager", rebaja)}<div class="destacada-datos"><div class="destacada-texto">${nombreHtml(p)}${antes}<p class="precio"><span class="solo-lectores">Precio de oferta: </span>${escaparHtml(textoPrecio(p.precio_oferta))}</p>${ahorras}${promo}${vence}${ultimasHtml(p)}</div>${contenedorControl(p, false)}</div></article>`;
  }

  /* ---- Ficha ---- */
  let fichaId = "";
  let irAlCarrito = false;
  let pulsoFondo = false; // evita cerrar si se arrastra desde adentro hacia el fondo

  function fichaHtml(p) {
    const { rebaja, rubro, promo, descripcion } = partesHtml(p);
    const conPrecio = tienePrecio(p);
    return `<div class="ficha-cabeza"><button type="button" class="btn-icono" data-accion="cerrar" aria-label="Cerrar ficha">${ICONO_CERRAR}</button></div><div class="ficha-cuerpo"><div class="foto${p.sin_stock ? " agotada" : ""}">${fotoHtml(p, "eager")}${rebaja}${promo}</div><div class="ficha-datos${enOferta(p) ? " en-oferta" : ""}"><h2 id="fichaNombre">${escaparHtml(p.nombre)}</h2>${compraHtml(p)}${conPrecio || p.sin_stock ? "" : consultaHtml(p, "btn-consulta", "Consultar precio")}${contenedorControl(p, true)}<button type="button" class="btn btn-linea" id="fichaVerCarrito" data-accion="carrito" hidden>Ver carrito</button>${descripcion}${rubro}${conPrecio && !p.sin_stock ? consultaHtml(p, "btn-linea", "Consultar") : ""}<p class="ficha-nota">No se paga en la página. El precio y la disponibilidad se confirman por WhatsApp.</p><p id="fichaAviso" class="solo-lectores" role="status"></p></div></div>`;
  }
  function abrirFicha(id) {
    const p = indice.get(id);
    if (!p || ficha.open) return;
    fichaId = id;
    ficha.innerHTML = fichaHtml(p);
    document.body.style.overflow = "hidden";
    ficha.showModal();
  }

  // Cambia solo el control de cada tarjeta y el de la ficha, así el foco no se pierde
  function pintarControles() {
    [destacadas, grilla, ficha].forEach(zona => zona.querySelectorAll(".control").forEach(el => {
      const cantidad = carrito.get(el.dataset.id) || 0;
      const tipo = cantidad ? "cantidad" : "agregar";
      if (el.dataset.tipo === tipo) {
        if (cantidad) {
          el.querySelector("b").textContent = cantidad;
          el.querySelector('[data-accion="mas"]').setAttribute("aria-disabled", String(cantidad >= tope(indice.get(el.dataset.id))));
        }
        return;
      }
      const teniaFoco = el.contains(document.activeElement);
      el.dataset.tipo = tipo;
      el.innerHTML = controlHtml(indice.get(el.dataset.id), cantidad, zona === ficha);
      if (teniaFoco) el.querySelector(cantidad ? '[data-accion="mas"]' : "button, a").focus();
    }));
  }

  function render() {
    if (!catalogoCargado) return;
    const { lista, sinPrecio } = filtrar();
    porId("contador").textContent = lista.length + (lista.length === 1 ? " producto" : " productos");
    // Sin búsqueda, categoría ni precio, las primeras ofertas con stock van arriba y no se repiten
    const sinFiltros = !buscador.value.trim() && !categoria && numeroCampo(desde) === null && numeroCampo(hasta) === null;
    const arriba = sinFiltros ? PRODUCTOS.filter(p => enOferta(p) && !p.sin_stock).slice(0, MAX_DESTACADAS) : [];
    destacadas.hidden = !arriba.length;
    destacadas.dataset.cantidad = arriba.length;
    destacadas.innerHTML = arriba.map(destacadaHtml).join("");
    grilla.innerHTML = lista.filter(p => !arriba.includes(p)).map(tarjetaHtml).join("");
    porId("notaPrecio").textContent = !sinPrecio ? ""
      : sinPrecio === 1 ? "1 producto con precio a consultar no entra en este filtro."
      : `${sinPrecio} productos con precio a consultar no entran en este filtro.`;
    porId("borrarFiltros").hidden = !(buscador.value || categoria || desde.value || hasta.value || orden.value !== "destacados");
    porId("vacio").hidden = lista.length > 0;
    porId("vacio").textContent = PRODUCTOS.length ? "No encontramos productos con esos filtros." : "Todavía no hay productos en el catálogo.";
    escribirUrl();
  }

  /* ---- Carrito: datos ---- */
  const cantidadValida = n => Number.isInteger(n) && n > 0;
  function leerCarrito() {
    try {
      const datos = JSON.parse(localStorage.getItem(CLAVE_CARRITO) || "[]");
      return new Map(datos
        .filter(e => Array.isArray(e) && cantidadValida(e[1]))
        .map(([id, n]) => [String(id), Math.min(n, MAXIMO)]));
    } catch {
      return new Map(); // bloqueado o dañado
    }
  }
  let carrito = leerCarrito();

  function guardarCarrito() {
    try {
      localStorage.setItem(CLAVE_CARRITO, JSON.stringify([...carrito]));
      return true;
    } catch {
      return false; // sin almacenamiento, el pedido vive mientras la página esté abierta
    }
  }
  // Pasa una sola vez el carrito guardado por nombre al guardado por id
  function migrarCarrito() {
    let viejo;
    try {
      const texto = localStorage.getItem(CLAVE_VIEJA);
      if (texto === null) return;
      viejo = JSON.parse(texto) || {};
    } catch {
      viejo = {};
    }
    Object.entries(viejo).forEach(([nombre, n]) => {
      const p = PRODUCTOS.find(x => x.nombre === nombre);
      if (p && cantidadValida(n) && !carrito.has(String(p.id))) carrito.set(String(p.id), Math.min(n, MAXIMO));
    });
    if (!guardarCarrito()) return;
    try { localStorage.removeItem(CLAVE_VIEJA); } catch { /* bloqueado */ }
  }
  // El carrito guardado se lee antes que el catálogo: al cargar, se recorta al stock
  let ajuste = ""; // aviso visible en el carrito hasta que se cierra
  function ajustarCarrito() {
    const cambios = [];
    carrito.forEach((n, id) => {
      const p = indice.get(id);
      if (!p || n <= tope(p)) return;
      const maximo = tope(p);
      if (maximo) carrito.set(id, maximo);
      else carrito.delete(id);
      cambios.push(`${p.nombre} (${!maximo ? "sin stock, lo quitamos" : maximo === 1 ? "queda 1" : "quedan " + maximo})`);
    });
    if (!cambios.length) return;
    ajuste = `Ajustamos tu carrito al stock: ${cambios.join(", ")}.`;
    guardarCarrito();
  }
  // Ítems que se pueden mostrar; sin catálogo se conservan todos
  const vigentes = () => [...carrito].filter(([id]) => !catalogoCargado || indice.has(id));

  function ponerCantidad(id, cantidad) {
    const final = Math.min(cantidad, tope(indice.get(id)));
    if (final > 0) carrito.set(id, final);
    else carrito.delete(id);
    guardarCarrito();
    pintarCarrito();
    pintarControles();
  }

  function totales() {
    let subtotal = 0, total = 0, pendientes = false;
    const lineas = vigentes().map(([id, cantidad]) => {
      const p = indice.get(id);
      const unidad = precioEfectivo(p);
      const regular = precioNumerico(p.precio) ?? unidad;
      if (unidad === null) pendientes = true;
      else { total += unidad * cantidad; subtotal += regular * cantidad; }
      return { id, p, cantidad, unidad };
    });
    return { lineas, subtotal, total, ahorro: Math.max(0, subtotal - total), pendientes };
  }

  /* ---- Carrito: panel ---- */
  let listo = false; // la primera pintada no anima el contador
  let quitado = null; // { antes: Map, ids: Set } para "Deshacer"

  function itemHtml({ id, p, cantidad, unidad }) {
    const idHtml = escaparHtml(id), nombre = escaparHtml(p.nombre);
    const img = p.imagen ? `<img src="${escaparHtml(p.imagen)}" alt="" width="56" height="56">` : "";
    let precio = escaparHtml(textoPrecio(p.precio) || "Precio a consultar");
    if (enOferta(p)) {
      precio = `<strong class="rebajado">${escaparHtml(textoPrecio(p.precio_oferta))}</strong>` +
        (p.precio ? ` <span class="solo-lectores">Precio anterior: </span><s>${escaparHtml(textoPrecio(p.precio))}</s>` : "");
    }
    const promo = p.promo_activa && p.promo ? `<span class="cartel">${escaparHtml(p.promo)}</span>` : "";
    return `<li class="cart-item"><div class="cart-mini">${img}</div><div class="cart-info"><p class="cart-nombre">${nombre}</p><p class="cart-unidad">${precio}</p>${promo}${ultimasHtml(p)}</div><button type="button" class="btn-icono remove-btn" data-accion="quitar" data-id="${idHtml}" aria-label="Quitar ${nombre} del carrito">${ICONO_QUITAR}</button>${selectorHtml(idHtml, nombre, cantidad, "unidades", tope(p))}<p class="cart-linea">${unidad === null ? "A consultar" : formatoPrecio(unidad * cantidad)}</p></li>`;
  }

  function pintarCarrito() {
    const items = vigentes();
    const unidades = items.reduce((suma, [, n]) => suma + n, 0);
    const resumen = catalogoCargado ? totales() : null;

    const contador = porId("cartCount");
    if (listo && unidades > Number(contador.textContent) && !sinMovimiento.matches) {
      contador.animate({ transform: ["scale(1.5)", "none"] }, { duration: 400, easing: "cubic-bezier(.16, 1, .3, 1)" });
    }
    contador.textContent = unidades;
    listo = true;
    const monto = resumen && resumen.total ? formatoPrecio(resumen.total) : "";
    porId("cartSubtotal").textContent = monto;
    cartBtn.setAttribute("aria-label", `Mi carrito, ${unidades} ${unidades === 1 ? "producto" : "productos"}${monto ? ", subtotal " + monto : ""}`);

    const conDetalle = Boolean(resumen && items.length);
    porId("cartDatos").hidden = !conDetalle;
    porId("cartSummary").hidden = !conDetalle;
    const avisoAjuste = ajuste ? `<p class="cart-ajuste" role="status">${escaparHtml(ajuste)}</p>` : "";
    if (!conDetalle) {
      cartItems.innerHTML = avisoAjuste + (items.length
        ? '<p class="cart-empty">Todavía no pudimos cargar el catálogo. Tus productos siguen guardados.</p>'
        : '<div class="cart-empty"><p>Tu carrito está vacío.</p><button type="button" class="btn btn-linea" data-accion="ver">Ver productos</button></div>');
      return;
    }
    cartItems.innerHTML = avisoAjuste + `<ul>${resumen.lineas.map(itemHtml).join("")}</ul>`;
    porId("cartRegular").textContent = formatoPrecio(resumen.subtotal);
    porId("filaAhorro").hidden = !resumen.ahorro;
    porId("cartAhorro").textContent = formatoPrecio(resumen.ahorro);
    porId("cartTotal").textContent = formatoPrecio(resumen.total);
    porId("cartNote").hidden = !resumen.pendientes;
  }

  function olvidarQuitado() {
    quitado = null;
    porId("deshacerTexto").textContent = "";
    porId("deshacerBtn").hidden = true;
  }
  function quitar(ids, texto) {
    quitado = { antes: new Map(carrito), ids: new Set(ids) };
    ids.forEach(id => carrito.delete(id));
    guardarCarrito();
    pintarCarrito();
    pintarControles();
    porId("deshacerTexto").textContent = texto;
    porId("deshacerBtn").hidden = false;
    porId("deshacerBtn").focus();
  }
  function deshacer() {
    if (!quitado) return;
    const nuevo = new Map();
    quitado.antes.forEach((n, id) => {
      const cantidad = carrito.get(id) ?? (quitado.ids.has(id) ? Math.min(n, tope(indice.get(id))) : 0);
      if (cantidad) nuevo.set(id, cantidad);
    });
    carrito.forEach((n, id) => nuevo.set(id, n));
    carrito = nuevo;
    olvidarQuitado();
    guardarCarrito();
    pintarCarrito();
    pintarControles();
    cerrarBtn.focus();
  }

  let abridor = null;
  function abrirCarrito() {
    abridor = document.activeElement;
    cartBackdrop.hidden = false;
    cartPanel.inert = false;
    cartPanel.classList.add("open");
    fondo.forEach(el => { el.inert = true; });
    document.body.style.overflow = "hidden";
    cerrarBtn.focus();
  }
  function cerrarCarrito() {
    cartBackdrop.hidden = true;
    cartPanel.classList.remove("open");
    cartPanel.inert = true;
    fondo.forEach(el => { el.inert = false; });
    document.body.style.overflow = "";
    olvidarQuitado();
    if (ajuste) { ajuste = ""; pintarCarrito(); }
    (abridor && abridor !== document.body ? abridor : cartBtn).focus();
  }

  function finalizarCompra() {
    const { lineas, total, ahorro, pendientes } = totales();
    if (!lineas.length) return;
    const detalle = lineas.map(({ p, cantidad, unidad }) => {
      let linea = `• ${p.nombre} x ${cantidad}: `;
      linea += unidad === null ? "precio a consultar" : formatoPrecio(unidad * cantidad);
      if (enOferta(p)) linea += ` (oferta, ${textoPrecio(p.precio_oferta)} c/u)`;
      else if (unidad !== null) linea += ` (${formatoPrecio(unidad)} c/u)`;
      if (p.promo_activa && p.promo) linea += ` [promo: ${p.promo}]`;
      return linea;
    });
    const mensaje = ["¡Hola, Grau Bike! Quiero hacer este pedido:", "", ...detalle, ""];
    if (ahorro) mensaje.push("Ahorro por ofertas: " + formatoPrecio(ahorro));
    if (pendientes) {
      mensaje.push("Subtotal de productos con precio publicado: " + formatoPrecio(total),
        "Hay productos con precio a consultar.");
    } else {
      mensaje.push("Total: " + formatoPrecio(total));
    }
    const nombre = porId("pedidoNombre").value.trim();
    const notas = porId("pedidoNotas").value.trim();
    if (nombre) mensaje.push("", "Mi nombre: " + nombre);
    if (notas) mensaje.push("", "Aclaraciones: " + notas);
    mensaje.push("", "¿Me confirman disponibilidad y cómo continuar?");
    window.open(`https://wa.me/${WHATSAPP_NUMERO}?text=${encodeURIComponent(mensaje.join("\n"))}`, "_blank", "noopener");
  }

  /* ---- Eventos ---- */
  // El buscador está en la cabecera fija: si la página estaba abajo, vuelve arriba para ver los resultados
  buscador.addEventListener("input", () => {
    render();
    const cabecera = document.querySelector(".cabecera").getBoundingClientRect().bottom;
    if (porId("contador").getBoundingClientRect().top < cabecera) window.scrollTo({ top: 0, behavior: "instant" });
  });
  [desde, hasta].forEach(campo => {
    campo.addEventListener("input", render);
    // Al terminar de escribir, si quedaron cruzados se intercambian
    campo.addEventListener("change", () => {
      const min = numeroCampo(desde), max = numeroCampo(hasta);
      if (min !== null && max !== null && min > max) [desde.value, hasta.value] = [hasta.value, desde.value];
      render();
    });
  });
  orden.addEventListener("change", render);
  categorias.addEventListener("click", e => {
    const btn = e.target.closest("button[data-cat]");
    if (!btn) return;
    elegirCategoria(btn.dataset.cat);
    render();
  });
  porId("borrarFiltros").addEventListener("click", () => {
    buscador.value = desde.value = hasta.value = "";
    orden.value = "destacados";
    elegirCategoria("");
    render();
    categorias.querySelector("button").focus();
  });
  porId("reintentar").addEventListener("click", cargarProductos);

  // En compu los campos de precio van siempre a la vista; en celular se abren si la URL ya trae un precio
  const ajustarFiltros = () => { filtros.open = pantallaAncha.matches || Boolean(desde.value || hasta.value); };
  pantallaAncha.addEventListener("change", ajustarFiltros);

  // Compra desde la grilla o desde la ficha
  function comprar(id, accion) {
    const antes = carrito.get(id) || 0;
    const p = indice.get(id);
    if (accion !== "menos" && antes >= tope(p)) {
      if (conStock(p)) porId(ficha.open ? "fichaAviso" : "aviso").textContent = SIN_MAS;
      return;
    }
    const cantidad = antes + (accion === "menos" ? -1 : 1);
    olvidarQuitado();
    ponerCantidad(id, cantidad);
    const nombre = indice.get(id).nombre;
    // Con la ficha abierta, lo de afuera queda inerte: el aviso va adentro
    porId(ficha.open ? "fichaAviso" : "aviso").textContent = cantidad
      ? `${nombre}: ${cantidad} en el carrito.`
      : `${nombre} se quitó del carrito.`;
    if (accion !== "menos" && !sinMovimiento.matches) {
      cartBtn.animate([{ transform: "scale(1)" }, { transform: "scale(1.08)" }, { transform: "scale(1)" }], { duration: 240 });
    }
  }
  [destacadas, grilla].forEach(zona => zona.addEventListener("click", e => {
    const el = e.target.closest("[data-accion]");
    if (!el) return;
    if (el.dataset.accion === "ver") abrirFicha(el.dataset.id);
    else comprar(el.dataset.id, el.dataset.accion);
  }));
  ficha.addEventListener("pointerdown", e => { pulsoFondo = e.target === ficha; });
  ficha.addEventListener("click", e => {
    if (e.target === ficha) {
      if (pulsoFondo) ficha.close();
      return;
    }
    const btn = e.target.closest("button[data-accion]");
    if (!btn) return;
    const accion = btn.dataset.accion;
    if (accion === "cerrar" || accion === "carrito") {
      irAlCarrito = accion === "carrito";
      ficha.close();
      return;
    }
    comprar(btn.dataset.id, accion);
    porId("fichaVerCarrito").hidden = !carrito.get(btn.dataset.id);
  });
  // "close" llega después de close(): el carrito se abre recién acá, con el foco ya en la tarjeta
  ficha.addEventListener("close", () => {
    document.body.style.overflow = "";
    ficha.innerHTML = "";
    porId("explorar").querySelector(`.ver-producto[data-id="${CSS.escape(fichaId)}"]`)?.focus({ preventScroll: true });
    if (irAlCarrito) {
      irAlCarrito = false;
      abrirCarrito();
    }
  });
  // Si una foto falla, se quita y queda el marcador. "error" no burbujea: se escucha en captura.
  [destacadas, grilla, cartItems, ficha].forEach(zona => zona.addEventListener("error", e => {
    if (e.target.tagName === "IMG") e.target.remove();
  }, true));

  cartItems.addEventListener("click", e => {
    const btn = e.target.closest("button[data-accion]");
    if (!btn) return;
    const id = btn.dataset.id, accion = btn.dataset.accion;
    if (accion === "ver") {
      cerrarCarrito();
      porId("contenido").scrollIntoView();
      (categorias.querySelector("button") || porId("contenido")).focus({ preventScroll: true });
      return;
    }
    const cantidad = carrito.get(id);
    if (accion === "quitar" || (accion === "menos" && cantidad === 1)) {
      quitar([id], `Quitaste ${indice.get(id).nombre}.`);
      return;
    }
    if (accion === "mas" && cantidad >= tope(indice.get(id))) {
      // La región del panel: con el diálogo abierto, la de afuera no se anuncia
      if (conStock(indice.get(id))) { olvidarQuitado(); porId("deshacerTexto").textContent = SIN_MAS; }
      return;
    }
    olvidarQuitado();
    ponerCantidad(id, cantidad + (accion === "mas" ? 1 : -1));
    // La lista se volvió a dibujar: el foco queda en el mismo control
    const igual = [...cartItems.querySelectorAll("button[data-accion]")]
      .find(b => b.dataset.accion === accion && b.dataset.id === id);
    (igual || cerrarBtn).focus();
  });

  porId("vaciarBtn").addEventListener("click", () => quitar([...carrito.keys()], "Vaciaste el carrito."));
  porId("deshacerBtn").addEventListener("click", deshacer);
  cartBtn.addEventListener("click", abrirCarrito);
  cartBackdrop.addEventListener("click", cerrarCarrito);
  cerrarBtn.addEventListener("click", cerrarCarrito);
  porId("checkoutBtn").addEventListener("click", finalizarCompra);

  document.addEventListener("keydown", e => {
    if (!cartPanel.classList.contains("open")) return;
    if (e.key === "Escape") { e.preventDefault(); cerrarCarrito(); return; }
    if (e.key !== "Tab") return;
    const focos = [...cartPanel.querySelectorAll("button, input, textarea")]
      .filter(el => !el.disabled && el.getClientRects().length);
    const primero = focos[0], ultimo = focos[focos.length - 1];
    const afuera = !focos.includes(document.activeElement);
    if (e.shiftKey && (afuera || document.activeElement === primero)) { e.preventDefault(); ultimo.focus(); }
    else if (!e.shiftKey && (afuera || document.activeElement === ultimo)) { e.preventDefault(); primero.focus(); }
  });

  leerUrl();
  ajustarFiltros();
  pintarCarrito();
  cargarProductos();
})();
