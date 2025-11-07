<?php
session_start();
require_once __DIR__ . '/../../vendor/autoload.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: trabajos-grado.php');
    exit;
}

use Application\UseCases\TrabajoGrado\BuscarTrabajoGrado;
use Application\UseCases\SeguimientoTG\CrearSeguimiento;
use Infrastructure\Repositories\MySQLTrabajoGradoRepository;
use Infrastructure\Repositories\MySQLSeguimientoTGRepository;
use Infrastructure\Repositories\MySQLActoresRepository;
use Infrastructure\Repositories\MySQLPersonaRepository;
use Infrastructure\Repositories\MySQLAccionSegRepository;
use Infrastructure\Repositories\MySQLEstadoTGRepository;

$usuario = $_SESSION['usuario'];
$personaId = $usuario['id_persona'] ?? null;

if (!$personaId) {
    $personaRepo = new MySQLPersonaRepository();
    $persona = $personaRepo->buscarPorEmail($usuario['email'] ?? '');
    if ($persona) {
        $personaId = $persona->getIdPersona();
    }
}

$trabajoRepo = new MySQLTrabajoGradoRepository();
$seguimientoRepo = new MySQLSeguimientoTGRepository();
$actoresRepo = new MySQLActoresRepository();
$accionRepo = new MySQLAccionSegRepository();
$estadoRepo = new MySQLEstadoTGRepository();

$buscarTrabajo = new BuscarTrabajoGrado($trabajoRepo);
$trabajoGrado = $buscarTrabajo->ejecutar($_GET['id']);

if (!$trabajoGrado) {
    header('Location: trabajos-grado.php');
    exit;
}

// Verificar que el usuario sea actor
if ($personaId) {
    $usuarioActor = $actoresRepo->buscarPorPersonaYTrabajo($personaId, $trabajoGrado->getIdTrabajoGrado());
    if (!$usuarioActor) {
        header('Location: ver-trabajo-grado.php?id=' . $trabajoGrado->getIdTrabajoGrado());
        exit;
    }
}

$error = '';
$success = '';

// Obtener acciones y estados
$acciones = $accionRepo->listarTodos();
$estados = $estadoRepo->listarPorOrden();
$estadoActual = $estadoRepo->buscarPorId($trabajoGrado->getIdEstadoActual());

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idAccion = $_POST['id_accion'] ?? '';
    $resumen = $_POST['resumen'] ?? null;
    $idEstadoNuevo = $_POST['id_estado_nuevo'] ?? null;
    $numeroOficio = $_POST['numero_oficio'] ?? null;
    $fechaOficio = $_POST['fecha_oficio'] ?? null;
    $nombreDocumento = $_POST['nombre_documento'] ?? null;
    $tipoDocumento = $_POST['tipo_documento'] ?? null;
    $calificacion = !empty($_POST['calificacion']) ? (float)$_POST['calificacion'] : null;
    $distincion = $_POST['distincion'] ?? null;
    $fecha = $_POST['fecha'] ?? null;
    $numeroResolucion = $_POST['numero_resolucion'] ?? null;

    // Manejar archivo
    $archivoBase64 = null;
    if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] === UPLOAD_ERR_OK) {
        $archivoTmp = $_FILES['archivo']['tmp_name'];
        $archivoContent = file_get_contents($archivoTmp);
        $archivoBase64 = base64_encode($archivoContent);
        if (!$nombreDocumento) {
            $nombreDocumento = $_FILES['archivo']['name'];
        }
        if (!$tipoDocumento) {
            $tipoDocumento = $_FILES['archivo']['type'];
        }
    }

    if (!$idAccion) {
        $error = 'Debes seleccionar una acción';
    } else {
        $crearSeguimiento = new CrearSeguimiento($seguimientoRepo, $trabajoRepo, $actoresRepo);
        $resultado = $crearSeguimiento->ejecutar(
            $trabajoGrado->getIdTrabajoGrado(),
            $personaId,
            $idAccion,
            $resumen,
            $idEstadoNuevo,
            $numeroOficio,
            $fechaOficio,
            $nombreDocumento,
            $tipoDocumento,
            $archivoBase64,
            $calificacion,
            $distincion,
            $fecha,
            $numeroResolucion
        );

        if ($resultado['success']) {
            $success = $resultado['message'];
            header('refresh:2;url=ver-trabajo-grado.php?id=' . $trabajoGrado->getIdTrabajoGrado());
        } else {
            $error = $resultado['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Seguimiento</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/accessibility.css">
</head>
<body>
<div class="dashboard">
    <nav class="sidebar">
        <div class="logo">
            <h2>Sistema PG</h2>
        </div>
        <ul class="menu">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="trabajos-grado.php">Trabajos de Grado</a></li>
            <li><a href="perfil.php">Mi Perfil</a></li>
            <li><a href="logout.php">Cerrar Sesión</a></li>
        </ul>
    </nav>

    <main class="content">
        <header class="header">
            <h1>Agregar Seguimiento</h1>
            <a href="ver-trabajo-grado.php?id=<?= $trabajoGrado->getIdTrabajoGrado() ?>" class="btn btn-secondary">Volver</a>
        </header>

        <div class="form-container" style="background: white; padding: 25px; border-radius: 8px; border: 1px solid #e5e5e5;">
            <h2 style="margin-bottom: 20px; color: #333;">
                Trabajo: <?= htmlspecialchars($trabajoGrado->getTituloTrabajo()) ?>
            </h2>
            <p style="margin-bottom: 20px; color: #666;">
                Estado actual: <strong><?= htmlspecialchars($estadoActual->getNombreEstado()) ?></strong>
            </p>

            <?php if ($error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="id_accion">Acción *</label>
                    <select id="id_accion" name="id_accion" required>
                        <option value="">Seleccione una acción</option>
                        <?php foreach ($acciones as $accion): ?>
                            <option value="<?= $accion->getIdAccion() ?>">
                                <?= htmlspecialchars($accion->getTipoAccion()) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="id_estado_nuevo">Cambiar Estado (opcional)</label>
                    <select id="id_estado_nuevo" name="id_estado_nuevo">
                        <option value="">Mantener estado actual</option>
                        <?php foreach ($estados as $estado): ?>
                            <?php if ($estado->getIdEstadoTG() !== $trabajoGrado->getIdEstadoActual()): ?>
                                <option value="<?= $estado->getIdEstadoTG() ?>">
                                    <?= htmlspecialchars($estado->getNombreEstado()) ?>
                                </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="resumen">Resumen / Observaciones</label>
                    <textarea id="resumen" name="resumen" rows="5" placeholder="Describe el seguimiento, observaciones, cambios realizados, etc."></textarea>
                </div>

                <div class="form-group">
                    <label for="archivo">Documento Adjunto (opcional)</label>
                    <input type="file" id="archivo" name="archivo" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx">
                    <small style="color: #666;">Formatos permitidos: PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX</small>
                </div>

                <div class="form-group">
                    <label for="nombre_documento">Nombre del Documento (opcional)</label>
                    <input type="text" id="nombre_documento" name="nombre_documento" placeholder="Ej: Informe de avance">
                </div>

                <div class="form-group">
                    <label for="tipo_documento">Tipo de Documento (opcional)</label>
                    <input type="text" id="tipo_documento" name="tipo_documento" placeholder="Ej: Informe, Oficio, Resolución">
                </div>

                <div class="form-group">
                    <label for="numero_oficio">Número de Oficio (opcional)</label>
                    <input type="text" id="numero_oficio" name="numero_oficio" placeholder="Ej: OF-2024-001">
                </div>

                <div class="form-group">
                    <label for="fecha_oficio">Fecha de Oficio (opcional)</label>
                    <input type="date" id="fecha_oficio" name="fecha_oficio">
                </div>

                <div class="form-group">
                    <label for="calificacion">Calificación (opcional)</label>
                    <input type="number" id="calificacion" name="calificacion" step="0.01" min="0" max="5" placeholder="Ej: 4.5">
                </div>

                <div class="form-group">
                    <label for="distincion">Distinción (opcional)</label>
                    <input type="text" id="distincion" name="distincion" placeholder="Ej: Meritorio, Laudatorio">
                </div>

                <div class="form-group">
                    <label for="fecha">Fecha (opcional)</label>
                    <input type="date" id="fecha" name="fecha">
                </div>

                <div class="form-group">
                    <label for="numero_resolucion">Número de Resolución (opcional)</label>
                    <input type="text" id="numero_resolucion" name="numero_resolucion" placeholder="Ej: RES-2024-001">
                </div>

                <button type="submit" class="btn btn-primary">Agregar Seguimiento</button>
                <a href="ver-trabajo-grado.php?id=<?= $trabajoGrado->getIdTrabajoGrado() ?>" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </main>
</div>
<script src="js/accessibility.js"></script>
</body>
</html>

