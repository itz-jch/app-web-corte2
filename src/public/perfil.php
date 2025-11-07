<?php
session_start();
require_once __DIR__ . '/../../vendor/autoload.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$usuario = $_SESSION['usuario'];

use Infrastructure\Repositories\MySQLUsuarioRepository;

$repository = new MySQLUsuarioRepository();
$usuarioCompleto = $repository->buscarPorId($usuario['id']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil</title>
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
            <?php if ($usuario['rol'] === 'estudiante'): ?>
                <li><a href="nuevo-proyecto.php">Nuevo Proyecto</a></li>
            <?php endif; ?>
            <li><a href="perfil.php" class="active">Mi Perfil</a></li>
            <li><a href="logout.php">Cerrar Sesión</a></li>
        </ul>
    </nav>

    <main class="content">
        <header class="header">
            <h1>Mi Perfil</h1>
        </header>

        <div class="project-details">
            <div class="detail-section">
                <h2>Información Personal</h2>
            </div>

            <div class="detail-grid">
                <div class="detail-item">
                    <strong>Nombre:</strong>
                    <span><?= htmlspecialchars($usuarioCompleto->getNombre()) ?></span>
                </div>

                <div class="detail-item">
                    <strong>Email:</strong>
                    <span><?= htmlspecialchars($usuarioCompleto->getEmail()) ?></span>
                </div>

                <div class="detail-item">
                    <strong>Rol:</strong>
                    <span><?= ucfirst($usuarioCompleto->getRol()) ?></span>
                </div>
            </div>
        </div>
    </main>
</div>
<script src="js/accessibility.js"></script>
</body>
</html>