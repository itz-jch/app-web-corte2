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

use Infrastructure\Repositories\MySQLProyectoRepository;
use Infrastructure\Repositories\MySQLUsuarioRepository;

$repository = new MySQLProyectoRepository();
$proyecto = $repository->buscarPorId((int)$_GET['id']);

if (!$proyecto) {
    header('Location: proyectos.php');
    exit;
}

$usuarioRepo = new MySQLUsuarioRepository();
$estudiante = $usuarioRepo->buscarPorId($proyecto->getEstudianteId());
$docente = $proyecto->getDocenteId() ? $usuarioRepo->buscarPorId($proyecto->getDocenteId()) : null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Proyecto</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/dashboard.css">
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
            <h1>Detalles del Proyecto</h1>
            <a href="editar-proyecto.php?id=<?= $proyecto->getId() ?>" class="btn btn-primary">Editar</a>
        </header>

        <div class="project-details">
            <div class="detail-section">
                <h2><?= htmlspecialchars($proyecto->getTitulo()) ?></h2>
                <span class="status status-<?= $proyecto->getEstado() ?>">
                        <?= ucfirst(str_replace('_', ' ', $proyecto->getEstado())) ?>
                    </span>
            </div>

            <div class="detail-section">
                <h3>Descripción</h3>
                <p><?= nl2br(htmlspecialchars($proyecto->getDescripcion())) ?></p>
            </div>

            <div class="detail-grid">
                <div class="detail-item">
                    <strong>Estudiante:</strong>
                    <span><?= htmlspecialchars($estudiante->getNombre()) ?></span>
                </div>

                <div class="detail-item">
                    <strong>Docente Director:</strong>
                    <span><?= $docente ? htmlspecialchars($docente->getNombre()) : 'Sin asignar' ?></span>
                </div>

                <div class="detail-item">
                    <strong>Fecha de Inicio:</strong>
                    <span><?= $proyecto->getFechaInicio() ?? 'No definida' ?></span>
                </div>

                <div class="detail-item">
                    <strong>Fecha de Fin:</strong>
                    <span><?= $proyecto->getFechaFin() ?? 'No definida' ?></span>
                </div>
            </div>
        </div>
    </main>
</div>
<script src="js/accessibility.js"></script>
</body>
</html>