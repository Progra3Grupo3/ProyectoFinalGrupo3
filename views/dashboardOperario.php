<?php
/* ===== SESIÓN (descomentar cuando el login esté listo) =====
session_start();

// Solo el Operario puede ver este dashboard
if (!isset($_SESSION['nombre'], $_SESSION['rol']) || $_SESSION['rol'] !== 'Operario') {
    header('Location: login.html');
    exit;
}

$nombre = htmlspecialchars($_SESSION['nombre'], ENT_QUOTES, 'UTF-8');
$rol    = htmlspecialchars($_SESSION['rol'], ENT_QUOTES, 'UTF-8');
*/

// ===== MODO DE PRUEBA: usuario falso mientras no existe el login =====
// Borrar estas dos líneas al activar la sesión de arriba
$nombre = 'Luis Jiménez';
$rol    = 'Operario';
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

        <!-- DASHBOARD OPERARIO -->
        <div class="container">

            <!-- Bienvenida -->
            <div class="bienvenida mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h2>¡Hola, <?= $nombre ?>!</h2>
                    <p class="mb-0">Estado actual de las <span id="totalHabitaciones"></span> habitaciones</p>
                </div>
                <span><?= $rol ?></span>
            </div>

            <!-- Contadores por estado -->
            <div class="row g-4 mb-4">

                <!-- Limpias -->
                <div class="col-6 col-md-4 col-xl-2">
                    <div class="card">
                        <div class="card-body">
                            <div class="kpi-etiqueta">Limpias</div>
                            <div>14</div>
                        </div>
                    </div>
                </div>

                <!-- Sucias -->
                <div class="col-6 col-md-4 col-xl-2">
                    <div class="card">
                        <div class="card-body">
                            <div class="kpi-etiqueta">Sucias</div>
                            <div>6</div>
                        </div>
                    </div>
                </div>

                <!-- En inspección -->
                <div class="col-6 col-md-4 col-xl-2">
                    <div class="card">
                        <div class="card-body">
                            <div class="kpi-etiqueta">En inspección</div>
                            <div>3</div>
                        </div>
                    </div>
                </div>

                <!-- Ocupadas -->
                <div class="col-6 col-md-4 col-xl-2">
                    <div class="card" >
                        <div class="card-body">
                            <div class="kpi-etiqueta">Ocupadas</div>
                            <div>18</div>
                        </div>
                    </div>
                </div>

                <!-- Vacías -->
                <div class="col-6 col-md-4 col-xl-2">
                    <div class="card">
                        <div class="card-body">
                            <div class="kpi-etiqueta">Vacías</div>
                            <div>7</div>
                        </div>
                    </div>
                </div>

                <!-- Bloqueadas por mantenimiento -->
                <div class="col-6 col-md-4 col-xl-2">
                    <div class="card">
                        <div class="card-body">
                            <div class="kpi-etiqueta">Mantenimiento</div>
                            <div>2</div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Gráficos -->
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="card-title">Distribución de habitaciones</h3>
                            <p class="card-subtitle">Estado de todas las habitaciones del hotel</p>
                            <canvas id="graficoEstados"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="card">
                        <div class="card-body">
                            <h3 class="card-title">Limpieza por piso</h3>
                            <p class="card-subtitle">Habitaciones limpias, sucias y en inspección en cada piso</p>
                            <canvas id="graficoPisos"></canvas>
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
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    <script>
        // ===== Datos falsos JSON =====
        const datos = {
            "estadoHabitaciones": [
                { "estado": "Limpias",       "cantidad": 14 },
                { "estado": "Sucias",        "cantidad": 6 },
                { "estado": "En inspección", "cantidad": 3 },
                { "estado": "Ocupadas",      "cantidad": 18 },
                { "estado": "Vacías",        "cantidad": 7 },
                { "estado": "Mantenimiento", "cantidad": 2 }
            ],
            "porPiso": {
                "pisos": ["Piso 1", "Piso 2", "Piso 3"],
                "limpias": [5, 4, 5],
                "sucias": [2, 3, 1],
                "inspeccion": [1, 1, 1]
            }
        };

        // Total de habitaciones para la bienvenida
        const total = datos.estadoHabitaciones.reduce((suma, h) => suma + h.cantidad, 0);
        document.getElementById('totalHabitaciones').textContent = total;

        // Distribución de estados (dona)
        new Chart(document.getElementById('graficoEstados'), {
            type: 'doughnut',
            data: {
                labels: datos.estadoHabitaciones.map(h => h.estado),
                datasets: [{
                    data: datos.estadoHabitaciones.map(h => h.cantidad)
                }]
            },
            options: {
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12
                        }
                    }
                }
            }
        });

        // Limpieza por piso (barras agrupadas)
        new Chart(document.getElementById('graficoPisos'), {
            type: 'bar',
            data: {
                labels: datos.porPiso.pisos,
                datasets: [{
                        label: 'Limpias',
                        data: datos.porPiso.limpias,
                        borderRadius: 6
                    },
                    {
                        label: 'Sucias',
                        data: datos.porPiso.sucias,
                        borderRadius: 6
                    },
                    {
                        label: 'En inspección',
                        data: datos.porPiso.inspeccion,
                        borderRadius: 6
                    }
                ]
            },
            options: {
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12
                        }
                    }
                }
            }
        });
    </script>

</body>

</html>