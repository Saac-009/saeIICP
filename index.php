<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$rol    = $_SESSION['rol'];
$nombre = $_SESSION['nombre'] ?? $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Principal - Escuela IICP</title>
    <link rel="stylesheet" href="ASSETS/CSS/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        .card-modulo {
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .card-modulo:hover {
            transform: translateY(-4px);
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.12) !important;
        }
    </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: #1f4287 !important;">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">ESCUELA IICP</a>
            <div class="ms-auto d-flex align-items-center text-white small">
                <i class="bi bi-person-circle me-1"></i>
                <strong class="me-2"><?= htmlspecialchars($nombre) ?></strong>
                <span class="badge bg-light text-dark me-3"><?= htmlspecialchars($rol) ?></span>
                <a href="logout.php" class="text-white text-decoration-none fw-semibold">
                    <i class="bi bi-box-arrow-right me-1"></i>Salir
                </a>
            </div>
        </div>
    </nav>

    <main class="container py-5">
        <div class="mb-4">
            <h3 class="fw-bold text-dark mb-1">Bienvenido, <?= htmlspecialchars($nombre) ?></h3>
            <p class="text-muted mb-0">Selecciona un apartado para continuar</p>
        </div>

        <?php if ($rol === 'ALUMNO'): ?>
            <div class="row g-4">
                <div class="col-md-5 col-lg-4">
                    <a href="REPORTES/alumnos.php" class="text-decoration-none">
                        <div class="card card-modulo border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-3 text-white mb-3" style="width: 48px; height: 48px; background-color: #1f4287;">
                                    <i class="bi bi-file-earmark-check fs-4"></i>
                                </div>
                                <h5 class="fw-bold text-dark mb-1">Mis Calificaciones</h5>
                                <p class="text-muted small mb-0">Consulta tu boleta oficial, materias evaluadas y promedio general.</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($rol === 'PROFESOR'): ?>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <a href="PROCESO/captura_calificaciones.php" class="text-decoration-none">
                        <div class="card card-modulo border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-3 text-white mb-3" style="width: 48px; height: 48px; background-color: #1f4287;">
                                    <i class="bi bi-pencil-square fs-4"></i>
                                </div>
                                <h5 class="fw-bold text-dark mb-1">Captura de Calificaciones</h5>
                                <p class="text-muted small mb-0">Registro individual por unidad o carga masiva mediante Excel / CSV.</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 col-lg-4">
                    <a href="CRUDE/crudealumnos.php" class="text-decoration-none">
                        <div class="card card-modulo border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-3 text-white mb-3" style="width: 48px; height: 48px; background-color: #1f4287;">
                                    <i class="bi bi-people fs-4"></i>
                                </div>
                                <h5 class="fw-bold text-dark mb-1">Control de Alumnos</h5>
                                <p class="text-muted small mb-0">Consulta y gestión de los alumnos registrados en el plantel.</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-6 col-lg-4">
                    <a href="REPORTES/alumnos.php" class="text-decoration-none">
                        <div class="card card-modulo border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-3 text-white mb-3" style="width: 48px; height: 48px; background-color: #1f4287;">
                                    <i class="bi bi-bar-chart-line fs-4"></i>
                                </div>
                                <h5 class="fw-bold text-dark mb-1">Reporte de Calificaciones</h5>
                                <p class="text-muted small mb-0">Concentrado general de evaluaciones y estatus del alumnado.</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($rol === 'ADMIN'): ?>
            <h6 class="text-uppercase text-secondary fw-bold small mb-3">Procesos Escolares</h6>
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <a href="PROCESO/inscripcion_grupos.php" class="text-decoration-none">
                        <div class="card card-modulo border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-3 text-white mb-3" style="width: 48px; height: 48px; background-color: #1f4287;">
                                    <i class="bi bi-person-plus fs-4"></i>
                                </div>
                                <h5 class="fw-bold text-dark mb-1">Inscripción a Grupos</h5>
                                <p class="text-muted small mb-0">Asigna alumnos activos a su grupo correspondiente.</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-4">
                    <a href="PROCESO/asignacion_materias.php" class="text-decoration-none">
                        <div class="card card-modulo border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-3 text-white mb-3" style="width: 48px; height: 48px; background-color: #1f4287;">
                                    <i class="bi bi-journal-bookmark fs-4"></i>
                                </div>
                                <h5 class="fw-bold text-dark mb-1">Asignación de Materias</h5>
                                <p class="text-muted small mb-0">Vincula materias con alumnos y profesores titulares.</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-4">
                    <a href="PROCESO/captura_calificaciones.php" class="text-decoration-none">
                        <div class="card card-modulo border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-3 text-white mb-3" style="width: 48px; height: 48px; background-color: #1f4287;">
                                    <i class="bi bi-pencil-square fs-4"></i>
                                </div>
                                <h5 class="fw-bold text-dark mb-1">Captura de Calificaciones</h5>
                                <p class="text-muted small mb-0">Registro individual por unidad o importación masiva CSV/Excel.</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <h6 class="text-uppercase text-secondary fw-bold small mb-3">Catálogos (CRUD)</h6>
            <div class="row g-4 mb-5">
                <div class="col-sm-6 col-lg-3">
                    <a href="CRUDE/crudealumnos.php" class="text-decoration-none">
                        <div class="card card-modulo border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-3 text-white mb-3" style="width: 44px; height: 44px; background-color: #1f4287;">
                                    <i class="bi bi-mortarboard fs-5"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Alumnos</h6>
                                <p class="text-muted small mb-0">Altas, edición y bajas de estudiantes.</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <a href="CRUDE/crudeprofesores.php" class="text-decoration-none">
                        <div class="card card-modulo border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-3 text-white mb-3" style="width: 44px; height: 44px; background-color: #1f4287;">
                                    <i class="bi bi-person-badge fs-5"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Profesores</h6>
                                <p class="text-muted small mb-0">Altas, edición y bajas de docentes.</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <a href="CRUDE/crudegrupos.php" class="text-decoration-none">
                        <div class="card card-modulo border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-3 text-white mb-3" style="width: 44px; height: 44px; background-color: #1f4287;">
                                    <i class="bi bi-collection fs-5"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Grupos</h6>
                                <p class="text-muted small mb-0">Administración de grupos activos.</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <a href="CRUDE/crudematerias.php" class="text-decoration-none">
                        <div class="card card-modulo border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-3 text-white mb-3" style="width: 44px; height: 44px; background-color: #1f4287;">
                                    <i class="bi bi-book fs-5"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Materias</h6>
                                <p class="text-muted small mb-0">Catálogo de asignaturas impartidas.</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            <h6 class="text-uppercase text-secondary fw-bold small mb-3">Reportes</h6>
            <div class="row g-4">
                <div class="col-md-4">
                    <a href="REPORTES/alumnos.php" class="text-decoration-none">
                        <div class="card card-modulo border-0 shadow-sm rounded-4 h-100">
                            <div class="card-body p-4">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-3 text-white mb-3" style="width: 48px; height: 48px; background-color: #1f4287;">
                                    <i class="bi bi-table fs-4"></i>
                                </div>
                                <h5 class="fw-bold text-dark mb-1">Reporte General de Calificaciones</h5>
                                <p class="text-muted small mb-0">Concentrado completo de evaluaciones por alumno, grupo y materia.</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <footer class="bg-white text-center text-muted py-3 mt-auto border-top">
        <div class="container">
            <small>© <?= date('Y') ?> Escuela IICP - Sistema de Control Escolar</small>
        </div>
    </footer>

    <script src="ASSETS/JS/bootstrap.bundle.min.js"></script>
</body>
</html>