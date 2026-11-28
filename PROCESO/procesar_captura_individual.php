<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include('../conexion.php');

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SESSION['rol'] === 'ALUMNO') {
    header("Location: ../REPORTES/alumnos.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['guardar_individual'])) {
    $id_unidad      = intval($_POST['id_unidad'] ?? 0);
    $calificaciones = $_POST['calificaciones'] ?? [];
    $registrosProcesados = 0;

    if ($id_unidad > 0 && is_array($calificaciones)) {
        foreach ($calificaciones as $id_alumno => $valor) {
            $id_alumno = intval($id_alumno);
            $valor_str = trim((string)$valor);

            if ($id_alumno > 0 && $valor_str !== '' && is_numeric($valor_str)) {
                $calificacion = floatval($valor_str);

                if ($calificacion >= 0 && $calificacion <= 10) {
                    $query_check = "SELECT id FROM calificaciones WHERE id_alumno = '$id_alumno' AND id_unidad = '$id_unidad'";
                    $res_check   = mysqli_query($conexion, $query_check);

                    if ($res_check && mysqli_num_rows($res_check) > 0) {
                        $query_update = "UPDATE calificaciones SET calificacion = '$calificacion' WHERE id_alumno = '$id_alumno' AND id_unidad = '$id_unidad'";
                        mysqli_query($conexion, $query_update);
                    } else {
                        $query_insert = "INSERT INTO calificaciones (id_alumno, id_unidad, calificacion) VALUES ('$id_alumno', '$id_unidad', '$calificacion')";
                        mysqli_query($conexion, $query_insert);
                    }
                    $registrosProcesados++;
                }
            }
        }
        header("Location: captura_calificaciones.php?tab=individual&status=success&count=" . $registrosProcesados);
        exit();
    }

    header("Location: captura_calificaciones.php?tab=individual&status=error");
    exit();
}

$id_grupo  = intval($_POST['id_grupo'] ?? 0);
$id_unidad = intval($_POST['id_unidad'] ?? 0);

if ($id_grupo <= 0 || $id_unidad <= 0) {
    header("Location: captura_calificaciones.php?tab=individual&status=error");
    exit();
}

$res_grupo  = mysqli_query($conexion, "SELECT nombre FROM grupo WHERE id = '$id_grupo' LIMIT 1");
$grupo_data = mysqli_fetch_assoc($res_grupo);

$res_unidad  = mysqli_query($conexion, "SELECT descripcion FROM unidades WHERE id = '$id_unidad' LIMIT 1");
$unidad_data = mysqli_fetch_assoc($res_unidad);

$query_alumnos = "SELECT a.id, a.nocontrol, a.nombre, a.apaterno, a.amaterno, c.calificacion
                  FROM alumnos a
                  LEFT JOIN calificaciones c ON c.id_alumno = a.id AND c.id_unidad = '$id_unidad'
                  WHERE a.id_grupo = '$id_grupo' AND (a.estatus != 'BAJA' OR a.estatus IS NULL)
                  ORDER BY a.apaterno ASC, a.amaterno ASC, a.nombre ASC";
$res_alumnos = mysqli_query($conexion, $query_alumnos);

include('../NAVEGACION/header.php');
include('../NAVEGACION/navegacion.php');
?>

<div class="container my-4">
    <div class="card border-0 shadow-sm rounded-3 overflow-hidden mb-4">
        <div class="card-body p-4 text-white d-flex justify-content-between align-items-center" style="background-color: #1f4287 !important;">
            <div>
                <h4 class="fw-bold mb-1"><i class="bi bi-list-check me-2"></i>Captura Individual por Grupo</h4>
                <p class="mb-0 small opacity-75">
                    Grupo: <strong><?= htmlspecialchars($grupo_data['nombre'] ?? '') ?></strong> | 
                    Unidad: <strong><?= htmlspecialchars($unidad_data['descripcion'] ?? '') ?></strong>
                </p>
            </div>
            <a href="captura_calificaciones.php?tab=individual" class="btn btn-light btn-sm fw-semibold" style="color: #1f4287;">
                <i class="bi bi-arrow-left me-1"></i> Regresar
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
        <form action="procesar_captura_individual.php" method="POST">
            <input type="hidden" name="id_unidad" value="<?= $id_unidad ?>">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-center" style="font-size: 0.92rem;">
                    <thead class="table-light text-uppercase small border-bottom">
                        <tr>
                            <th style="width: 15%;">No. Control</th>
                            <th class="text-start">Alumno</th>
                            <th style="width: 22%;">Calificación (0 - 10)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($res_alumnos && mysqli_num_rows($res_alumnos) > 0): ?>
                            <?php while ($al = mysqli_fetch_assoc($res_alumnos)): ?>
                                <tr>
                                    <td class="fw-bold text-secondary"><?= htmlspecialchars($al['nocontrol']) ?></td>
                                    <td class="text-start fw-semibold">
                                        <?= htmlspecialchars(trim($al['nombre'] . ' ' . $al['apaterno'] . ' ' . $al['amaterno'])) ?>
                                    </td>
                                    <td>
                                        <input type="number"
                                               name="calificaciones[<?= $al['id'] ?>]"
                                               value="<?= ($al['calificacion'] !== null) ? htmlspecialchars($al['calificacion']) : '' ?>"
                                               class="form-control text-center fw-bold mx-auto"
                                               style="max-width: 130px;"
                                               step="0.01"
                                               min="0"
                                               max="10"
                                               placeholder="0.00">
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="py-4 text-muted">No hay alumnos inscritos en este grupo.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($res_alumnos && mysqli_num_rows($res_alumnos) > 0): ?>
                <div class="card-footer bg-white p-3 text-end">
                    <button type="submit" name="guardar_individual" class="btn text-white fw-bold px-4 py-2" style="background-color: #1f4287 !important;">
                        <i class="bi bi-save me-1"></i> Guardar Calificaciones
                    </button>
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php include('../NAVEGACION/footer.php'); ?>