<?php
session_start();
require_once __DIR__ . '/../../vendor/autoload.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$usuario = $_SESSION['usuario'];

use Application\UseCases\TrabajoGrado\ListarTrabajosGrado;
use Infrastructure\Repositories\MySQLTrabajoGradoRepository;
use Infrastructure\Repositories\MySQLPersonaRepository;

$personaId = $usuario['id_persona'] ?? null;

// Si no tiene id_persona, intentar buscar por email
if (!$personaId) {
    $personaRepo = new MySQLPersonaRepository();
    $persona = $personaRepo->buscarPorEmail($usuario['email'] ?? '');
    if ($persona) {
        $personaId = $persona->getIdPersona();
    }
}

$repository = new MySQLTrabajoGradoRepository();
$listarTrabajos = new ListarTrabajosGrado($repository);

// Listar trabajos del usuario o todos si es admin
$trabajos = [];
if ($usuario['rol'] === 'admin') {
    $trabajos = $listarTrabajos->ejecutar(null);
} else {
    $trabajos = $listarTrabajos->ejecutar($personaId);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trabajos de Grado</title>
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
            <li><a href="trabajos-grado.php" class="active">Trabajos de Grado</a></li>
            <?php if ($usuario['rol'] === 'estudiante'): ?>
                <li><a href="nuevo-trabajo-grado.php">Nuevo Trabajo</a></li>
            <?php endif; ?>
            <li><a href="perfil.php">Mi Perfil</a></li>
            <li><a href="logout.php">Cerrar Sesión</a></li>
        </ul>
    </nav>

    <main class="content">
        <header class="header">
            <h1>Trabajos de Grado</h1>
            <?php if ($usuario['rol'] === 'estudiante'): ?>
                <a href="nuevo-trabajo-grado.php" class="btn btn-primary">Nuevo Trabajo de Grado</a>
            <?php endif; ?>
        </header>

        <div class="table-container">
            <?php if (empty($trabajos)): ?>
                <div style="text-align: center; padding: 40px; color: #999;">
                    <p>No hay trabajos de grado registrados.</p>
                    <?php if ($usuario['rol'] === 'estudiante'): ?>
                        <a href="nuevo-trabajo-grado.php" class="btn btn-primary" style="margin-top: 15px;">
                            Crear Primer Trabajo de Grado
                        </a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <table class="data-table">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Programa</th>
                        <th>Opción de Grado</th>
                        <th>Estado</th>
                        <th>Fecha Inicio</th>
                        <th>Rol</th>
                        <th>Acciones</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($trabajos as $item): ?>
                        <?php $tg = $item['trabajo']; ?>
                        <tr>
                            <td><?= htmlspecialchars($tg->getIdTrabajoGrado()) ?></td>
                            <td><?= htmlspecialchars($tg->getTituloTrabajo()) ?></td>
                            <td><?= htmlspecialchars($item['programa'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($item['opcion_grado'] ?? '-') ?></td>
                            <td>
                                <span class="status status-<?= strtolower(str_replace(' ', '_', $item['estado'] ?? 'propuesta')) ?>">
                                    <?= htmlspecialchars($item['estado'] ?? 'Propuesta') ?>
                                </span>
                            </td>
                            <td><?= $tg->getFechaInicio() ?></td>
                            <td><?= htmlspecialchars($item['rol'] ?? '-') ?></td>
                            <td>
                                <a href="ver-trabajo-grado.php?id=<?= $tg->getIdTrabajoGrado() ?>" class="btn btn-sm">Ver</a>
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

