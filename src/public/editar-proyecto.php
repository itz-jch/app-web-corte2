<?php
session_start();
require_once __DIR__ . '/../../vendor/autoload.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: proyectos.php');
    exit;
}

use Application\UseCases\Proyecto\ActualizarProyecto;
use Infrastructure\Repositories\MySQLProyectoRepository;
use Infrastructure\Repositories\MySQLUsuarioRepository;

$repository = new MySQLProyectoRepository();
$proyecto = $repository->buscarPorId((int)$_GET['id']);

if (!$proyecto) {
    header('Location: proyectos.php');
    exit;
}

$error = '';
$success = '';

$usuarioRepo = new MySQLUsuarioRepository();
$docentes = $usuarioRepo->listarPorRol('docente');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $docenteId = $_POST['docente_id'] ?? null;
    $estado = $_POST['estado'] ?? 'propuesta';
    $fechaInicio = $_POST['fecha_inicio'] ?? null;
    $fechaFin = $_POST['fecha_fin'] ?? null;

    $actualizar = new ActualizarProyecto($repository);

    $resultado = $actualizar->ejecutar(
        $proyecto->getId(),
        $titulo,
        $descripcion,
        $proyecto->getEstudianteId(),
        $docenteId ? (int)$docenteId : null,
        $estado,
        $fechaInicio,
        $fechaFin
    );

    if ($resultado['success']) {
        $success = $resultado['message'];
        $proyecto = $repository->buscarPorId($proyecto->getId());
    } else {
        $error = $resultado['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Proyecto</title>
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
            <li><a href="proyectos.php">Mis Proyectos</a></li>
            <?php if ($_SESSION['usuario']['rol'] === 'estudiante'): ?>
                <li><a href="nuevo-proyecto.php">Nuevo Proyecto</a></li>
            <?php endif; ?>
            <li><a href="perfil.php">Mi Perfil</a></li>
            <li><a href="logout.php">Cerrar Sesión</a></li>
        </ul>
    </nav>

    <main class="content">
        <header class="header">
            <h1>Editar Proyecto</h1>
        </header>

        <div class="form-container">
            <?php if ($error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="titulo">Título del Proyecto:</label>
                    <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($proyecto->getTitulo()) ?>" required>
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción:</label>
                    <textarea id="descripcion" name="descripcion" rows="5" required><?= htmlspecialchars($proyecto->getDescripcion()) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="docente_id">Docente Director:</label>
                    <select id="docente_id" name="docente_id">
                        <option value="">Sin asignar</option>
                        <?php foreach ($docentes as $docente): ?>
                            <option value="<?= $docente->getId() ?>" <?= $proyecto->getDocenteId() == $docente->getId() ? 'selected' : '' ?>>
                                <?= htmlspecialchars($docente->getNombre()) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="estado">Estado:</label>
                    <select id="estado" name="estado" required>
                        <option value="propuesta" <?= $proyecto->getEstado() === 'propuesta' ? 'selected' : '' ?>>Propuesta</option>
                        <option value="en_progreso" <?= $proyecto->getEstado() === 'en_progreso' ? 'selected' : '' ?>>En Progreso</option>
                        <option value="revision" <?= $proyecto->getEstado() === 'revision' ? 'selected' : '' ?>>En Revisión</option>
                        <option value="aprobado" <?= $proyecto->getEstado() === 'aprobado' ? 'selected' : '' ?>>Aprobado</option>
                        <option value="rechazado" <?= $proyecto->getEstado() === 'rechazado' ? 'selected' : '' ?>>Rechazado</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="fecha_inicio">Fecha de Inicio:</label>
                    <input type="date" id="fecha_inicio" name="fecha_inicio" value="<?= $proyecto->getFechaInicio() ?>">
                </div>

                <div class="form-group">
                    <label for="fecha_fin">Fecha de Fin:</label>
                    <input type="date" id="fecha_fin" name="fecha_fin" value="<?= $proyecto->getFechaFin() ?>">
                </div>

                <button type="submit" class="btn btn-primary">Actualizar Proyecto</button>
                <a href="ver-proyecto.php?id=<?= $proyecto->getId() ?>" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </main>
</div>
<script src="js/accessibility.js"></script>
</body>
</html>