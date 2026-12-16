//PARTE DEL VIDEO PARA QUE SE MUEVA CON EL SCROLL (scrubbing) referencia: https://codepen.io/wisearts/pen/ExZGrbZ
const seccion = document.getElementById("mapavideoContenedor");
const video = document.getElementById("videoEspacioZoom");

//listener para que cargue la data y vea la duración
video.addEventListener("loadedmetadata", () => {
  console.log("Duración:", video.duration);
});
//listener para evento scroll del mouse, le resta el alto de la sección a el alto de la pantalla, luego se calcula el ".top" para ver donde está el borde de la pantalla y va en negativo para que al bajar el borde se salga. De ultimo se divide por el recorrido, saliendo un número de 0 a 1 donde 0 es el principio, 0.5 la mitad y 1 el final del video. math.max y min evita que se pase de esos límites, al final solo mueve el video saltando a los segundos calculadors
//Calcula qué porcentaje de la sección ha bajado y muestra ese mismo porcentaje del video.
window.addEventListener("scroll", () => {
  const recorrido = seccion.offsetHeight - window.innerHeight;
  const progreso = Math.min(1, Math.max(0, -seccion.getBoundingClientRect().top / recorrido));

  console.log("progreso:", progreso.toFixed(2));

  if (video.duration) {
    video.currentTime = progreso * video.duration;
  }
});
//INFORMACIÓN DE LAS TARJETAS
const tarjetas = [
  {
    id: "antes-de-venir",
    contenido: `
      <h2 class="card-title h4">Prepárese antes de venir</h2>
      <h3 class="h6 mt-3 mb-1">Emergencias</h3>
      <p class="card-text">Llame al <a href="tel:911">911</a>. En recepción le indicamos cuál es el centro médico más cercano.</p>
      <h3 class="h6 mt-3 mb-1">Parqueo</h3>
      <p class="card-text">Contamos con parqueo gratuito para huéspedes, con vigilancia las 24 horas.</p>
      <h3 class="h6 mt-3 mb-1">Señal e internet</h3>
      <p class="card-text mb-0">La señal celular puede <strong>fallar</strong> en el camino. Descargue las indicaciones antes de salir. Hay wifi en la recepción.</p>
      <h3 class="h6 mt-3 mb-1">Qué llevar</h3>
      <p class="card-text">Repelente de insectos, ropa impermeable o de secado rápido, calzado cerrado antideslizante y linterna. El clima del bosque lluvioso cambia con frecuencia.</p>
      <h3 class="h6 mt-3 mb-1">Llegada y traslado</h3>
      <p class="card-text">Los últimos kilómetros son por camino de lastre. Recomendamos llegar antes de las 5:00 p.m. para evitar conducir de noche en la zona.</p>
      <h3 class="h6 mt-3 mb-1">Senderos y naturaleza</h3>
      <p class="card-text mb-0">Recorra los senderos temprano en la mañana. No alimente a los animales y manténgase siempre dentro del sendero marcado.</p>`
  },
  {
    id: "sectionDireccion",
    contenido: `
      <h2 class="card-title h4">Ubicación</h2>
      <p class="card-text">Estamos ubicados justo en el corazón del bosque lluvioso costarricense, en Sarapiquí de Heredia.</p>
      <address class="card-text">
        <strong>Hotel El Lluvioso</strong><br>
        Del cruce de Pueblo Lluvia, 3 km al oeste, camino al Río Lluvioso<br>
        Horquetas, Sarapiquí, Heredia<br>
        Costa Rica, 41003
      </address>
      <div class="ratio ratio-21x9">
        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d864.8485419108982!2d-84.15371763383712!3d10.207682304097919!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e1!3m2!1ses!2scr!4v1797021567354!5m2!1ses!2scr"
          title="Mapa de ubicación del Hotel El Lluvioso" allowfullscreen loading="lazy"
          referrerpolicy="strict-origin-when-cross-origin"></iframe>
      </div>`
  },
  {
    id: "horarios-contacto",
    contenido: `
      <h2 class="card-title h4">Horarios</h2>
      <ul class="list-unstyled">
        <li>Recepción: <time datetime="06:00">6:00 a.m.</time> a <time datetime="21:00">9:00 p.m.</time></li>
        <li>Check-in: desde las <time datetime="15:00">3:00 p.m.</time></li>
        <li>Check-out: hasta las <time datetime="11:00">11:00 a.m.</time></li>
      </ul>
      <h2 class="card-title h4 mt-4">Contacto</h2>
      <p class="card-text" id="telefonos">
        <strong>Teléfonos</strong><br>
        <a href="tel:+50608121998">+506 0812-1998</a> ó <a href="tel:+50615122026">+506 1512-2026</a>
      </p>
      <p class="card-text mb-0" id="correos">
        <strong>Reservaciones de habitaciones, salas de eventos o entradas al sendero y spa</strong><br>
        <a href="mailto:reservaciones@ellluvioso.cr">reservaciones@ellluvioso.cr</a><br><br>
        <strong>¿Quiere asociarse?</strong><br>
        <a href="mailto:ventas@ellluvioso.cr">ventas@ellluvioso.cr</a>
      </p>`
  },
  {
    id: "formularioSection",
    contenido: `
<h2 class="card-title h4">Contáctenos</h2>
  <form id="formContacto" novalidate>
    <div class="mb-3">
      <label for="inputNombre" class="form-label">Nombre</label>
      <input type="text" class="form-control" id="inputNombre" name="nombre" placeholder="María Antonieta Tudor" required>
      <div class="invalid-feedback">Escriba su nombre.</div>
    </div>
    <div class="mb-3">
      <label for="inputCorreo" class="form-label">Correo</label>
      <input type="email" class="form-control" id="inputCorreo" name="correo" placeholder="mantonieta@tudors.eu" required>
      <div class="invalid-feedback">Escriba un correo válido.</div>
    </div>
    <div class="mb-3">
      <label for="selectAsunto" class="form-label">Asunto</label>
      <select class="form-select" id="selectAsunto" name="asunto" required>
        <option selected disabled value="">Seleccione el asunto</option>
        <option value="1">Habitaciones</option>
        <option value="2">Salas de eventos</option>
        <option value="3">Otro</option>
      </select>
      <div class="invalid-feedback">Seleccione un asunto.</div>
    </div>
    <div class="mb-3">
      <label for="inputMensaje" class="form-label">Escriba su mensaje aquí</label>
      <textarea class="form-control" id="inputMensaje" name="mensaje" rows="3" placeholder="Hola, quiero hacer una consulta..." required></textarea>
      <div class="invalid-feedback">Escriba su mensaje.</div>
    </div>
    <button type="submit" class="btn btn-primary">Enviar</button>
    <div id="avisoEnvio" class="alert alert-success mt-3 d-none" role="alert">
      Información recibida. ¡Pronto le escribiremos!
    </div>
  </form>`
  }
];

// GENERAR LAS TARJETAS
const contenedor = document.getElementById("efectoTarjetas");
//map agarra cada elementos y le da la forma de tarjeta
contenedor.innerHTML = tarjetas.map(t => `
  <section class="infoSection col-12 col-lg-5" id="${t.id}">
    <div class="card">
      <div class="card-body">${t.contenido}</div>
    </div>
  </section>`).join("");

// EFECTO DE APILADO
gsap.registerPlugin(ScrollTrigger); //activa herramienta que conecta animaciones de scroll
//gsap.matchMedia().add(...) significa que se ejecuta solo si se cumple las medidas de la pantalla
gsap.matchMedia().add("(min-width: 992px) and (min-height: 700px)", () => {
  const cartas = gsap.utils.toArray("#efectoTarjetas .infoSection"); //gsap.utils.toArray(...) junta las tarjetas en una lista.

  // gsap.set(cartas.slice(1), ...) manda todas menos la primera abajo, fuera de la pantalla.
  gsap.set(cartas.slice(1), { y: () => window.innerHeight });

  const tl = gsap.timeline({ //trigger y start: "top top": empieza cuando la parte de arriba de la caja toca la parte de arriba de la pantalla.
    scrollTrigger: {
      trigger: contenedor,
      start: "top top",
      end: "+=" + (cartas.length - 1) * 800,//end: dura 800 píxeles por cada cambio. Con 4 tarjetas hay 3 cambios, o sea 2400
      scrub: 1,//scrub: 1: sigue el scroll con un retrasito dde 1s
      pin: true,//in: true: la caja se queda clavada
      invalidateOnRefresh: true //invalidateOnRefresh: si cambia el tamaño de la ventana, vuelve a calcular
    }
  });

  //(cartas[i]) se encoge y desaparece, y la nueva (carta) sube a su lugar (y: 0).
  cartas.slice(1).forEach((carta, i) => {
    tl.to(cartas[i], { scale: 0.92, autoAlpha: 0, duration: 1 }, i)
      .to(carta, { y: 0, duration: 1 }, i);
  });
});


//FUNCIONALIDAD DEL FORMULARIO BTN
const formulario = document.getElementById("formContacto");
const aviso = document.getElementById("avisoEnvio");

formulario.addEventListener("submit", (e) => {
  e.preventDefault(); // evita que se recargue la página

  // Para que no acepte campos con solo espacios
  formulario.querySelectorAll("input, textarea").forEach(campo => {
    campo.value = campo.value.trim();
  });

  if (!formulario.checkValidity()) {
    formulario.classList.add("was-validated");
    aviso.classList.add("d-none");
    return;
  }

  aviso.classList.remove("d-none");
  formulario.reset();
  formulario.classList.remove("was-validated");
});


// Escuchamos el scroll y ejecutamos al cargar la página
window.addEventListener("scroll", revelarTarjetas);
window.addEventListener("load", revelarTarjetas);