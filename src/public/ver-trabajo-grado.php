<?php
session_start();
require_once __DIR__ . '/../../vendor/autoload.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: trabajos-grado.php');
    exit;
}

use Application\UseCases\TrabajoGrado\BuscarTrabajoGrado;
use Application\UseCases\SeguimientoTG\ListarSeguimientos;
use Application\UseCases\TrabajoGrado\ListarTrabajosGrado;
use Infrastructure\Repositories\MySQLTrabajoGradoRepository;
use Infrastructure\Repositories\MySQLSeguimientoTGRepository;
use Infrastructure\Repositories\MySQLActoresRepository;
use Infrastructure\Repositories\MySQLPersonaRepository;
use Infrastructure\Repositories\MySQLEstadoTGRepository;
use Infrastructure\Repositories\MySQLOpcionGradoRepository;
use Infrastructure\Repositories\MySQLProgramaAcademicoRepository;

$usuario = $_SESSION['usuario'];
$personaId = $usuario['id_persona'] ?? null;

// Si no tiene id_persona, intentar buscar por email
if (!$personaId) {
    $personaRepo = new MySQLPersonaRepository();
    $persona = $personaRepo->buscarPorEmail($usuario['email'] ?? '');
    if ($persona) {
        $personaId = $persona->getIdPersona();
    }
}

$trabajoRepo = new MySQLTrabajoGradoRepository();
$seguimientoRepo = new MySQLSeguimientoTGRepository();
$actoresRepo = new MySQLActoresRepository();
$estadoRepo = new MySQLEstadoTGRepository();
$opcionRepo = new MySQLOpcionGradoRepository();
$programaRepo = new MySQLProgramaAcademicoRepository();

$buscarTrabajo = new BuscarTrabajoGrado($trabajoRepo);
$trabajoGrado = $buscarTrabajo->ejecutar($_GET['id']);

if (!$trabajoGrado) {
    header('Location: trabajos-grado.php');
    exit;
}

// Obtener información adicional
$estado = $estadoRepo->buscarPorId($trabajoGrado->getIdEstadoActual());
$opcionGrado = $opcionRepo->buscarPorId($trabajoGrado->getIdOpcionGrado());
$programa = $programaRepo->buscarPorId($trabajoGrado->getIdProgramaAcademico());

// Obtener actores
$actores = $actoresRepo->buscarPorTrabajoGrado($trabajoGrado->getIdTrabajoGrado());

// Verificar si el usuario actual es actor de este trabajo
$usuarioEsActor = false;
$usuarioActor = null;
if ($personaId) {
    $usuarioActor = $actoresRepo->buscarPorPersonaYTrabajo($personaId, $trabajoGrado->getIdTrabajoGrado());
    $usuarioEsActor = $usuarioActor !== null;
}

// Obtener seguimientos
$listarSeguimientos = new ListarSeguimientos($seguimientoRepo);
$seguimientos = $listarSeguimientos->ejecutar($trabajoGrado->getIdTrabajoGrado());
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Trabajo de Grado</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/accessibility.css">
    <style>
        .trabajo-header {
            background: white;
            padding: 25px;
            border-radius: 8px;
            border: 1px solid #e5e5e5;
            margin-bottom: 25px;
        }

        .trabajo-header h1 {
            margin-bottom: 15px;
            color: #333;
        }

        .trabajo-meta {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .meta-item {
            display: flex;
            flex-direction: column;
        }

        .meta-label {
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
            text-transform: uppercase;
            font-weight: 600;
        }

        .meta-value {
            font-size: 14px;
            color: #333;
        }

        .seguimiento-section {
            background: white;
            padding: 25px;
            border-radius: 8px;
            border: 1px solid #e5e5e5;
            margin-bottom: 25px;
        }

        .seguimiento-section h2 {
            margin-bottom: 20px;
            color: #333;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 8px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #ddd;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 30px;
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            border-left: 3px solid #3a6ea5;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -37px;
            top: 20px;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: #3a6ea5;
            border: 3px solid white;
            box-shadow: 0 0 0 2px #ddd;
        }

        .timeline-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 10px;
        }

        .timeline-accion {
            font-weight: 600;
            color: #3a6ea5;
            font-size: 16px;
        }

        .timeline-fecha {
            font-size: 12px;
            color: #999;
        }

        .timeline-persona {
            font-size: 13px;
            color: #666;
            margin-bottom: 10px;
        }

        .timeline-estado {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            margin: 5px 5px 5px 0;
        }

        .timeline-resumen {
            margin-top: 10px;
            color: #555;
            line-height: 1.6;
        }

        .timeline-documento {
            margin-top: 10px;
            padding: 10px;
            background: #e8f4f8;
            border-radius: 4px;
            font-size: 13px;
        }

        .actores-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 15px;
        }

        .actor-badge {
            padding: 8px 15px;
            background: #e8f4f8;
            border-radius: 20px;
            font-size: 13px;
            color: #333;
        }

        .actor-badge strong {
            color: #3a6ea5;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        .empty-state svg {
            width: 64px;
            height: 64px;
            margin-bottom: 15px;
            opacity: 0.5;
        }
    </style>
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
            <?php if ($usuario['rol'] === 'estudiante'): ?>
                <li><a href="nuevo-trabajo-grado.php">Nuevo Trabajo</a></li>
            <?php endif; ?>
            <li><a href="perfil.php">Mi Perfil</a></li>
            <li><a href="logout.php">Cerrar Sesión</a></li>
        </ul>
    </nav>

    <main class="content">
        <div class="trabajo-header">
            <h1><?= htmlspecialchars($trabajoGrado->getTituloTrabajo()) ?></h1>
            <span class="status status-<?= strtolower(str_replace(' ', '_', $estado->getNombreEstado())) ?>">
                <?= htmlspecialchars($estado->getNombreEstado()) ?>
            </span>

            <div class="trabajo-meta">
                <div class="meta-item">
                    <span class="meta-label">Programa Académico</span>
                    <span class="meta-value"><?= htmlspecialchars($programa->getNombrePrograma()) ?></span>
                </div>
                <div class="meta-item">
                    <span class="meta-label">Opción de Grado</span>
                    <span class="meta-value"><?= htmlspecialchars($opcionGrado->getNombreOpcionGrado()) ?></span>
                </div>
                <div class="meta-item">
                    <span class="meta-label">Fecha de Inicio</span>
                    <span class="meta-value"><?= $trabajoGrado->getFechaInicio() ?></span>
                </div>
                <div class="meta-item">
                    <span class="meta-label">Fecha Fin Estimada</span>
                    <span class="meta-value"><?= $trabajoGrado->getFechaFinEstima() ?? 'No definida' ?></span>
                </div>
            </div>

            <?php if ($trabajoGrado->getResumen()): ?>
                <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee;">
                    <span class="meta-label">Resumen</span>
                    <p style="margin-top: 10px; color: #555; line-height: 1.6;">
                        <?= nl2br(htmlspecialchars($trabajoGrado->getResumen())) ?>
                    </p>
                </div>
            <?php endif; ?>

            <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee;">
                <span class="meta-label">Actores del Proyecto</span>
                <div class="actores-list">
                    <?php foreach ($actores as $actorData): ?>
                        <div class="actor-badge">
                            <strong><?= htmlspecialchars($actorData['rol']) ?>:</strong>
                            <?= htmlspecialchars($actorData['persona']['nombres'] . ' ' . $actorData['persona']['apellidos']) ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="seguimiento-section">
            <h2>
                <span>Historial de Seguimiento</span>
                <?php if ($usuarioEsActor): ?>
                    <a href="nuevo-seguimiento.php?id=<?= $trabajoGrado->getIdTrabajoGrado() ?>" class="btn btn-primary">
                        Agregar Seguimiento
                    </a>
                <?php endif; ?>
            </h2>

            <?php if (empty($seguimientos)): ?>
                <div class="empty-state">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <p>No hay seguimientos registrados aún.</p>
                    <?php if ($usuarioEsActor): ?>
                        <a href="nuevo-seguimiento.php?id=<?= $trabajoGrado->getIdTrabajoGrado() ?>" class="btn btn-primary" style="margin-top: 15px;">
                            Agregar Primer Seguimiento
                        </a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="timeline">
                    <?php foreach ($seguimientos as $seguimientoData): ?>
                        <?php $seg = $seguimientoData['seguimiento']; ?>
                        <div class="timeline-item">
                            <div class="timeline-header">
                                <div>
                                    <div class="timeline-accion"><?= htmlspecialchars($seguimientoData['accion']) ?></div>
                                    <div class="timeline-persona">
                                        Por: <?= htmlspecialchars($seguimientoData['persona']) ?> 
                                        (<?= htmlspecialchars($seguimientoData['rol']) ?>)
                                    </div>
                                </div>
                                <div class="timeline-fecha">
                                    <?= date('d/m/Y H:i', strtotime($seg->getFechaRegistro())) ?>
                                </div>
                            </div>

                            <?php if ($seguimientoData['estado_anterior'] && $seguimientoData['estado_nuevo']): ?>
                                <div>
                                    <span class="timeline-estado" style="background: #fee2e2; color: #b91c1c;">
                                        <?= htmlspecialchars($seguimientoData['estado_anterior']) ?>
                                    </span>
                                    <span>→</span>
                                    <span class="timeline-estado" style="background: #e8f5e9; color: #166534;">
                                        <?= htmlspecialchars($seguimientoData['estado_nuevo']) ?>
                                    </span>
                                </div>
                            <?php endif; ?>

                            <?php if ($seg->getResumen()): ?>
                                <div class="timeline-resumen">
                                    <?= nl2br(htmlspecialchars($seg->getResumen())) ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($seg->getNombreDocumento()): ?>
                                <div class="timeline-documento">
                                    <strong>📄 Documento:</strong> <?= htmlspecialchars($seg->getNombreDocumento()) ?>
                                    <?php if ($seg->getTipoDocumento()): ?>
                                        <span style="color: #999;">(<?= htmlspecialchars($seg->getTipoDocumento()) ?>)</span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($seg->getNumeroOficio()): ?>
                                <div style="margin-top: 10px; font-size: 13px; color: #666;">
                                    <strong>Oficio:</strong> <?= htmlspecialchars($seg->getNumeroOficio()) ?>
                                    <?php if ($seg->getFechaOficio()): ?>
                                        - <?= date('d/m/Y', strtotime($seg->getFechaOficio())) ?>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($seg->getCalificacion() !== null): ?>
                                <div style="margin-top: 10px; font-size: 14px; font-weight: 600; color: #166534;">
                                    <strong>Calificación:</strong> <?= number_format($seg->getCalificacion(), 2) ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($seg->getDistincion()): ?>
                                <div style="margin-top: 10px; font-size: 14px; font-weight: 600; color: #b45309;">
                                    <strong>Distinción:</strong> <?= htmlspecialchars($seg->getDistincion()) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>
<script src="js/accessibility.js"></script>
</body>
</html>

