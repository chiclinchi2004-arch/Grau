/* Panel de productos. window.GRAU_CSRF lo define admin.php. */
(function () {
  "use strict";
  const CSRF = window.GRAU_CSRF;
  const $ = id => document.getElementById(id);
  let productos = [];
  let cargado = false;
  let editando = null;      // producto en edición (null = alta)
  let porEliminar = null;
  let fotoBlob = null;
  let fotoUrl = "";
  let fotoTurno = 0;        // descarta lecturas de fotos anteriores
  let ocupado = false;

  async function enviar(url, datos) {
    datos.append("csrf", CSRF);
    let resp;
    try {
      resp = await fetch(url, { method: "POST", body: datos });
    } catch (e) {
      throw new Error("No se pudo conectar con el servidor.");
    }
    if (resp.status === 401) {
      location.reload();
      return new Promise(() => {});
    }
    let data = null;
    try { data = await resp.json(); } catch (e) {}
    if (!resp.ok || !data || data.ok !== true) {
      throw new Error((data && data.error) || "El servidor respondió con un error (" + resp.status + ").");
    }
    return data;
  }

  let avisoTimer;
  function avisar(texto) {
    clearTimeout(avisoTimer);
    $("aviso").textContent = texto;
    avisoTimer = setTimeout(() => { $("aviso").textContent = ""; }, 4000);
  }

  // Los textos de productos entran siempre por textContent (sin HTML)
  function crear(tag, clase, texto) {
    const el = document.createElement(tag);
    if (clase) el.className = clase;
    if (texto !== undefined) el.textContent = texto;
    return el;
  }

  function marcadorSinFoto() {
    return $("tplSinFoto").content.firstElementChild.cloneNode(true);
  }

  function hoy() {
    const d = new Date();
    return new Date(d.getTime() - d.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
  }

  // Misma lectura de precios que el catálogo
  function precioNumerico(precio) {
    const n = Number(String(precio || "").replace(/[^0-9,]/g, "").replace(/,/g, "."));
    return Number.isFinite(n) && n > 0 ? n : null;
  }

  // [clase, texto] de cada estado de oferta o promo
  function estadoOferta(p) {
    if (!p.precio_oferta && !p.promo) return [];
    if (p.oferta_hasta && p.oferta_hasta < hoy()) return [["vencida", "Oferta vencida"]];
    const estados = [];
    if (p.oferta_activa) estados.push(["cartel", p.descuento > 0 ? "Oferta -" + p.descuento + "%" : "Oferta"]);
    else if (p.precio_oferta) estados.push(["vencida", "Oferta sin efecto"]);
    if (p.promo_activa && p.promo) estados.push(["cartel", "Promo: " + p.promo]);
    return estados;
  }

  function crearFila(p) {
    const li = crear("li", "fila");
    const mini = crear("div", "mini");
    mini.setAttribute("aria-hidden", "true");
    if (p.imagen) {
      const img = crear("img");
      img.alt = "";
      img.loading = "lazy";
      img.addEventListener("error", () => { mini.replaceChildren(marcadorSinFoto()); });
      img.src = p.imagen;
      mini.appendChild(img);
    } else {
      mini.appendChild(marcadorSinFoto());
    }
    const info = crear("div");
    info.append(crear("div", "nombre", p.nombre), crear("div", "precio", p.precio || "Sin precio"));
    const etiquetas = crear("div", "etiquetas");
    etiquetas.append(crear("span", "", p.categoria || "Sin categoría"));
    estadoOferta(p).forEach(([clase, texto]) => etiquetas.append(crear("span", clase, texto)));
    if (p.sin_stock) etiquetas.append(crear("span", "sin-stock", "Sin stock"));
    else if (p.ultimas) etiquetas.append(crear("span", "ultimas", p.cantidad === 1 ? "Última unidad" : "Últimas " + p.cantidad));
    else if (typeof p.cantidad === "number") etiquetas.append(crear("span", "", "Stock: " + p.cantidad));
    info.append(etiquetas);
    const acciones = crear("div", "acciones");
    const editar = crear("button", "btn btn-suave", "Editar");
    editar.type = "button";
    editar.dataset.editar = p.id;
    editar.setAttribute("aria-label", "Editar " + p.nombre);
    editar.addEventListener("click", () => abrirProducto(p));
    const eliminar = crear("button", "btn btn-borrar", "Eliminar");
    eliminar.type = "button";
    eliminar.setAttribute("aria-label", "Eliminar " + p.nombre);
    eliminar.addEventListener("click", () => abrirEliminar(p));
    acciones.append(editar, eliminar);
    li.append(mini, info, acciones);
    return li;
  }

  function render() {
    if (!cargado) return;
    const q = $("buscador").value.trim().toLowerCase();
    const filtrados = productos.filter(p => !q || (p.nombre + " " + p.descripcion).toLowerCase().includes(q));
    $("contador").textContent = (q ? filtrados.length + " de " + productos.length : productos.length)
      + (productos.length === 1 ? " producto" : " productos");
    $("lista").replaceChildren(...filtrados.map(crearFila));
    $("lista").hidden = !filtrados.length;
    $("vacio").hidden = productos.length > 0;
    $("sinResultados").hidden = !productos.length || filtrados.length > 0;
  }

  async function cargar() {
    $("errorCarga").hidden = true;
    $("cargando").hidden = cargado;
    try {
      const resp = await fetch("api/productos.php", { cache: "no-store" });
      if (!resp.ok) throw new Error();
      const data = await resp.json();
      if (!Array.isArray(data)) throw new Error();
      productos = data;
      cargado = true;
      render();
    } catch (e) {
      cargado = false;
      $("lista").hidden = true;
      $("vacio").hidden = true;
      $("sinResultados").hidden = true;
      $("contador").textContent = "";
      $("errorCargaTexto").textContent = "No se pudieron cargar los productos.";
      $("errorCarga").hidden = false;
    }
    $("cargando").hidden = true;
  }

  // ---- Alta y edición ----
  function mostrarVista(src) {
    $("vistaImg").hidden = !src;
    $("vistaVacia").hidden = !!src;
    if (src) $("vistaImg").src = src;
    else $("vistaImg").removeAttribute("src");
  }

  function limpiarFoto() {
    fotoTurno++;
    fotoBlob = null;
    if (fotoUrl) URL.revokeObjectURL(fotoUrl);
    fotoUrl = "";
  }

  function ocupar(estado) {
    ocupado = estado;
    $("guardar").disabled = estado;
    $("cancelar").disabled = estado;
    $("siEliminar").disabled = estado;
    $("noEliminar").disabled = estado;
    if (!estado) {
      $("guardar").removeAttribute("aria-busy");
      $("siEliminar").removeAttribute("aria-busy");
    }
  }

  // Muestra el descuento mientras se escribe y devuelve el error, si lo hay
  function revisarOferta() {
    const texto = $("precioOferta").value.trim();
    const precio = precioNumerico($("precio").value);
    const oferta = precioNumerico(texto);
    let error = "";
    let vista = "";
    if (texto) {
      if (precio === null) error = "Para cargar una oferta, poné primero el precio.";
      else if (oferta === null || oferta >= precio) error = "El precio de oferta tiene que ser menor al precio.";
      // Mismo redondeo que producto_publico(); bajo el 1% no se muestra porcentaje
      else {
        const descuento = Math.floor((precio - oferta) * 100 / precio + 1e-9);
        vista = descuento > 0 ? descuento + "% de descuento" : "Menos del 1% de descuento";
      }
    }
    $("descuentoVista").textContent = error || vista;
    $("descuentoVista").classList.toggle("error", !!error);
    $("precioOferta").setAttribute("aria-invalid", String(!!error));
    return error;
  }
  $("precio").addEventListener("input", revisarOferta);
  $("precioOferta").addEventListener("input", revisarOferta);

  // Un texto inválido en un number da value '': la validación frena el envío para que no se guarde como vacío
  $("cantidad").addEventListener("invalid", e => {
    e.preventDefault();
    $("errorProducto").textContent = "La cantidad tiene que ser un número entero de 0 a 9999, o quedar vacía.";
    $("cantidad").setAttribute("aria-invalid", "true");
    if ($("formProducto").querySelector(":invalid") === $("cantidad")) $("cantidad").focus();
  });
  $("cantidad").addEventListener("input", () => {
    if (!$("cantidad").hasAttribute("aria-invalid")) return;
    $("cantidad").removeAttribute("aria-invalid");
    $("errorProducto").textContent = "";
  });

  function abrirProducto(p) {
    editando = p || null;
    limpiarFoto();
    ocupar(false);
    $("formProducto").reset();
    $("errorProducto").textContent = "";
    $("tituloProducto").textContent = editando ? "Editar producto" : "Agregar producto";
    $("guardar").textContent = "Guardar";
    $("nombre").value = editando ? editando.nombre : "";
    $("precio").value = editando ? editando.precio || "" : "";
    $("cantidad").value = editando?.cantidad ?? "";
    $("cantidad").removeAttribute("aria-invalid");
    const categoria = (editando && editando.categoria) || "";
    // Si la lista no la tiene, se agrega para no borrarla al guardar
    if (![...$("categoria").options].some(o => o.value === categoria)) $("categoria").add(new Option(categoria, categoria));
    $("categoria").value = categoria;
    $("precioOferta").value = (editando && editando.precio_oferta) || "";
    $("promo").value = (editando && editando.promo) || "";
    $("ofertaHasta").value = (editando && editando.oferta_hasta) || "";
    revisarOferta();
    $("descripcion").value = editando ? editando.descripcion || "" : "";
    $("fotoLabel").textContent = editando ? "Cambiar foto (opcional)" : "Foto";
    $("fotoAyuda").textContent = editando
      ? "Si no elegís una foto nueva, se mantiene la actual."
      : "La imagen se achica automáticamente antes de subirla.";
    $("foto").required = !editando;
    mostrarVista(editando ? editando.imagen : "");
    $("dlgProducto").showModal();
    $("nombre").focus();
  }

  // Redimensiona a 1000 px como máximo y convierte a JPEG (fondo blanco)
  function reducirImagen(url) {
    return new Promise((resolve, reject) => {
      const img = new Image();
      img.onerror = reject;
      img.onload = () => {
        const maxLado = 1000;
        const escala = Math.min(1, maxLado / Math.max(img.naturalWidth, img.naturalHeight));
        const canvas = document.createElement("canvas");
        canvas.width = Math.max(1, Math.round(img.naturalWidth * escala));
        canvas.height = Math.max(1, Math.round(img.naturalHeight * escala));
        const ctx = canvas.getContext("2d");
        if (!ctx) return reject();
        ctx.fillStyle = "#fff"; // fondo del JPEG, no es un color de la interfaz
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
        canvas.toBlob(b => b ? resolve(b) : reject(), "image/jpeg", 0.82);
      };
      img.src = url;
    });
  }

  $("foto").addEventListener("change", async () => {
    const archivo = $("foto").files[0];
    limpiarFoto();
    const turno = fotoTurno;
    $("errorProducto").textContent = "";
    mostrarVista(editando ? editando.imagen : "");
    $("guardar").disabled = false;
    if (!archivo) return;
    $("guardar").disabled = true;
    const original = URL.createObjectURL(archivo);
    try {
      const blob = await reducirImagen(original);
      if (turno !== fotoTurno) return;
      fotoBlob = blob;
      fotoUrl = URL.createObjectURL(blob);
      mostrarVista(fotoUrl);
    } catch (e) {
      if (turno !== fotoTurno) return;
      $("foto").value = "";
      $("errorProducto").textContent = "El navegador no pudo leer esa imagen. Probá con una foto JPG, PNG o WebP.";
    } finally {
      URL.revokeObjectURL(original);
      if (turno === fotoTurno) $("guardar").disabled = false;
    }
  });

  $("formProducto").addEventListener("submit", async e => {
    e.preventDefault();
    if (ocupado) return;
    const nombre = $("nombre").value.trim();
    const descripcion = $("descripcion").value.trim();
    const error = $("errorProducto");
    error.textContent = "";
    if (!nombre || !descripcion) { error.textContent = "Completá el nombre y la descripción."; return; }
    if (!editando && !fotoBlob) { error.textContent = "Elegí una foto para publicar."; return; }
    const errorOferta = revisarOferta();
    if (errorOferta) { error.textContent = errorOferta; $("precioOferta").focus(); return; }

    const datos = new FormData();
    datos.append("accion", "guardar");
    if (editando) datos.append("id", editando.id);
    datos.append("nombre", nombre);
    datos.append("precio", $("precio").value.trim());
    datos.append("descripcion", descripcion);
    const cantidad = $("cantidad").value;
    datos.append("cantidad", cantidad === "" ? "" : String(Number(cantidad)));
    datos.append("categoria", $("categoria").value);
    datos.append("precio_oferta", $("precioOferta").value.trim());
    datos.append("promo", $("promo").value.trim());
    datos.append("oferta_hasta", $("ofertaHasta").value);
    if (fotoBlob) datos.append("foto", fotoBlob, "foto.jpg");

    const esEdicion = !!editando;
    ocupar(true);
    $("guardar").setAttribute("aria-busy", "true");
    $("guardar").textContent = "Guardando...";
    try {
      const data = await enviar("api/admin_productos.php", datos);
      $("dlgProducto").close();
      avisar(esEdicion ? "Cambios guardados." : "Producto publicado.");
      await cargar();
      const id = data.producto && data.producto.id;
      const boton = id ? document.querySelector('[data-editar="' + Number(id) + '"]') : null;
      (boton || $("agregar")).focus();
    } catch (err) {
      error.textContent = err.message;
    } finally {
      ocupar(false);
      $("guardar").textContent = "Guardar";
    }
  });

  // ---- Eliminar ----
  function abrirEliminar(p) {
    porEliminar = p;
    ocupar(false);
    $("nombreEliminar").textContent = p.nombre;
    $("errorEliminar").textContent = "";
    $("siEliminar").textContent = "Eliminar";
    $("dlgEliminar").showModal();
  }

  $("siEliminar").addEventListener("click", async () => {
    if (ocupado || !porEliminar) return;
    const datos = new FormData();
    datos.append("accion", "eliminar");
    datos.append("id", porEliminar.id);
    ocupar(true);
    $("siEliminar").setAttribute("aria-busy", "true");
    $("siEliminar").textContent = "Eliminando...";
    $("errorEliminar").textContent = "";
    try {
      await enviar("api/admin_productos.php", datos);
      $("dlgEliminar").close();
      avisar("Producto eliminado.");
      await cargar();
      $("agregar").focus();
    } catch (err) {
      $("errorEliminar").textContent = err.message;
    } finally {
      ocupar(false);
      $("siEliminar").textContent = "Eliminar";
    }
  });

  // ---- Aviso del catálogo ----
  function pintarEstadoAviso() {
    const vence = $("avisoHasta").value;
    $("avisoEstado").textContent = !$("avisoTexto").value.trim() ? "Sin aviso"
      : vence && vence < hoy() ? "Vencido" : "Publicado";
  }

  async function guardarAviso(quitar) {
    const texto = quitar ? "" : $("avisoTexto").value.trim();
    const hasta = texto ? $("avisoHasta").value : "";
    $("errorAviso").textContent = "";
    if (!quitar && !texto) { $("errorAviso").textContent = "Escribí el texto del aviso, o usá Quitar."; return; }
    const datos = new FormData();
    datos.append("accion", "guardar_aviso");
    datos.append("texto", texto);
    datos.append("hasta", hasta);
    const botones = [$("guardarAviso"), $("quitarAviso")];
    botones.forEach(b => { b.disabled = true; });
    try {
      await enviar("api/admin_productos.php", datos);
      $("avisoTexto").value = texto;
      $("avisoHasta").value = hasta;
      pintarEstadoAviso();
      avisar(quitar ? "Aviso quitado." : "Aviso guardado.");
    } catch (err) {
      $("errorAviso").textContent = err.message;
    } finally {
      botones.forEach(b => { b.disabled = false; });
    }
  }
  $("formAviso").addEventListener("submit", e => { e.preventDefault(); guardarAviso(false); });
  $("quitarAviso").addEventListener("click", () => guardarAviso(true));
  pintarEstadoAviso();

  $("cancelar").addEventListener("click", () => $("dlgProducto").close());
  $("noEliminar").addEventListener("click", () => $("dlgEliminar").close());
  // No cerrar con Escape mientras hay un envío en curso
  [$("dlgProducto"), $("dlgEliminar")].forEach(d => d.addEventListener("cancel", e => { if (ocupado) e.preventDefault(); }));

  $("salir").addEventListener("click", async () => {
    $("salir").disabled = true;
    try {
      await enviar("api/logout.php", new FormData());
      location.reload();
    } catch (err) {
      $("salir").disabled = false;
      avisar(err.message);
    }
  });

  $("agregar").addEventListener("click", () => abrirProducto(null));
  $("agregarPrimero").addEventListener("click", () => abrirProducto(null));
  $("borrarBusqueda").addEventListener("click", () => {
    $("buscador").value = "";
    render();
    $("buscador").focus();
  });
  $("buscador").addEventListener("input", render);
  $("reintentar").addEventListener("click", cargar);
  cargar();
})();
