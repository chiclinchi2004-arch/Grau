/* Acceso al panel. window.GRAU_CSRF lo define admin.php. */
(function () {
  "use strict";
  const CSRF = window.GRAU_CSRF;
  const form = document.getElementById("loginForm");
  const clave = document.getElementById("clave");
  const verClave = document.getElementById("verClave");
  const ingresar = document.getElementById("ingresar");
  const loginError = document.getElementById("loginError");

  verClave.addEventListener("click", () => {
    const mostrar = clave.type === "password";
    clave.type = mostrar ? "text" : "password";
    verClave.toggleAttribute("data-visible", mostrar);
    verClave.setAttribute("aria-label", mostrar ? "Ocultar clave" : "Mostrar clave");
    clave.focus();
  });

  form.addEventListener("submit", async e => {
    e.preventDefault();
    loginError.textContent = "";
    if (!clave.value) {
      loginError.textContent = "Ingresá la clave.";
      clave.focus();
      return;
    }
    ingresar.disabled = true;
    ingresar.setAttribute("aria-busy", "true");
    ingresar.textContent = "Verificando...";
    const datos = new FormData();
    datos.append("clave", clave.value);
    datos.append("csrf", CSRF);
    let mensaje = "No se pudo conectar con el servidor.";
    try {
      const resp = await fetch("api/login.php", { method: "POST", body: datos });
      mensaje = "El servidor respondió con un error (" + resp.status + ").";
      const data = await resp.json();
      if (resp.ok && data.ok === true) {
        location.reload();
        return;
      }
      if (data.error) mensaje = data.error;
    } catch (err) {}
    loginError.textContent = mensaje;
    ingresar.disabled = false;
    ingresar.removeAttribute("aria-busy");
    ingresar.textContent = "Ingresar";
    clave.select();
  });
})();
