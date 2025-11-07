<?php
session_start();
require_once __DIR__ . '/../../vendor/autoload.php';

use Application\UseCases\Persona\AutenticarPersona;
use Application\UseCases\Usuario\AutenticarUsuario;
use Infrastructure\Repositories\MySQLPersonaRepository;
use Infrastructure\Repositories\MySQLActoresRepository;
use Infrastructure\Repositories\MySQLUsuarioRepository;

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Intentar autenticar con Persona (nuevo sistema)
    try {
        $personaRepo = new MySQLPersonaRepository();
        $actoresRepo = new MySQLActoresRepository();
        $autenticarPersona = new AutenticarPersona($personaRepo, $actoresRepo);
        $resultado = $autenticarPersona->ejecutar($email, $password);
        
        if ($resultado['success']) {
            $_SESSION['usuario'] = $resultado['usuario'];
            header('Location: dashboard.php');
            exit;
        }
    } catch (\Exception $e) {
        // Si falla, intentar con el sistema antiguo
    }

    // Fallback: intentar con el sistema antiguo de usuarios
    try {
        $usuarioRepo = new MySQLUsuarioRepository();
        $autenticarUsuario = new AutenticarUsuario($usuarioRepo);
        $resultado = $autenticarUsuario->ejecutar($email, $password);
        
        if ($resultado['success']) {
            $_SESSION['usuario'] = $resultado['usuario'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = $resultado['message'];
        }
    } catch (\Exception $e) {
        $error = 'Error al autenticar. Por favor intente nuevamente.';
    }

    if (empty($error)) {
        $error = 'Credenciales inválidas';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/accessibility.css">
</head>
<body>
<div class="container">
    <div class="form-box">
        <h2>Iniciar Sesión</h2>

        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="password">Contraseña:</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn btn-primary">Entrar</button>
        </form>

        <p class="text-center">¿No tienes cuenta? <a href="register.php">Regístrate</a></p>
    </div>
</div>
<script src="js/accessibility.js"></script>
</body>
</html>