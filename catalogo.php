<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#000000">
  <meta http-equiv="Content-Security-Policy" content="default-src 'self'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline'; script-src 'self' 'unsafe-inline'; connect-src 'self'; frame-ancestors 'none';">
  <title>Catálogo | Grau Bike</title>
  <style>
    :root {
      --navy: #102d43;
      --blue: #7bc9e8;
      --bg: #0b0d0e;
      --card: #121516;
      --line: #262d31;
      --ink: #f2f4f5;
      --muted: #9aa4aa;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: Inter, system-ui, -apple-system, Segoe UI, sans-serif;
      background: var(--bg);
      color: var(--ink);
    }
    .topbar {
      background: var(--navy);
      color: #eaf6fb;
      text-align: center;
      padding: 7px 12px;
      font-size: 11px;
      letter-spacing: .4px;
    }
    .hero {
      background: radial-gradient(circle at 80% 35%, rgba(123,201,232,.18), transparent 32%),
                  linear-gradient(120deg, #050607, #102d43 68%, #0b0d0e);
      padding: 24px 14px 20px;
      border-bottom: 1px solid #1d2225;
    }
    .wrap { max-width: 1160px; margin: auto; }
    .brand-row {
      display: flex;
      align-items: center;
      gap: 11px;
      margin-bottom: 8px;
    }
    .brand-row img {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid var(--blue);
    }
    .eyebrow {
      color: var(--blue);
      font-size: 10px;
      font-weight: 800;
      letter-spacing: 1.8px;
      text-transform: uppercase;
    }
    h1 {
      margin: 2px 0 0;
      font-size: clamp(24px, 5vw, 42px);
      line-height: 1.05;
    }
    .hero p {
      margin: 6px 0 0;
      color: #c9dbe5;
      font-size: 13px;
      line-height: 1.45;
    }
    main { padding: 18px 12px 68px; }
    .tools {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 10px;
    }
    .search {
      flex: 1 1 200px;
      padding: 9px 12px;
      border-radius: 8px;
      border: 1px solid #2a3135;
      background: #151a1c;
      color: #fff;
      font-size: 13px;
    }
    .search:focus { outline: 2px solid var(--blue); border-color: var(--blue); }
    .count {
      color: var(--muted);
      font-size: 12px;
      margin-bottom: 12px;
    }

    /* Panel Admin */
    .admin-panel {
      display: none;
      background: var(--card);
      border: 1px solid var(--blue);
      border-radius: 12px;
      padding: 16px;
      margin-bottom: 18px;
    }
    body.admin-activo .admin-panel { display: block; }
    .admin-head {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 14px;
      padding-bottom: 10px;
      border-bottom: 1px solid var(--line);
    }
    .admin-head h2 { margin: 0; font-size: 16px; color: var(--blue); }
    .admin-head-actions { display: flex; gap: 8px; flex-wrap: wrap; }
    .export-btn {
      border: 0;
      background: var(--blue);
      color: #06141c;
      font-weight: 800;
      font-size: 12px;
      padding: 8px 12px;
      border-radius: 7px;
      cursor: pointer;
    }
    .export-btn:hover { background: #fff; }
    .admin-picker {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      align-items: center;
      background: #0d1113;
      border: 1px solid var(--line);
      border-radius: 9px;
      padding: 10px 12px;
      margin-bottom: 14px;
    }
    .admin-picker label {
      font-size: 12px;
      color: var(--blue);
      font-weight: 700;
    }
    .admin-picker select {
      flex: 1 1 240px;
      padding: 8px 10px;
      border-radius: 7px;
      border: 1px solid #2a3135;
      background: #151a1c;
      color: #fff;
      font-size: 13px;
    }
    .admin-form {
      display: grid;
      grid-template-columns: 1fr;
      gap: 12px;
    }
    @media (min-width: 760px) {
      .admin-form { grid-template-columns: 1fr 1fr; }
      .admin-form .full { grid-column: 1 / -1; }
    }
    .field label {
      display: block;
      font-size: 12px;
      color: var(--muted);
      margin-bottom: 5px;
    }
    .field input, .field textarea {
      width: 100%;
      padding: 9px 11px;
      border-radius: 8px;
      border: 1px solid #2a3135;
      background: #151a1c;
      color: #fff;
      font-size: 13px;
      font-family: inherit;
    }
    .field input:focus, .field textarea:focus {
      outline: 2px solid var(--blue);
      border-color: var(--blue);
    }
    .preview-wrap {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-top: 8px;
      flex-wrap: wrap;
    }
    .preview-box {
      width: 84px;
      height: 64px;
      border-radius: 8px;
      border: 1px dashed #3a484e;
      background: #151a1c;
      display: grid;
      place-items: center;
      overflow: hidden;
      font-size: 11px;
      color: var(--muted);
    }
    .preview-box img { width: 100%; height: 100%; object-fit: cover; }
    .form-actions { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
    .publish-btn {
      border: 0;
      background: #25d366;
      color: #062b17;
      font-weight: 900;
      font-size: 13px;
      padding: 10px 16px;
      border-radius: 8px;
      cursor: pointer;
    }
    .publish-btn:hover { filter: brightness(1.06); }
    .admin-card-actions {
      display: none;
      position: absolute;
      top: 7px;
      right: 7px;
      z-index: 5;
      gap: 5px;
    }
    body.admin-activo .admin-card-actions { display: flex; }
    .edit-prod-btn {
      border: 1px solid var(--blue);
      background: #102d43;
      color: var(--blue);
      font-size: 11px;
      font-weight: 800;
      padding: 5px 9px;
      border-radius: 6px;
      cursor: pointer;
      box-shadow: 0 2px 8px rgba(0,0,0,.65);
    }
    .edit-prod-btn:hover { background: var(--blue); color: #06141c; }
    .del-prod-btn {
      border: 0;
      background: #9e1b1b;
      color: #fff;
      font-size: 11px;
      font-weight: 800;
      padding: 5px 8px;
      border-radius: 6px;
      cursor: pointer;
      box-shadow: 0 2px 8px rgba(0,0,0,.65);
    }

    /* Modal login admin */
    .login-backdrop {
      display: none;
      position: fixed;
      inset: 0;
      z-index: 40;
      background: rgba(0, 0, 0, .82);
      align-items: center;
      justify-content: center;
      padding: 14px;
    }
    .login-backdrop.open { display: flex; }
    .login-box {
      width: 100%;
      max-width: 360px;
      background: #101719;
      border: 1px solid #34434a;
      border-radius: 12px;
      padding: 20px;
    }
    .login-box h3 { margin: 0 0 6px; font-size: 18px; }
    .login-box p { margin: 0 0 12px; font-size: 12px; color: var(--muted); }
    .login-box input {
      width: 100%;
      padding: 10px 12px;
      border-radius: 8px;
      border: 1px solid #2a3135;
      background: #151a1c;
      color: #fff;
      font-size: 13px;
      margin-bottom: 12px;
    }
    .login-actions { display: flex; gap: 8px; justify-content: flex-end; }
    .del-btn {
      border: 1px solid #c0392b;
      background: #9e1b1b;
      color: #fff;
      font-weight: 800;
      font-size: 12px;
      padding: 8px 12px;
      border-radius: 8px;
      cursor: pointer;
      margin-left: auto;
    }
    .del-btn:hover { background: #c0392b; }
    .cancel-btn {
      border: 1px solid #3a484e;
      background: #1b2529;
      color: #fff;
      border-radius: 8px;
      padding: 8px 12px;
      font-size: 12px;
      cursor: pointer;
    }

    /* En celular: 2 columnas compactas para ver ~4 productos en pantalla */
    .grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 10px;
    }
    @media (min-width: 760px) {
      .grid { grid-template-columns: repeat(4, 1fr); gap: 16px; }
    }

    .card {
      background: var(--card);
      border: 1px solid var(--line);
      border-radius: 12px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      position: relative;
      transition: .2s ease;
    }
    .card:hover {
      transform: translateY(-3px);
      border-color: var(--blue);
      box-shadow: 0 12px 28px rgba(0,0,0,.45);
    }
    .thumb {
      aspect-ratio: 4 / 3;
      background: linear-gradient(135deg, #1d2428, #0f1213);
      display: grid;
      place-items: center;
      position: relative;
      overflow: hidden;
      font-size: 36px;
    }
    .thumb img {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform .35s ease;
    }
    .card:hover .thumb img { transform: scale(1.05); }
    .body {
      padding: 10px;
      display: flex;
      flex-direction: column;
      flex: 1;
    }
    .body h2 {
      margin: 0 0 5px;
      font-size: 16px;
      font-weight: 800;
      line-height: 1.18;
      letter-spacing: -.1px;
      color: #fff;
    }
    .body p {
      margin: 0 0 8px;
      color: #b9c3c9;
      font-size: 12.5px;
      line-height: 1.4;
      display: -webkit-box;
      -webkit-line-clamp: 3;
      -webkit-box-orient: vertical;
      overflow: hidden;
      flex: 1;
    }
    @media (min-width: 760px) {
      .body h2 { font-size: 18px; }
      .body p { font-size: 13.5px; }
    }
    .foot {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 6px;
      flex-wrap: wrap;
    }
    .price { font-weight: 800; font-size: 12px; color: var(--blue); }
    .btn {
      border: 0;
      background: var(--blue);
      color: #06141c;
      font-weight: 800;
      font-size: 11px;
      padding: 6px 9px;
      border-radius: 6px;
      cursor: pointer;
      transition: .2s;
    }
    .btn:hover { background: #fff; }
    .empty {
      display: none;
      text-align: center;
      color: var(--muted);
      padding: 32px 12px;
      font-size: 13px;
    }

    /* Carrito de compras */
    .add-btn { border: 0; background: var(--blue); color: #06141c; font-weight: 850; font-size: 11px; padding: 7px 10px; border-radius: 7px; cursor: pointer; }
    .add-btn:hover { background: #fff; }
    .cart-fab { position: fixed; z-index: 20; right: 18px; bottom: 18px; border: 1px solid rgba(255,255,255,.16); border-radius: 999px; padding: 13px 18px; color: #06141c; background: var(--blue); box-shadow: 0 8px 28px #0009; font-weight: 900; cursor: pointer; }
    .cart-count { display: inline-grid; place-items: center; min-width: 22px; height: 22px; margin-left: 7px; padding: 0 5px; border-radius: 99px; background: #07131a; color: white; font-size: 11px; }
    .cart-backdrop { display: none; position: fixed; inset: 0; z-index: 29; background: #000b; }
    .cart-backdrop.open { display: block; }
    .cart-panel { position: fixed; z-index: 30; top: 0; right: 0; width: min(440px, 100%); height: 100dvh; padding: 20px; background: #101719; border-left: 1px solid #34434a; box-shadow: -12px 0 40px #0008; transform: translateX(105%); transition: transform .25s ease; display: flex; flex-direction: column; }
    .cart-panel.open { transform: translateX(0); }
    .cart-head { display:flex; justify-content:space-between; align-items:center; gap:12px; padding-bottom:15px; border-bottom:1px solid var(--line); }
    .cart-head h2 { margin:0; font-size:21px; }
    .close-cart { border:1px solid #3a484e; color:white; background:#1b2529; border-radius:8px; padding:7px 11px; cursor:pointer; }
    .cart-items { overflow:auto; flex:1; padding:10px 0; }
    .cart-item { display:grid; grid-template-columns:1fr auto; gap:8px; padding:13px 0; border-bottom:1px solid var(--line); }
    .cart-item strong { display:block; font-size:14px; }
    .cart-item small { color:var(--muted); }
    .cart-item-actions { display:flex; align-items:center; gap:7px; margin-top:9px; }
    .qty-btn,.remove-btn { border:1px solid #3b4a50; background:#1b2529; color:white; border-radius:6px; min-width:29px; height:29px; cursor:pointer; }
    .remove-btn { padding:0 8px; color:#ffb4b4; }
    .cart-line-price { font-weight:800; color:var(--blue); white-space:nowrap; font-size:13px; }
    .cart-summary { border-top:1px solid var(--line); padding-top:14px; }
    .cart-total { display:flex; justify-content:space-between; font-size:17px; font-weight:900; margin-bottom:6px; }
    .cart-note { color:var(--muted); font-size:11px; line-height:1.45; margin:7px 0 13px; }
    .checkout-btn { display:block; width:100%; border:0; border-radius:9px; padding:13px; background:#25d366; color:#062b17; font-size:14px; font-weight:900; cursor:pointer; }
    .checkout-btn:disabled { opacity:.4; cursor:not-allowed; }
    .cart-empty { color:var(--muted); text-align:center; padding:40px 12px; }
    @media (max-width:480px) { .cart-fab { right:12px; bottom:12px; } .cart-panel { padding:16px; } }
  </style>
</head>
<body>
  <div class="topbar">GRAU BIKE · ACCESORIOS · REPUESTOS · SERVICE</div>

  <header class="hero">
    <div class="wrap">
      <div class="brand-row">
        <img src="GRAU.jpg" alt="Grau Bike" onerror="this.style.display='none'">
        <div>
          <div class="eyebrow">Catálogo Grau Bike</div>
          <h1>Todo para tu bici</h1>
        </div>
      </div>
      <p>Todo el catálogo directo. Consultanos por disponibilidad y precio.</p>
    </div>
  </header>

  <main>
    <div class="wrap">
      <div class="tools">
        <input id="buscador" class="search" type="search" placeholder="Buscar producto...">
      </div>

      <section id="adminPanel" class="admin-panel" aria-label="Panel de administración del catálogo">
        <div class="admin-head">
          <h2 id="adminFormTitle">Agregar publicación al catálogo</h2>
          <div class="admin-head-actions">
            <button id="exportHtmlBtn" class="export-btn" type="button">Descargar catalogo.html actualizado</button>
            <button id="salirAdminBtn" class="cancel-btn" type="button">Ocultar panel</button>
          </div>
        </div>

        <div class="admin-picker">
          <label for="editSelector">Editar artículo existente:</label>
          <select id="editSelector">
            <option value="">-- Nuevo artículo --</option>
          </select>
        </div>

        <form id="adminForm" class="admin-form">
          <div class="field">
            <label for="prodNombre">Nombre del producto *</label>
            <input id="prodNombre" type="text" placeholder="Ej: Cubierta 29x2.25" required>
          </div>
          <div class="field">
            <label for="prodPrecio">Precio (opcional)</label>
            <input id="prodPrecio" type="text" placeholder="Ej: $ 42.000">
          </div>
          <div class="field full">
            <label for="prodDescripcion">Descripción *</label>
            <textarea id="prodDescripcion" rows="2" placeholder="Detalles, medida, color o estado..." required></textarea>
          </div>
          <div class="field full">
            <label id="prodFotoLabel" for="prodFoto">Foto del producto *</label>
            <input id="prodFoto" type="file" accept="image/*" required>
            <div class="preview-wrap">
              <div id="fotoPreview" class="preview-box">Sin foto</div>
              <span id="fotoAyuda" style="font-size:11px;color:var(--muted);">La imagen se ajusta automáticamente para mantener el catálogo liviano.</span>
            </div>
          </div>
          <div class="field full">
            <div class="form-actions">
              <button id="publishSubmitBtn" type="submit" class="publish-btn">Publicar producto</button>
              <button id="cancelEditBtn" type="button" class="cancel-btn" style="display:none;">Cancelar edición</button>
              <button id="deleteEditBtn" type="button" class="del-btn" style="display:none;">Eliminar artículo (sin stock)</button>
            </div>
          </div>
        </form>
      </section>

      <div id="contador" class="count"></div>
      <div id="grilla" class="grid"></div>
      <div id="vacio" class="empty">No se encontraron productos con esa búsqueda.</div>
    </div>
  </main>

  <div id="loginBackdrop" class="login-backdrop" role="dialog" aria-modal="true" aria-label="Acceso de administrador">
    <div class="login-box">
      <h3>Acceso Admin</h3>
      <p>Ingresá la clave para agregar, editar o quitar publicaciones.</p>
      <input id="loginClave" type="password" placeholder="Clave de administrador" autocomplete="off">
      <div id="mensajeLogin" style="margin:10px 0; font-size:12px; color:#ff6b6b; display:none;"></div>
      <div class="login-actions">
        <button id="loginCancelar" class="cancel-btn" type="button">Cancelar</button>
        <button id="loginEntrar" class="btn" type="button">Entrar</button>
      </div>
    </div>
  </div>

  <button class="cart-fab" id="cartFab" onclick="abrirCarrito()" aria-label="Abrir carrito">🛒 Mi carrito <span class="cart-count" id="cartCount">0</span></button>
  <div class="cart-backdrop" id="cartBackdrop" onclick="cerrarCarrito()"></div>
  <aside class="cart-panel" id="cartPanel" aria-label="Carrito de compras">
    <div class="cart-head"><h2>Tu carrito</h2><button class="close-cart" onclick="cerrarCarrito()">Cerrar ✕</button></div>
    <div class="cart-items" id="cartItems"></div>
    <div class="cart-summary"><div class="cart-total"><span>Subtotal</span><span id="cartTotal">$ 0</span></div><p class="cart-note" id="cartNote"></p><button class="checkout-btn" id="checkoutBtn" onclick="finalizarCompra()" disabled>Finalizar pedido por WhatsApp</button></div>
  </aside>

  <script>    // WhatsApp de Grau Bike (formato internacional, sin + ni espacios)
    const WHATSAPP_NUMERO = "5492615433545";

    // =========================================================
    // PANEL ADMINISTRADOR - Control de acceso en el servidor (backend)
    // =========================================================
    // TODO el control de acceso ocurre en admin_login.php.
    // Este archivo (catalogo.php) NO contiene hash, contraseña ni lógica de bloqueo.
    let esAdmin = false;

    // Verifica si el admin ya está logueado en el servidor
    async function verificarSesionAdmin() {
      try {
        const resp = await fetch('admin_login.php');
        const data = await resp.json();
        if (data.logueado) {
          esAdmin = true;
          document.body.classList.add('admin-activo');
          actualizarSelectorEdicion();
        }
      } catch (e) {
        // Servidor no disponible, se ignora silenciosamente
      }
    }

    // Intenta loguearse enviando la clave al servidor
    async function intentarLoginAdmin(clave) {
      const btn = document.getElementById('loginEntrar');
      const textoOriginal = btn.textContent;
      btn.textContent = 'Verificando...';
      btn.disabled = true;

      try {
        const formData = new FormData();
        formData.append('clave', clave);

        const resp = await fetch('admin_login.php', {
          method: 'POST',
          body: formData
        });
        const data = await resp.json();

        const msgEl = document.getElementById('mensajeLogin');
        msgEl.style.display = 'block';

        if (data.exito) {
          esAdmin = true;
          msgEl.style.color = '#25d366';
          msgEl.textContent = 'Acceso concedido. Redirigiendo...';
          document.body.classList.add('admin-activo');
          actualizarSelectorEdicion();
          document.getElementById('loginBackdrop').classList.remove('open');
          document.getElementById('loginClave').value = '';
          setTimeout(() => {
            msgEl.style.display = 'none';
          }, 1500);
        } else {
          msgEl.style.color = '#ff6b6b';
          msgEl.textContent = data.mensaje;
          if (data.bloqueado || data.bloqueo) {
            document.getElementById('loginClave').disabled = true;
            btn.disabled = true;
          }
        }
      } catch (e) {
        const msgEl = document.getElementById('mensajeLogin');
        msgEl.style.display = 'block';
        msgEl.style.color = '#ff6b6b';
        msgEl.textContent = 'Error de conexión con el servidor.';
      } finally {
        btn.textContent = textoOriginal;
        btn.disabled = false;
      }
    }

    // Carga los productos desde el servidor (MySQL)
    let PRODUCTOS = [];

    async function cargarProductos() {
      try {
        const resp = await fetch('get_productos.php');
        PRODUCTOS = await resp.json();
        render();
        actualizarCarrito();
      } catch (e) {
        console.error("Error cargando productos:", e);
      }
    }

    let carrito = {};
    try { carrito = JSON.parse(localStorage.getItem("graubike_carrito") || "{}"); } catch { carrito = {}; }

    let editIndex = null;
    let fotoBase64Actual = "";

    function guardarProductos() {
      // NOTA: Con la DB, esta función cambiará para hacer un POST a un script PHP de guardado
      console.log("Guardar productos en DB próximamente...");
    }

    function actualizarSelectorEdicion() {
      const sel = document.getElementById("editSelector");
      if (!sel) return;
      sel.innerHTML = '<option value="">-- Nuevo artículo --</option>' + PRODUCTOS.map((p, i) => {
        const precioTxt = p.precio ? ` (${p.precio})` : " (Consultar)";
        return `<option value="${i}">${p.nombre}${precioTxt}</option>`;
      }).join("");
      sel.value = editIndex !== null ? String(editIndex) : "";
    }

    function resetFormularioAdmin() {
      editIndex = null;
      fotoBase64Actual = "";
      document.getElementById("adminForm").reset();
      document.getElementById("adminFormTitle").textContent = "Agregar publicación al catálogo";
      document.getElementById("publishSubmitBtn").textContent = "Publicar producto";
      document.getElementById("cancelEditBtn").style.display = "none";
      document.getElementById("deleteEditBtn").style.display = "none";
      document.getElementById("prodFotoLabel").textContent = "Foto del producto *";
      document.getElementById("prodFoto").required = true;
      document.getElementById("fotoPreview").textContent = "Sin foto";
      document.getElementById("fotoAyuda").textContent = "La imagen se ajusta automáticamente para mantener el catálogo liviano.";
      actualizarSelectorEdicion();
    }

    function iniciarEdicionProducto(idx) {
      const p = PRODUCTOS[idx];
      if (!p) return;
      editIndex = idx;
      fotoBase64Actual = p.imagen || "";
      actualizarSelectorEdicion();
      document.getElementById("adminFormTitle").textContent = `Editando: ${p.nombre}`;
      document.getElementById("publishSubmitBtn").textContent = "Guardar cambios";
      document.getElementById("cancelEditBtn").style.display = "inline-block";
      document.getElementById("deleteEditBtn").style.display = "inline-block";
      document.getElementById("prodNombre").value = p.nombre || "";
      document.getElementById("prodPrecio").value = p.precio || "";
      document.getElementById("prodDescripcion").value = p.descripcion || "";
      document.getElementById("prodFotoLabel").textContent = "Cambiar foto (opcional)";
      document.getElementById("prodFoto").required = false;
      document.getElementById("prodFoto").value = "";
      document.getElementById("fotoAyuda").textContent = "Si no elegís una foto nueva, se mantiene la imagen actual.";
      document.getElementById("fotoPreview").innerHTML = p.imagen
        ? `<img src="${p.imagen}" alt="${p.nombre}">`
        : "Sin foto";
      document.getElementById("adminPanel").scrollIntoView({ behavior: "smooth", block: "nearest" });
    }

    function eliminarProducto(idx) {
      const p = PRODUCTOS[idx];
      if (!p || !esAdmin) return;
      if (!confirm(`¿Eliminar "${p.nombre}" del catálogo?\n\nUsalo cuando ya no quede stock.`)) return;
      PRODUCTOS.splice(idx, 1);
      if (editIndex === idx) resetFormularioAdmin();
      else if (editIndex !== null && editIndex > idx) editIndex--;
      if (carrito[p.nombre] && !PRODUCTOS.some(x => x.nombre === p.nombre)) {
        delete carrito[p.nombre];
        guardarCarrito();
      }
      guardarProductos();
      render();
      actualizarCarrito();
    }

    function precioNumerico(precio) {
      if (!precio) return null;
      const n = Number(String(precio).replace(/[^0-9,]/g, "").replace(/,/g, "."));
      return Number.isFinite(n) && n > 0 ? n : null;
    }
    function formatoPrecio(n) {
      return "$ " + Math.round(n).toLocaleString("es-AR");
    }
    function guardarCarrito() {
      localStorage.setItem("graubike_carrito", JSON.stringify(carrito));
      actualizarCarrito();
    }
    function agregarAlCarrito(nombre) {
      carrito[nombre] = (carrito[nombre] || 0) + 1;
      guardarCarrito();
      const fab = document.getElementById("cartFab");
      fab.animate([{ transform: "scale(1)" }, { transform: "scale(1.08)" }, { transform: "scale(1)" }], { duration: 240 });
    }
    function cambiarCantidad(nombre, cambio) {
      carrito[nombre] = (carrito[nombre] || 0) + cambio;
      if (carrito[nombre] <= 0) delete carrito[nombre];
      guardarCarrito();
    }
    function quitarProducto(nombre) { delete carrito[nombre]; guardarCarrito(); }
    function abrirCarrito() {
      document.getElementById("cartBackdrop").classList.add("open");
      document.getElementById("cartPanel").classList.add("open");
      document.body.style.overflow = "hidden";
    }
    function cerrarCarrito() {
      document.getElementById("cartBackdrop").classList.remove("open");
      document.getElementById("cartPanel").classList.remove("open");
      document.body.style.overflow = "";
    }
    function actualizarCarrito() {
      const totalUnidades = Object.values(carrito).reduce((a, b) => a + b, 0);
      document.getElementById("cartCount").textContent = totalUnidades;
      const contenedor = document.getElementById("cartItems");
      const nombres = Object.keys(carrito);
      if (!nombres.length) {
        contenedor.innerHTML = '<div class="cart-empty">Tu carrito está vacío.<br>Agregá productos del catálogo para comenzar.</div>';
        document.getElementById("cartTotal").textContent = "$ 0";
        document.getElementById("checkoutBtn").disabled = true;
        document.getElementById("cartNote").textContent = "";
        return;
      }
      let subtotal = 0, hayPreciosPendientes = false;
      contenedor.innerHTML = nombres.map(nombre => {
        const producto = PRODUCTOS.find(p => p.nombre === nombre);
        if (!producto) return "";
        const cantidad = carrito[nombre];
        const precio = precioNumerico(producto.precio);
        if (precio === null) hayPreciosPendientes = true; else subtotal += precio * cantidad;
        return `<div class="cart-item"><div><strong>${producto.nombre}</strong><small>${producto.precio ? producto.precio : "Precio a consultar"}</small><div class="cart-item-actions"><button class="qty-btn" data-action="menos" data-name="${producto.nombre}" aria-label="Quitar uno">−</button><b>${cantidad}</b><button class="qty-btn" data-action="mas" data-name="${producto.nombre}" aria-label="Agregar uno">+</button><button class="remove-btn" data-action="eliminar" data-name="${producto.nombre}">Eliminar</button></div></div><div class="cart-line-price">${precio === null ? "A consultar" : formatoPrecio(precio * cantidad)}</div></div>`;
      }).join("");
      document.getElementById("cartTotal").textContent = formatoPrecio(subtotal);
      document.getElementById("checkoutBtn").disabled = false;
      document.getElementById("cartNote").textContent = hayPreciosPendientes
        ? "El subtotal incluye solo los productos con precio publicado. Los artículos 'A consultar' y el total definitivo se confirman por WhatsApp."
        : "El total corresponde a los precios publicados en el catálogo; disponibilidad a confirmar por WhatsApp.";
    }
    function finalizarCompra() {
      const nombres = Object.keys(carrito);
      if (!nombres.length) return;
      let subtotal = 0, hayPreciosPendientes = false;
      const lineas = nombres.map(nombre => {
        const producto = PRODUCTOS.find(p => p.nombre === nombre);
        if (!producto) return null;
        const precio = precioNumerico(producto.precio);
        if (precio === null) { hayPreciosPendientes = true; return `• ${nombre} x ${carrito[nombre]} — precio a consultar`; }
        subtotal += precio * carrito[nombre];
        return `• ${nombre} x ${carrito[nombre]} — ${formatoPrecio(precio * carrito[nombre])}`;
      }).filter(Boolean);
      const total = hayPreciosPendientes ? `Subtotal de productos con precio publicado: ${formatoPrecio(subtotal)}
Hay productos con precio a consultar; confirmar total.` : `Total: ${formatoPrecio(subtotal)}`;
      const mensaje = `¡Hola, Grau Bike! Quiero realizar este pedido:

${lineas.join(String.fromCharCode(10))}

${total}

¿Me confirman disponibilidad y cómo continuar?`;
      window.open(`https://wa.me/${WHATSAPP_NUMERO}?text=${encodeURIComponent(mensaje)}`, "_blank", "noopener");
    }

    function render() {
      const q = document.getElementById("buscador").value.trim().toLowerCase();
      const filtrados = PRODUCTOS
        .map((p, idx) => ({ p, idx }))
        .filter(({ p }) => !q || (p.nombre + " " + p.descripcion).toLowerCase().includes(q));
      document.getElementById("contador").textContent = filtrados.length + (filtrados.length === 1 ? " producto" : " productos");
      document.getElementById("grilla").innerHTML = filtrados.map(({ p, idx }) => {
        const imgHtml = p.imagen ? `<img src="${p.imagen}" alt="${p.nombre}" loading="lazy" onerror="this.remove()">` : "";
        return `<article class="card"><div class="admin-card-actions"><button class="edit-prod-btn" data-index="${idx}" title="Editar producto">Editar</button><button class="del-prod-btn" data-index="${idx}" title="Eliminar producto (sin stock)">Eliminar</button></div><div class="thumb"><span>${p.emoji || "🚲"}</span>${imgHtml}</div><div class="body"><h2>${p.nombre}</h2><p>${p.descripcion}</p><div class="foot"><span class="price">${p.precio || "Consultar"}</span><button class="add-btn" data-nombre="${p.nombre}">Agregar +</button></div></div></article>`;
      }).join("");
      document.getElementById("vacio").style.display = filtrados.length ? "none" : "block";
      actualizarSelectorEdicion();
    }

    // Eventos Admin (oculto en PC: Ctrl+Shift+A o Alt+A)
    const loginBackdrop = document.getElementById("loginBackdrop");
    const loginClave = document.getElementById("loginClave");
    function abrirAccesoAdmin() {
      if (esAdmin) {
        esAdmin = false;
        resetFormularioAdmin();
        document.body.classList.remove("admin-activo");
      } else {
        loginClave.value = "";
        document.getElementById("mensajeLogin").style.display = "none";
        loginBackdrop.classList.add("open");
        loginClave.focus();
      }
    }

    document.addEventListener("keydown", (e) => {
      const tecla = (e.key || "").toLowerCase();
      if ((e.ctrlKey && e.shiftKey && tecla === "a") || (e.altKey && tecla === "a")) {
        e.preventDefault();
        abrirAccesoAdmin();
      }
    });

    document.getElementById("editSelector").addEventListener("change", (e) => {
      const val = e.target.value;
      if (val === "") {
        resetFormularioAdmin();
      } else {
        iniciarEdicionProducto(Number(val));
      }
    });

    document.getElementById("salirAdminBtn").addEventListener("click", () => {
      esAdmin = false;
      resetFormularioAdmin();
      document.body.classList.remove("admin-activo");
    });

    document.getElementById("cancelEditBtn").addEventListener("click", resetFormularioAdmin);
    document.getElementById("deleteEditBtn").addEventListener("click", () => {
      if (editIndex !== null) eliminarProducto(editIndex);
    });

    document.getElementById("loginCancelar").addEventListener("click", () => {
      loginBackdrop.classList.remove("open");
    });

    document.getElementById("loginEntrar").addEventListener("click", () => {
      const clave = loginClave.value.trim();
      if (clave === "") {
        const msgEl = document.getElementById("mensajeLogin");
        msgEl.style.display = "block";
        msgEl.style.color = "#ff6b6b";
        msgEl.textContent = "Ingresá la clave.";
        return;
      }
      intentarLoginAdmin(clave);
    });

    loginClave.addEventListener("keydown", (e) => {
      if (e.key === "Enter") {
        e.preventDefault();
        const clave = loginClave.value.trim();
        if (clave !== "") intentarLoginAdmin(clave);
      }
    });

    // Verificar sesión de admin al cargar la página
    verificarSesionAdmin();

    document.getElementById("prodFoto").addEventListener("change", (e) => {
      const file = e.target.files && e.target.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = (ev) => {
        const img = new Image();
        img.onload = () => {
          const canvas = document.createElement("canvas");
          const maxLado = 700;
          let w = img.width, h = img.height;
          if (w > h && w > maxLado) { h = Math.round((h * maxLado) / w); w = maxLado; }
          else if (h > maxLado) { w = Math.round((w * maxLado) / h); h = maxLado; }
          canvas.width = w;
          canvas.height = h;
          canvas.getContext("2d").drawImage(img, 0, 0, w, h);
          fotoBase64Actual = canvas.toDataURL("image/jpeg", 0.82);
          document.getElementById("fotoPreview").innerHTML = `<img src="${fotoBase64Actual}" alt="Vista previa">`;
        };
        img.src = ev.target.result;
      };
      reader.readAsDataURL(file);
    });

    document.getElementById("adminForm").addEventListener("submit", (e) => {
      e.preventDefault();
      const nombre = document.getElementById("prodNombre").value.trim();
      const precio = document.getElementById("prodPrecio").value.trim();
      const descripcion = document.getElementById("prodDescripcion").value.trim();
      if (!nombre || !descripcion) {
        alert("Completá el nombre y la descripción.");
        return;
      }
      if (editIndex !== null && PRODUCTOS[editIndex]) {
        const anterior = PRODUCTOS[editIndex];
        if (anterior.nombre !== nombre && carrito[anterior.nombre]) {
          carrito[nombre] = (carrito[nombre] || 0) + carrito[anterior.nombre];
          delete carrito[anterior.nombre];
          guardarCarrito();
        }
        PRODUCTOS[editIndex] = {
          ...anterior,
          nombre,
          precio,
          descripcion,
          imagen: fotoBase64Actual || anterior.imagen || ""
        };
      } else {
        if (!fotoBase64Actual) {
          alert("Seleccioná una foto para publicar.");
          return;
        }
        PRODUCTOS.unshift({
          nombre,
          descripcion,
          precio,
          imagen: fotoBase64Actual,
          emoji: "🚲"
        });
      }
      guardarProductos();
      resetFormularioAdmin();
      render();
      actualizarCarrito();
    });

    document.getElementById("exportHtmlBtn").addEventListener("click", () => {
      let htmlActual = "<!DOCTYPE html>\n" + document.documentElement.outerHTML;
      htmlActual = htmlActual.replace(' class="admin-activo"', '').replace('class="admin-activo"', '');
      const bloqueBase = `const PRODUCTOS_BASE = ${JSON.stringify(PRODUCTOS, null, 6)};`;
      htmlActual = htmlActual.replace(/const PRODUCTOS_BASE = \[[\s\S]*?\];/, bloqueBase);
      const blob = new Blob([htmlActual], { type: "text/html;charset=utf-8" });
      const url = URL.createObjectURL(blob);
      const a = document.createElement("a");
      a.href = url;
      a.download = "catalogo.html";
      a.click();
      URL.revokeObjectURL(url);
    });

    document.getElementById("buscador").addEventListener("input", render);
    document.getElementById("grilla").addEventListener("click", e => {
      const editBtn = e.target.closest(".edit-prod-btn");
      if (editBtn && esAdmin) {
        const idx = Number(editBtn.dataset.index);
        if (Number.isInteger(idx) && PRODUCTOS[idx]) iniciarEdicionProducto(idx);
        return;
      }
      const delBtn = e.target.closest(".del-prod-btn");
      if (delBtn && esAdmin) {
        const idx = Number(delBtn.dataset.index);
        if (Number.isInteger(idx)) eliminarProducto(idx);
        return;
      }
      const btn = e.target.closest(".add-btn");
      if (btn) agregarAlCarrito(btn.dataset.nombre);
    });
    document.getElementById("cartItems").addEventListener("click", e => {
      const btn = e.target.closest("button[data-action]");
      if (!btn) return;
      const nombre = btn.dataset.name;
      if (btn.dataset.action === "mas") cambiarCantidad(nombre, 1);
      if (btn.dataset.action === "menos") cambiarCantidad(nombre, -1);
      if (btn.dataset.action === "eliminar") quitarProducto(nombre);
    });
    // render(); // Ya no llamamos a render aquí porque lo hace cargarProductos
    actualizarCarrito();
    cargarProductos(); // Cargamos los datos desde la BD
  </script>
</body>
</html>
