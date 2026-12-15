<?php
/* ===== SESIÓN (descomentar cuando el login esté listo) =====
session_start();

// Solo el Cliente puede ver este dashboard
if (!isset($_SESSION['nombre'], $_SESSION['rol']) || $_SESSION['rol'] !== 'Cliente') {
    header('Location: login.html');
    exit;
}

$nombre = htmlspecialchars($_SESSION['nombre'], ENT_QUOTES, 'UTF-8');
$rol    = htmlspecialchars($_SESSION['rol'], ENT_QUOTES, 'UTF-8');
*/

// ===== MODO DE PRUEBA: usuario falso mientras no existe el login =====
// Borrar estas dos líneas al activar la sesión de arriba
$nombre = 'Ana Vargas';
$rol    = 'Cliente';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto Final Progra 3</title>
    <link rel="stylesheet" href="./css/main.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,400;0,700;1,400&family=Playfair+Display:ital,wght@0,700;0,900;1,700&display=swap"
        rel="stylesheet">
</head>

<body>
    <header>

        <div class="nombre-hotel">
            <h1>Hotel El lluvioso</h1>

        </div>

        <nav>
            <ul>

                <li><a href="index.html">Inicio</a></li>
                <li><a href="servicios.html">Servicios</a></li>
                <li><a href="habitaciones.html">Habitaciones</a></li>
                <li><a href="reservas.html">Reservas</a></li>
                <li><a href="ubicacion.html">Ubicacion</a></li>
                <li><a href="login.html">Login</a></li>

            </ul>
        </nav>

    </header>

    <main class="dashboard">

        <!-- Dashboard Cliente -->
        <div class="container">

            <!-- Bienvenida -->
            <div class="bienvenida mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h2>¡Bienvenido, <?= $nombre ?>!</h2>
                    <p class="mb-0">
                        Reserva <strong>LLU-2026-0457</strong>
                    </p>
                </div>
                <span><?= $rol ?></span>
            </div>

            <div class="row g-4">

                <!-- Fechas de entrada y salida -->
                <div class="col-md-6 col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="card-title">Fechas de su estadía</h3>
                            <p class="card-subtitle">5 noches · 2 huéspedes</p>

                            <div class="kpi-etiqueta">Entrada</div>
                            <div class="mb-3">22 de diciembre 2026</div>

                            <div class="kpi-etiqueta">Salida</div>
                            <div>27 de diciembre 2026</div>
                        </div>
                    </div>
                </div>

                <!-- Tipo de habitación -->
                <div class="col-md-6 col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="card-title">Tipo de habitación</h3>
                            <p class="card-subtitle">Habitación #204</p>

                            <div class="mb-2">Suite con vista a la montaña</div>
                            <p class="mb-0">1 cama king</p>
                        </div>
                    </div>
                </div>

                <!-- Horarios -->
                <div class="col-md-12 col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="card-title">Horarios</h3>
                            <p class="card-subtitle">Recepción abierta 24 horas</p>

                            <div class="row text-center mt-3">
                                <div class="col-6">
                                    <div class="kpi-etiqueta">Check-in</div>
                                    <div>15:00</div>
                                </div>
                                <div class="col-6">
                                    <div class="kpi-etiqueta">Check-out</div>
                                    <div>12:00</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Políticas de cancelación -->
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="card-title">Políticas de cancelación</h3>
                            <p class="card-subtitle">Por favor revíselas antes de modificar su reserva</p>
                            <ul>
                                <li>Cancelación gratuita hasta 7 días antes de la fecha de entrada.</li>
                                <li>Entre 6 y 2 días antes se cobra el 50% de la primera noche.</li>
                                <li>Con menos de 48 horas o si no se presenta, se cobra el 100% de la primera noche.</li>
                                <li>Los cambios de fecha están sujetos a disponibilidad.</li>
                            </ul>
                            <div>
                                Para cancelar o cambiar su reserva, comuníquese con recepción indicando el código
                                <strong>LLU-2026-0457</strong>.
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </main>

    <!-- Parte final de nuestro Menu-->
    <footer>

        <div class="container">

            <div class="d-flex flex-wrap justify-content-center align-items-center gap-4">
                <img src="./img/lluvioso con leyenda 2.png" alt="Logo del Hotel" width="90" class="rounded-3">

            </div>
            <h5 style="color: #dff3c9;">
                Hotel El Lluvioso | Costa Rica
            </h5>
            <p>Un refugio entre montañas, rodeado de naturaleza y tranquilidad</p>
            <p style="font-size: 13px; color: #c8d5b9;">
                Proyecto Final G3 - Progra III
            </p>
        </div>

    </footer>

    <!-- JavaScript de Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
