<?php
session_start();
require_once __DIR__ . '/../../vendor/autoload.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

$usuario = $_SESSION['usuario'];

if ($usuario['rol'] !== 'estudiante') {
    header('Location: dashboard.php');
    exit;
}

use Application\UseCases\TrabajoGrado\CrearTrabajoGrado;
use Infrastructure\Repositories\MySQLTrabajoGradoRepository;
use Infrastructure\Repositories\MySQLActoresRepository;
use Infrastructure\Repositories\MySQLPersonaRepository;
use Infrastructure\Repositories\MySQLOpcionGradoRepository;
use Infrastructure\Repositories\MySQLProgramaAcademicoRepository;

$personaId = $usuario['id_persona'] ?? null;

if (!$personaId) {
    $personaRepo = new MySQLPersonaRepository();
    $persona = $personaRepo->buscarPorEmail($usuario['email'] ?? '');
    if ($persona) {
        $personaId = $persona->getIdPersona();
    } else {
        header('Location: login.php');
        exit;
    }
}

$opcionRepo = new MySQLOpcionGradoRepository();
$programaRepo = new MySQLProgramaAcademicoRepository();
$personaRepo = new MySQLPersonaRepository();

$opcionesGrado = $opcionRepo->listarActivos();
$programas = $programaRepo->listarActivos();
$personas = $personaRepo->listarTodos(); // Para seleccionar director

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tituloTrabajo = $_POST['titulo_trabajo'] ?? '';
    $fechaInicio = $_POST['fecha_inicio'] ?? '';
    $idOpcionGrado = $_POST['id_opcion_grado'] ?? '';
    $idProgramaAcademico = $_POST['id_programa_academico'] ?? '';
    $resumen = $_POST['resumen'] ?? null;
    $fechaFinEstima = $_POST['fecha_fin_estima'] ?? null;
    $idPersonaDirector = $_POST['id_persona_director'] ?? null;

    if (!$tituloTrabajo || !$fechaInicio || !$idOpcionGrado || !$idProgramaAcademico) {
        $error = 'Por favor complete todos los campos obligatorios';
    } else {
        $trabajoRepo = new MySQLTrabajoGradoRepository();
        $actoresRepo = new MySQLActoresRepository();
        $crearTrabajo = new CrearTrabajoGrado($trabajoRepo, $actoresRepo);

        $resultado = $crearTrabajo->ejecutar(
            $tituloTrabajo,
            $fechaInicio,
            $idOpcionGrado,
            $idProgramaAcademico,
            $personaId,
            $resumen,
            $fechaFinEstima,
            null, // id_empresa_practica
            $idPersonaDirector
        );

        if ($resultado['success']) {
            $success = $resultado['message'];
            header('refresh:2;url=ver-trabajo-grado.php?id=' . $resultado['id']);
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
    <title>Nuevo Trabajo de Grado</title>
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
            <li><a href="trabajos-grado.php">Trabajos de Grado</a></li>
            <li><a href="nuevo-trabajo-grado.php" class="active">Nuevo Trabajo</a></li>
            <li><a href="perfil.php">Mi Perfil</a></li>
            <li><a href="logout.php">Cerrar Sesión</a></li>
        </ul>
    </nav>

    <main class="content">
        <header class="header">
            <h1>Crear Nuevo Trabajo de Grado</h1>
            <a href="trabajos-grado.php" class="btn btn-secondary">Cancelar</a>
        </header>

        <div class="form-container" style="background: white; padding: 25px; border-radius: 8px; border: 1px solid #e5e5e5;">
            <?php if ($error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="titulo_trabajo">Título del Trabajo de Grado *</label>
                    <input type="text" id="titulo_trabajo" name="titulo_trabajo" required 
                           placeholder="Ej: Sistema de Gestión de Proyectos de Grado">
                </div>

                <div class="form-group">
                    <label for="id_programa_academico">Programa Académico *</label>
                    <select id="id_programa_academico" name="id_programa_academico" required>
                        <option value="">Seleccione un programa</option>
                        <?php foreach ($programas as $programa): ?>
                            <option value="<?= $programa->getIdPrograma() ?>">
                                <?= htmlspecialchars($programa->getNombrePrograma()) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="id_opcion_grado">Opción de Grado *</label>
                    <select id="id_opcion_grado" name="id_opcion_grado" required>
                        <option value="">Seleccione una opción</option>
                        <?php foreach ($opcionesGrado as $opcion): ?>
                            <option value="<?= $opcion->getIdOpcionGrado() ?>">
                                <?= htmlspecialchars($opcion->getNombreOpcionGrado()) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="fecha_inicio">Fecha de Inicio *</label>
                    <input type="date" id="fecha_inicio" name="fecha_inicio" required>
                </div>

                <div class="form-group">
                    <label for="fecha_fin_estima">Fecha Fin Estimada (opcional)</label>
                    <input type="date" id="fecha_fin_estima" name="fecha_fin_estima">
                </div>

                <div class="form-group">
                    <label for="resumen">Resumen (opcional)</label>
                    <textarea id="resumen" name="resumen" rows="5" 
                              placeholder="Describe brevemente el trabajo de grado..."></textarea>
                </div>

                <div class="form-group">
                    <label for="id_persona_director">Director (opcional)</label>
                    <select id="id_persona_director" name="id_persona_director">
                        <option value="">Sin asignar</option>
                        <?php foreach ($personas as $persona): ?>
                            <?php if ($persona->getIdPersona() !== $personaId): ?>
                                <option value="<?= $persona->getIdPersona() ?>">
                                    <?= htmlspecialchars($persona->getNombreCompleto()) ?>
                                    (<?= htmlspecialchars($persona->getCorreoElectronico()) ?>)
                                </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Crear Trabajo de Grado</button>
                <a href="trabajos-grado.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </main>
</div>
<script src="js/accessibility.js"></script>
</body>
</html>

