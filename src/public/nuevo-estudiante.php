<?php
session_start();
require_once __DIR__ . '/../../vendor/autoload.php';

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
    header('Location: dashboard.php');
    exit;
}

use Application\UseCases\Usuario\CrearUsuario;
use Application\UseCases\Estudiante\CrearEstudiante;
use Infrastructure\Repositories\MySQLUsuarioRepository;
use Infrastructure\Repositories\MySQLEstudianteRepository;

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $codigo = $_POST['codigo'] ?? '';
    $programa = $_POST['programa'] ?? '';
    $telefono = $_POST['telefono'] ?? null;

    $usuarioRepo = new MySQLUsuarioRepository();
    $crearUsuario = new CrearUsuario($usuarioRepo);

    $resultadoUsuario = $crearUsuario->ejecutar($nombre, $email, $password, 'estudiante');

    if ($resultadoUsuario['success']) {
        $estudianteRepo = new MySQLEstudianteRepository();
        $crearEstudiante = new CrearEstudiante($estudianteRepo);

        $resultadoEstudiante = $crearEstudiante->ejecutar(
            $resultadoUsuario['id'],
            $codigo,
            $programa,
            $telefono
        );

        if ($resultadoEstudiante['success']) {
            $success = 'Estudiante creado exitosamente';
            header('refresh:2;url=estudiantes.php');
        } else {
            $error = $resultadoEstudiante['message'];
        }
    } else {
        $error = $resultadoUsuario['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Estudiante</title>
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
            <li><a href="estudiantes.php" class="active">Estudiantes</a></li>
            <li><a href="usuarios.php">Usuarios</a></li>
            <li><a href="perfil.php">Mi Perfil</a></li>
            <li><a href="logout.php">Cerrar Sesión</a></li>
        </ul>
    </nav>

    <main class="content">
        <header class="header">
            <h1>Registrar Nuevo Estudiante</h1>
        </header>

        <div class="form-container">
            <?php if ($error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <h3>Información de Usuario</h3>

                <div class="form-group">
                    <label for="nombre">Nombre Completo:</label>
                    <input type="text" id="nombre" name="nombre" required>
                </div>

                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="password">Contraseña:</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <h3>Información de Estudiante</h3>

                <div class="form-group">
                    <label for="codigo">Código Estudiantil:</label>
                    <input type="text" id="codigo" name="codigo" required>
                </div>

                <div class="form-group">
                    <label for="programa">Programa Académico:</label>
                    <input type="text" id="programa" name="programa" required>
                </div>

                <div class="form-group">
                    <label for="telefono">Teléfono (opcional):</label>
                    <input type="tel" id="telefono" name="telefono">
                </div>

                <button type="submit" class="btn btn-primary">Crear Estudiante</button>
                <a href="estudiantes.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </main>
</div>
<script src="js/accessibility.js"></script>
</body>
</html>