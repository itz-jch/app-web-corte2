<?php
session_start();
require_once __DIR__ . '/../../vendor/autoload.php';

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    header('Location: dashboard.php');
    exit;
}

use Infrastructure\Repositories\MySQLEstudianteRepository;

$repository = new MySQLEstudianteRepository();
$estudiantes = $repository->listarTodos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estudiantes</title>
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
            <li><a href="estudiantes.php" class="active">Estudiantes</a></li>
            <li><a href="usuarios.php">Usuarios</a></li>
            <li><a href="perfil.php">Mi Perfil</a></li>
            <li><a href="logout.php">Cerrar Sesión</a></li>
        </ul>
    </nav>

    <main class="content">
        <header class="header">
            <h1>Lista de Estudiantes</h1>
            <a href="nuevo-estudiante.php" class="btn btn-primary">Nuevo Estudiante</a>
        </header>

        <div class="table-container">
            <?php if (empty($estudiantes)): ?>
                <p>No hay estudiantes registrados.</p>
            <?php else: ?>
                <table class="data-table">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Código</th>
                        <th>Programa</th>
                        <th>Teléfono</th>
                        <th>Acciones</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($estudiantes as $item): ?>
                        <?php $e = $item['estudiante']; ?>
                        <tr>
                            <td><?= $e->getId() ?></td>
                            <td><?= htmlspecialchars($item['nombre']) ?></td>
                            <td><?= htmlspecialchars($item['email']) ?></td>
                            <td><?= htmlspecialchars($e->getCodigo()) ?></td>
                            <td><?= htmlspecialchars($e->getPrograma()) ?></td>
                            <td><?= htmlspecialchars($e->getTelefono() ?? 'N/A') ?></td>
                            <td>
                                <a href="ver-estudiante.php?id=<?= $e->getId() ?>" class="btn btn-sm">Ver</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </main>
</div>
<script src="js/accessibility.js"></script>
</body>
</html>