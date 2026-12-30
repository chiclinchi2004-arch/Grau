/* Tema claro/oscuro. Se carga en el <head> sin defer para que la página no parpadee. */
(function () {
  "use strict";
  var CLAVE = "graubike_tema";
  var raiz = document.documentElement;
  var sistema = window.matchMedia("(prefers-color-scheme: dark)");

  function guardado() {
    try {
      var t = localStorage.getItem(CLAVE);
      return t === "dark" || t === "light" ? t : null;
    } catch (e) { return null; }
  }

  function aplicar(tema) {
    raiz.setAttribute("data-theme", tema);
    var meta = document.querySelector('meta[name="theme-color"]');
    if (meta) meta.content = tema === "dark" ? "#121315" : "#f6f7f7";
    document.querySelectorAll("[data-tema-btn]").forEach(function (b) {
      b.setAttribute("aria-label", tema === "dark" ? "Usar modo claro" : "Usar modo oscuro");
      b.title = b.getAttribute("aria-label");
    });
  }

  function segunPreferencia() { return guardado() || (sistema.matches ? "dark" : "light"); }

  aplicar(segunPreferencia());
  sistema.addEventListener("change", function () { aplicar(segunPreferencia()); });
  window.addEventListener("storage", function (e) { if (e.key === CLAVE) aplicar(segunPreferencia()); });

  document.addEventListener("DOMContentLoaded", function () {
    aplicar(segunPreferencia());
    // El modo nuevo se abre en círculo desde el botón; sin soporte o con movimiento reducido, cambia de golpe.
    function cambiar(nuevo, boton) {
      if (!document.startViewTransition || matchMedia("(prefers-reduced-motion: reduce)").matches) { aplicar(nuevo); return; }
      var c = boton.getBoundingClientRect();
      var x = c.left + c.width / 2, y = c.top + c.height / 2;
      var radio = Math.hypot(Math.max(x, innerWidth - x), Math.max(y, innerHeight - y));
      document.startViewTransition(function () { aplicar(nuevo); }).ready.then(function () {
        raiz.animate(
          { clipPath: ["circle(0px at " + x + "px " + y + "px)", "circle(" + radio + "px at " + x + "px " + y + "px)"] },
          { duration: 550, easing: "cubic-bezier(.65, 0, .35, 1)", pseudoElement: "::view-transition-new(root)" }
        );
        boton.querySelectorAll("svg").forEach(function (s) {
          s.animate({ transform: ["rotate(-120deg) scale(.4)", "none"] }, { duration: 550, easing: "cubic-bezier(.16, 1, .3, 1)" });
        });
      }).catch(function () { /* otro clic interrumpió la animación: el modo ya cambió */ });
    }

    document.querySelectorAll("[data-tema-btn]").forEach(function (b) {
      b.addEventListener("click", function () {
        var nuevo = raiz.getAttribute("data-theme") === "dark" ? "light" : "dark";
        try { localStorage.setItem(CLAVE, nuevo); } catch (e) { /* sin almacenamiento: vale solo para esta visita */ }
        cambiar(nuevo, b);
      });
    });
  });
})();
