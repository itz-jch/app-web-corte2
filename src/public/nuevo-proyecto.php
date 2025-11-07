<?php
session_start();
require_once __DIR__ . '/../../vendor/autoload.php';

if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'estudiante') {
    header('Location: dashboard.php');
    exit;
}

$usuario = $_SESSION['usuario'];

use Application\UseCases\Proyecto\CrearProyecto;
use Infrastructure\Repositories\MySQLProyectoRepository;
use Infrastructure\Repositories\MySQLUsuarioRepository;

$error = '';
$success = '';
$fromIA = isset($_GET['from_ia']);

$usuarioRepo = new MySQLUsuarioRepository();
$docentes = $usuarioRepo->listarPorRol('docente');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $docenteId = $_POST['docente_id'] ?? null;
    $fechaInicio = $_POST['fecha_inicio'] ?? null;

    $repository = new MySQLProyectoRepository();
    $crearProyecto = new CrearProyecto($repository);

    $resultado = $crearProyecto->ejecutar(
        $titulo,
        $descripcion,
        $usuario['id'],
        $docenteId ? (int)$docenteId : null,
        $fechaInicio
    );

    if ($resultado['success']) {
        $success = $resultado['message'];
        header('refresh:2;url=proyectos.php');
    } else {
        $error = $resultado['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Proyecto</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/accessibility.css">
    <style>
        .ia-suggestion {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: none;
        }

        .ia-suggestion.show {
            display: block;
            animation: slideDown 0.5s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .ia-suggestion h3 {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .ia-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .btn-ai {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid white;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-ai:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .ai-helper {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #667eea;
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            transition: all 0.3s;
            z-index: 1000;
        }

        .ai-helper:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
        }

        .ai-tooltip {
            position: absolute;
            bottom: 70px;
            right: 0;
            background: white;
            color: #333;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            width: 250px;
            display: none;
        }

        .ai-tooltip.show {
            display: block;
            animation: fadeIn 0.3s;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .ai-tooltip button {
            width: 100%;
            margin-top: 10px;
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
            <li><a href="proyectos.php">Mis Proyectos</a></li>
            <li><a href="nuevo-proyecto.php" class="active">Nuevo Proyecto</a></li>
            <li><a href="ia-generador.php">Generador IA</a></li>
            <li><a href="ia-mejorar.php">Mejorar con IA</a></li>
            <li><a href="perfil.php">Mi Perfil</a></li>
            <li><a href="logout.php">Cerrar Sesión</a></li>
        </ul>
    </nav>

    <main class="content">
        <header class="header">
            <h1>Crear Nuevo Proyecto</h1>
            <a href="ia-generador.php" class="btn btn-primary">Generar Ideas con IA</a>
        </header>

        <div id="iaSuggestion" class="ia-suggestion <?= $fromIA ? 'show' : '' ?>">
            <h3>
                <span></span>
                <span>Idea Seleccionada de IA</span>
            </h3>
            <p id="iaSuggestionText">Cargando sugerencia...</p>
            <div class="ia-actions">
                <button class="btn-ai" onclick="usarSugerencia()">Usar esta idea</button>
                <button class="btn-ai" onclick="cerrarSugerencia()">Descartar</button>
            </div>
        </div>

        <div class="form-container">
            <?php if ($error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="POST" action="" id="proyectoForm">
                <div class="form-group">
                    <label for="titulo">Título del Proyecto:</label>
                    <input type="text" id="titulo" name="titulo" required>
                    <small style="color: #666;">Tip: Haz clic en el botón de IA para obtener sugerencias</small>
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción:</label>
                    <textarea id="descripcion" name="descripcion" rows="5" required></textarea>
                    <small style="color: #666;">Describe tu proyecto. Usa IA para mejorarlo después</small>
                </div>

                <div class="form-group">
                    <label for="docente_id">Docente Director (opcional):</label>
                    <select id="docente_id" name="docente_id">
                        <option value="">Sin asignar</option>
                        <?php foreach ($docentes as $docente): ?>
                            <option value="<?= $docente->getId() ?>">
                                <?= htmlspecialchars($docente->getNombre()) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="fecha_inicio">Fecha de Inicio:</label>
                    <input type="date" id="fecha_inicio" name="fecha_inicio">
                </div>

                <button type="submit" class="btn btn-primary">Crear Proyecto</button>
                <a href="proyectos.php" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </main>
</div>

<div class="ai-helper" onclick="toggleAITooltip()">
    🤖
</div>

<div class="ai-tooltip" id="aiTooltip">
    <h4 style="margin-bottom: 10px;">Asistente IA</h4>
    <p style="font-size: 14px; color: #666;">¿Necesitas ayuda con tu proyecto?</p>
    <button class="btn btn-sm btn-primary" onclick="window.location.href='ia-generador.php'">
        Generar Ideas
    </button>
    <button class="btn btn-sm btn-secondary" onclick="mejorarConIA()">
        Mejorar Descripción
    </button>
</div>

<script>
    window.onload = function() {
        const ideaStr = localStorage.getItem('idea_seleccionada');
        if (ideaStr && <?= $fromIA ? 'true' : 'false' ?>) {
            try {
                const idea = JSON.parse(ideaStr);
                document.getElementById('iaSuggestionText').innerHTML =
                    `<strong>${idea.titulo || ''}</strong><br>${idea.descripcion || ''}`;

                window.ideaTemp = idea;
            } catch (e) {
                console.error('Error al cargar idea:', e);
            }
        }
    };

    function usarSugerencia() {
        if (window.ideaTemp) {
            document.getElementById('titulo').value = window.ideaTemp.titulo || '';
            document.getElementById('descripcion').value = window.ideaTemp.descripcion || '';
            cerrarSugerencia();

            localStorage.removeItem('idea_seleccionada');

            alert('Idea aplicada! Puedes editarla antes de guardar.');
        }
    }

    function cerrarSugerencia() {
        document.getElementById('iaSuggestion').classList.remove('show');
        localStorage.removeItem('idea_seleccionada');
    }

    function toggleAITooltip() {
        const tooltip = document.getElementById('aiTooltip');
        tooltip.classList.toggle('show');
    }

    function mejorarConIA() {
        const titulo = document.getElementById('titulo').value;
        const descripcion = document.getElementById('descripcion').value;

        if (!titulo || !descripcion) {
            alert('⚠️ Primero escribe un título y descripción');
            return;
        }

        localStorage.setItem('proyecto_temporal', JSON.stringify({titulo, descripcion}));
        window.location.href = 'ia-mejorar.php?from_nuevo=1';
    }

    document.addEventListener('click', function(event) {
        const tooltip = document.getElementById('aiTooltip');
        const helper = document.querySelector('.ai-helper');

        if (!helper.contains(event.target) && !tooltip.contains(event.target)) {
            tooltip.classList.remove('show');
        }
    });
</script>
<script src="js/accessibility.js"></script>
</body>
</html>