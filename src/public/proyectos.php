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
    <title>Mis Proyectos</title>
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
            <li><a href="proyectos.php" class="active">Mis Proyectos</a></li>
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
            <h1>Mis Proyectos</h1>
            <?php if ($usuario['rol'] === 'estudiante'): ?>
                <a href="nuevo-proyecto.php" class="btn btn-primary">Nuevo Proyecto</a>
            <?php endif; ?>
        </header>

        <div class="table-container">
            <table class="data-table">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <?php if ($usuario['rol'] !== 'estudiante'): ?>
                        <th>Estudiante</th>
                    <?php endif; ?>
                    <?php if ($usuario['rol'] === 'estudiante'): ?>
                        <th>Docente</th>
                    <?php endif; ?>
                    <th>Estado</th>
                    <th>Fecha Inicio</th>
                    <th>Acciones</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($proyectos as $item): ?>
                    <?php $p = $item['proyecto']; ?>
                    <tr>
                        <td><?= $p->getId() ?></td>
                        <td><?= htmlspecialchars($p->getTitulo()) ?></td>
                        <?php if ($usuario['rol'] !== 'estudiante'): ?>
                            <td><?= htmlspecialchars($item['estudiante_nombre'] ?? '-') ?></td>
                        <?php endif; ?>
                        <?php if ($usuario['rol'] === 'estudiante'): ?>
                            <td><?= htmlspecialchars($item['docente_nombre'] ?? 'Sin asignar') ?></td>
                        <?php endif; ?>
                        <td>
                                    <span class="status status-<?= $p->getEstado() ?>">
                                        <?= ucfirst(str_replace('_', ' ', $p->getEstado())) ?>
                                    </span>
                        </td>
                        <td><?= $p->getFechaInicio() ?? '-' ?></td>
                        <td>
                            <a href="ver-proyecto.php?id=<?= $p->getId() ?>" class="btn btn-sm">Ver</a>
                            <a href="editar-proyecto.php?id=<?= $p->getId() ?>" class="btn btn-sm">Editar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
<script src="js/accessibility.js"></script>
</body>
</html>