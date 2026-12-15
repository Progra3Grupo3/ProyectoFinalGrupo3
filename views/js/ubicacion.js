/*acordeón de bootstrap según docs*/

const accordion = document.getElementById('accordionExpandCollapse')
const toggleBtn = document.getElementById('btnAccordionToggleAll')

if (accordion && toggleBtn) {
  const items = accordion.querySelectorAll('.accordion-item')
  const groupName = 'accordionExpandCollapse'

  toggleBtn.addEventListener('click', () => {
    const expand = toggleBtn.getAttribute('aria-expanded') !== 'true'

    for (const item of items) {
      if (expand) {
        item.removeAttribute('name')
        item.open = true
      } else {
        item.open = false
        item.setAttribute('name', groupName)
      }
    }

    toggleBtn.setAttribute('aria-expanded', String(expand))
    toggleBtn.textContent = expand ? 'Collapse all' : 'Expand all'
  })
}

//PARTE DEL VIDEO PARA QUE SE MUEVA CON EL SCROLL (scrubbing) referencia: https://codepen.io/wisearts/pen/ExZGrbZ
const seccion = document.getElementById("mapavideoContenedor");
const video = document.getElementById("videoEspacioZoom");

video.addEventListener("loadedmetadata", () => {
  console.log("Duración:", video.duration);
});

window.addEventListener("scroll", () => {
  const recorrido = seccion.offsetHeight - window.innerHeight;
  const progreso = Math.min(1, Math.max(0, -seccion.getBoundingClientRect().top / recorrido));

  console.log("progreso:", progreso.toFixed(2));

  if (video.duration) {
    video.currentTime = progreso * video.duration;
  }
});

//ANIMACIÓN DE FADE IN DE LAS TARJETAS
const tarjetitas = document.querySelectorAll(".infoSection");

function revelarTarjetas() {
  const alturaVentana = window.innerHeight;

  tarjetitas.forEach((tarjeta) => {
    const posicion = tarjeta.getBoundingClientRect().top;

    // Si el borde superior de la tarjeta está dentro de la ventana (con un margen)
    if (posicion < alturaVentana - 100) {
      tarjeta.classList.add("aparecerse");
    }
  });
}

// Escuchamos el scroll y ejecutamos al cargar la página
window.addEventListener("scroll", revelarTarjetas);
window.addEventListener("load", revelarTarjetas);