const porId = (id) => document.getElementById(id);

const menu = porId("menu");
const menuBtn = porId("menuBtn");

const abrirMenu = (abierto) => {
  menu.classList.toggle("abierto", abierto);
  menuBtn.setAttribute("aria-expanded", String(abierto));
};

menuBtn.addEventListener("click", () => abrirMenu(!menu.classList.contains("abierto")));
menu.addEventListener("click", (e) => {
  if (e.target.closest("a")) abrirMenu(false);
});
document.addEventListener("keydown", (e) => {
  if (e.key === "Escape" && menu.classList.contains("abierto")) {
    abrirMenu(false);
    menuBtn.focus();
  }
});

// Si una foto del catálogo no carga, queda el fondo con el nombre y no un ícono roto.
document.querySelectorAll(".pieza img").forEach((img) => {
  const quitar = () => img.remove();
  if (img.complete && img.src && img.naturalWidth === 0 && img.loading !== "lazy") quitar();
  else img.addEventListener("error", quitar);
});

// El menú marca la sección que se está leyendo.
const seccionActual = new IntersectionObserver((entradas) => {
  entradas.forEach(({ target, isIntersecting }) => {
    const enlace = menu.querySelector(`a[href="#${target.id}"]`);
    if (isIntersecting) enlace.setAttribute("aria-current", "true");
    else enlace.removeAttribute("aria-current");
  });
}, { rootMargin: "-40% 0px -59% 0px" });
menu.querySelectorAll('a[href^="#"]').forEach((a) => {
  const seccion = porId(a.hash.slice(1));
  if (seccion) seccionActual.observe(seccion);
});

// Las estrellas de las reseñas se encienden de a una, una sola vez.
if (!matchMedia("(prefers-reduced-motion: reduce)").matches) {
  const encender = new IntersectionObserver((entradas) => {
    entradas.filter((e) => e.isIntersecting).forEach(({ target }) => {
      encender.unobserve(target);
      target.querySelectorAll("svg").forEach((estrella, i) => estrella.animate(
        [{ opacity: .15, transform: "scale(.4) rotate(-40deg)" }, { opacity: 1, transform: "none" }],
        { duration: 450, delay: 250 + i * 110, easing: "cubic-bezier(.16, 1, .3, 1)", fill: "backwards" }
      ));
    });
  });
  document.querySelectorAll(".estrellas").forEach((e) => encender.observe(e));
}
