<?php
session_start();
require_once __DIR__ . '/../../vendor/autoload.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$usuario = $_SESSION['usuario'];

use Application\UseCases\Proyecto\ListarProyectos;
use Infrastructure\Repositories\MySQLProyectoRepository;

$repository = new MySQLProyectoRepository();
$listarProyectos = new ListarProyectos($repository);

$proyectos = $listarProyectos->ejecutar($usuario['id'], $usuario['rol']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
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
            <li><a href="dashboard.php" class="active">Dashboard</a></li>
            <li><a href="proyectos.php">Mis Proyectos</a></li>
            <?php if ($usuario['rol'] === 'estudiante'): ?>
                <li><a href="nuevo-proyecto.php">Nuevo Proyecto</a></li>
            <?php endif; ?>
            <?php if ($usuario['rol'] === 'admin'): ?>
                <li><a href="estudiantes.php">Estudiantes</a></li>
                <li><a href="usuarios.php">Usuarios</a></li>
            <?php endif; ?>
            <li><a href="perfil.php">Mi Perfil</a></li>
            <li><a href="logout.php">Cerrar Sesión</a></li>
        </ul>
    </nav>

    <main class="content">
        <header class="header">
            <h1>Bienvenido, <?= htmlspecialchars($usuario['nombre']) ?></h1>
            <span class="badge"><?= ucfirst($usuario['rol']) ?></span>
        </header>

        <div class="stats">
            <div class="stat-card">
                <h3><?= count($proyectos) ?></h3>
                <p>Proyectos</p>
            </div>
            <div class="stat-card">
                <h3><?= count(array_filter($proyectos, fn($p) => $p['proyecto']->getEstado() === 'en_progreso')) ?></h3>
                <p>En Progreso</p>
            </div>
            <div class="stat-card">
                <h3><?= count(array_filter($proyectos, fn($p) => $p['proyecto']->getEstado() === 'aprobado')) ?></h3>
                <p>Aprobados</p>
            </div>
        </div>

        <section class="projects-section">
            <h2>Proyectos Recientes</h2>
            <?php if (empty($proyectos)): ?>
                <p>No hay proyectos registrados.</p>
            <?php else: ?>
                <div class="projects-grid">
                    <?php foreach (array_slice($proyectos, 0, 6) as $item): ?>
                        <?php $p = $item['proyecto']; ?>
                        <div class="project-card">
                            <h3><?= htmlspecialchars($p->getTitulo()) ?></h3>
                            <p><?= htmlspecialchars(substr($p->getDescripcion(), 0, 100)) ?>...</p>
                            <div class="project-meta">
                                    <span class="status status-<?= $p->getEstado() ?>">
                                        <?= ucfirst(str_replace('_', ' ', $p->getEstado())) ?>
                                    </span>
                                <?php if (isset($item['estudiante_nombre'])): ?>
                                    <span>👤 <?= htmlspecialchars($item['estudiante_nombre']) ?></span>
                                <?php endif; ?>
                                <?php if (isset($item['docente_nombre']) && $item['docente_nombre']): ?>
                                    <span>👨‍🏫 <?= htmlspecialchars($item['docente_nombre']) ?></span>
                                <?php endif; ?>
                            </div>
                            <a href="ver-proyecto.php?id=<?= $p->getId() ?>" class="btn btn-sm">Ver detalles</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</div>
<script src="js/accessibility.js"></script>
</body>
</html>