document.addEventListener("DOMContentLoaded", function () {
    const botonesFiltro = document.querySelectorAll(".btn-filtro");
    const habitaciones = document.querySelectorAll(".item-habitacion");
    const inputNoches = document.getElementById("cantidad-noches");

    // 1. Filtro por categoría
    botonesFiltro.forEach(function (boton) {
        boton.addEventListener("click", function () {
            botonesFiltro.forEach(btn => btn.classList.remove("active"));
            this.classList.add("active");

            const categoria = this.getAttribute("data-categoria");

            habitaciones.forEach(function (habitacion) {
                if (categoria === "todas" || habitacion.getAttribute("data-categoria") === categoria) {
                    habitacion.style.display = "block";
                } else {
                    habitacion.style.display = "none";
                }
            });
        });
    });

    // 2. Simulador de noches y enlace dinámico a reservas
    function actualizarPrecios() {
        const noches = Math.max(1, parseInt(inputNoches.value) || 1);

        habitaciones.forEach(function (habitacion) {
            const precioNoche = parseFloat(habitacion.getAttribute("data-precio"));
            const total = precioNoche * noches;
            const etiquetaTotal = habitacion.querySelector(".total-estadia");
            const botonReservar = habitacion.querySelector(".btn-reservar-link");
            const tipo = habitacion.getAttribute("data-categoria");

            if (etiquetaTotal) {
                etiquetaTotal.textContent = `Total por ${noches} ${noches === 1 ? "noche" : "noches"}: $${total}`;
            }
            if (botonReservar) {
                botonReservar.href = `reservas.html?habitacion=${tipo}&noches=${noches}`;
            }
        });
    }

    if (inputNoches) {
        inputNoches.addEventListener("input", actualizarPrecios);
        actualizarPrecios();
    }

    // 3. Apertura, cierre y flechas de los modales de galería
    function cerrarTodosLosModales() {
        document.querySelectorAll(".modal-galeria-custom").forEach(function (modal) {
            modal.classList.remove("show");
            modal.style.display = "none";
        });
        document.body.style.overflow = "";
    }

    document.querySelectorAll("[data-modal-target]").forEach(function (boton) {
        boton.addEventListener("click", function (e) {
            e.preventDefault();
            const selector = this.getAttribute("data-modal-target");
            const modal = document.querySelector(selector);
            if (modal) {
                cerrarTodosLosModales();
                modal.style.display = "block";
                modal.classList.add("show");
                modal.style.backgroundColor = "rgba(18, 23, 18, 0.78)";
                document.body.style.overflow = "hidden";
            }
        });
    });

    document.querySelectorAll(".modal-galeria-custom").forEach(function (modal) {
        const btnCerrar = modal.querySelector(".btn-close");
        if (btnCerrar) {
            btnCerrar.addEventListener("click", cerrarTodosLosModales);
        }
        modal.addEventListener("click", function (e) {
            if (e.target === modal) {
                cerrarTodosLosModales();
            }
        });

        const slides = modal.querySelectorAll(".carousel-item");
        const btnPrev = modal.querySelector(".carousel-control-prev");
        const btnNext = modal.querySelector(".carousel-control-next");
        let indiceActual = 0;

        function mostrarSlide(nuevoIndice) {
            if (slides.length === 0) return;
            slides[indiceActual].classList.remove("active");
            indiceActual = (nuevoIndice + slides.length) % slides.length;
            slides[indiceActual].classList.add("active");
        }

        if (btnPrev) {
            btnPrev.addEventListener("click", function () {
                mostrarSlide(indiceActual - 1);
            });
        }
        if (btnNext) {
            btnNext.addEventListener("click", function () {
                mostrarSlide(indiceActual + 1);
            });
        }
    });

    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") {
            cerrarTodosLosModales();
        }
    });
});
