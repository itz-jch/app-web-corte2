<?php
session_start();
require_once __DIR__ . '/../../vendor/autoload.php';

use Application\UseCases\Usuario\CrearUsuario;
use Infrastructure\Repositories\MySQLUsuarioRepository;

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';
    $rol = $_POST['rol'] ?? 'estudiante';

    if ($password !== $confirmar) {
        $error = 'Las contraseñas no coinciden';
    } else {
        $repository = new MySQLUsuarioRepository();
        $crearUsuario = new CrearUsuario($repository);

        $resultado = $crearUsuario->ejecutar($nombre, $email, $password, $rol);

        if ($resultado['success']) {
            $success = $resultado['message'];
            header('refresh:2;url=login.php');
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
    <title>Registro</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/accessibility.css">
</head>
<body>
<div class="container">
    <div class="form-box">
        <h2>Registro de Usuario</h2>

        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="nombre">Nombre completo:</label>
                <input type="text" id="nombre" name="nombre" required>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="rol">Rol:</label>
                <select id="rol" name="rol" required>
                    <option value="estudiante">Estudiante</option>
                    <option value="docente">Docente</option>
                    <option value="admin">Administrador</option>
                </select>
            </div>

            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="confirmar">Confirmar contraseña:</label>
                <input type="password" id="confirmar" name="confirmar" required>
            </div>

            <button type="submit" class="btn btn-primary">Registrarse</button>
        </form>

        <p class="text-center">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
    </div>
</div>
<script src="js/accessibility.js"></script>
</body>
</html>