<?php
session_start();
require_once __DIR__ . '/../../vendor/autoload.php';

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    header('Location: dashboard.php');
    exit;
}

use Infrastructure\Repositories\MySQLUsuarioRepository;

$repository = new MySQLUsuarioRepository();

try {
    $db = \Infrastructure\Database\MySQLConnection::getInstance();
    $stmt = $db->query("SELECT id, nombre, email, rol, created_at FROM usuarios ORDER BY created_at DESC");
    $usuarios = $stmt->fetchAll();
} catch (Exception $e) {
    $usuarios = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios</title>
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
            <li><a href="estudiantes.php">Estudiantes</a></li>
            <li><a href="usuarios.php" class="active">Usuarios</a></li>
            <li><a href="perfil.php">Mi Perfil</a></li>
            <li><a href="logout.php">Cerrar Sesión</a></li>
        </ul>
    </nav>

    <main class="content">
        <header class="header">
            <h1>Lista de Usuarios</h1>
            <a href="register.php" class="btn btn-primary">Nuevo Usuario</a>
        </header>

        <div class="stats">
            <div class="stat-card">
                <h3><?= count(array_filter($usuarios, fn($u) => $u['rol'] === 'estudiante')) ?></h3>
                <p>Estudiantes</p>
            </div>
            <div class="stat-card">
                <h3><?= count(array_filter($usuarios, fn($u) => $u['rol'] === 'docente')) ?></h3>
                <p>Docentes</p>
            </div>
            <div class="stat-card">
                <h3><?= count(array_filter($usuarios, fn($u) => $u['rol'] === 'admin')) ?></h3>
                <p>Administradores</p>
            </div>
        </div>

        <div class="table-container">
            <?php if (empty($usuarios)): ?>
                <p>No hay usuarios registrados.</p>
            <?php else: ?>
                <table class="data-table">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Rol</th>
                        <th>Fecha Registro</th>
                        <th>Acciones</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($usuarios as $usuario): ?>
                        <tr>
                            <td><?= $usuario['id'] ?></td>
                            <td><?= htmlspecialchars($usuario['nombre']) ?></td>
                            <td><?= htmlspecialchars($usuario['email']) ?></td>
                            <td>
                                        <span class="badge badge-<?= $usuario['rol'] ?>">
                                            <?= ucfirst($usuario['rol']) ?>
                                        </span>
                            </td>
                            <td><?= date('d/m/Y', strtotime($usuario['created_at'])) ?></td>
                            <td>
                                <a href="ver-usuario.php?id=<?= $usuario['id'] ?>" class="btn btn-sm">Ver</a>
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