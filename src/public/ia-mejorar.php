<?php
session_start();
require_once __DIR__ . '/../../vendor/autoload.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

use Infrastructure\AI\GeminiClient;
use Infrastructure\Repositories\MySQLProyectoRepository;

$usuario = $_SESSION['usuario'];
$mejorado = null;
$error = '';
$proyectoActual = null;

$repository = new MySQLProyectoRepository();
$misProyectos = $repository->listarPorEstudiante($usuario['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';
    $titulo = $_POST['titulo'] ?? '';
    $descripcion = $_POST['descripcion'] ?? '';
    $proyectoId = $_POST['proyecto_id'] ?? '';

    $config = require __DIR__ . '/../../config/ai.php';
    $gemini = new GeminiClient($config['gemini']['api_key']);

    if ($accion === 'mejorar' && $titulo && $descripcion) {
        $resultado = $gemini->mejorarDescripcion($titulo, $descripcion);

        if ($resultado['success']) {
            $mejorado = [
                'tipo' => 'descripcion',
                'original' => $descripcion,
                'mejorado' => $resultado['text']
            ];
        } else {
            $error = $resultado['message'];
        }
    } elseif ($accion === 'objetivos' && $titulo && $descripcion) {
        $resultado = $gemini->generarObjetivos($titulo, $descripcion);

        if ($resultado['success']) {
            $mejorado = [
                'tipo' => 'objetivos',
                'contenido' => $resultado['text']
            ];
        } else {
            $error = $resultado['message'];
        }
    } elseif ($accion === 'analizar' && $titulo && $descripcion) {
        $programa = $_SESSION['usuario']['rol'] === 'estudiante' ? 'Ingeniería' : 'General';
        $resultado = $gemini->analizarViabilidad($titulo, $descripcion, $programa);

        if ($resultado['success']) {
            $mejorado = [
                'tipo' => 'analisis',
                'contenido' => $resultado['text']
            ];
        } else {
            $error = $resultado['message'];
        }
    }

    if ($proyectoId) {
        $proyectoActual = $repository->buscarPorId((int)$proyectoId);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mejorar Proyecto con IA</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <style>
        .ai-tools {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin: 30px 0;
        }

        .ai-tool-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid #e0e0e0;
        }

        .ai-tool-card:hover {
            border-color: #667eea;
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.2);
        }

        .ai-tool-card.active {
            border-color: #667eea;
            background: #f0f4ff;
        }

        .tool-icon {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .result-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            margin-top: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .comparison {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 20px;
        }

        .comparison-side {
            padding: 20px;
            border-radius: 8px;
            border: 2px solid #e0e0e0;
        }

        .comparison-side h3 {
            margin-bottom: 15px;
            color: #667eea;
        }

        @media (max-width: 768px) {
            .comparison {
                grid-template-columns: 1fr;
            }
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
            <li><a href="nuevo-proyecto.php">Nuevo Proyecto</a></li>
            <li><a href="ia-generador.php">Generador IA</a></li>
            <li><a href="ia-mejorar.php" class="active">Mejorar con IA</a></li>
            <li><a href="perfil.php">Mi Perfil</a></li>
            <li><a href="logout.php">Cerrar Sesión</a></li>
        </ul>
    </nav>

    <main class="content">
        <header class="header">
            <h1>Mejorar Proyecto con IA</h1>
        </header>

        <div class="form-container">
            <h2>Selecciona qué quieres hacer</h2>

            <div class="ai-tools">
                <div class="ai-tool-card" onclick="selectTool('mejorar')">
                    <div class="tool-icon"></div>
                    <h3>Mejorar Descripción</h3>
                    <p>Optimiza tu descripción</p>
                </div>

                <div class="ai-tool-card" onclick="selectTool('objetivos')">
                    <div class="tool-icon"></div>
                    <h3>Generar Objetivos</h3>
                    <p>Objetivos SMART</p>
                </div>

                <div class="ai-tool-card" onclick="selectTool('analizar')">
                    <div class="tool-icon"></div>
                    <h3>Analizar Viabilidad</h3>
                    <p>Evalúa tu proyecto</p>
                </div>
            </div>

            <?php if ($error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="" id="iaForm">
                <input type="hidden" name="accion" id="accion" value="mejorar">

                <div class="form-group">
                    <label for="proyecto_id">Seleccionar Proyecto Existente (opcional):</label>
                    <select id="proyecto_id" name="proyecto_id" onchange="cargarProyecto()">
                        <option value="">-- O escribe manualmente abajo --</option>
                        <?php foreach ($misProyectos as $item): ?>
                            <?php $p = $item['proyecto']; ?>
                            <option value="<?= $p->getId() ?>"
                                    data-titulo="<?= htmlspecialchars($p->getTitulo()) ?>"
                                    data-descripcion="<?= htmlspecialchars($p->getDescripcion()) ?>">
                                <?= htmlspecialchars($p->getTitulo()) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="titulo">Título del Proyecto:</label>
                    <input type="text" id="titulo" name="titulo" required>
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción Actual:</label>
                    <textarea id="descripcion" name="descripcion" rows="5" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                     Aplicar IA
                </button>
            </form>
        </div>

        <?php if ($mejorado): ?>
            <div class="result-box">
                <?php if ($mejorado['tipo'] === 'descripcion'): ?>
                    <h2> Resultado de la Mejora</h2>
                    <div class="comparison">
                        <div class="comparison-side">
                            <h3>Original</h3>
                            <p><?= nl2br(htmlspecialchars($mejorado['original'])) ?></p>
                        </div>
                        <div class="comparison-side" style="border-color: #667eea;">
                            <h3> Mejorado por IA</h3>
                            <p><?= nl2br(htmlspecialchars($mejorado['mejorado'])) ?></p>
                        </div>
                    </div>
                    <button class="btn btn-primary" style="margin-top: 20px;"
                            onclick="copiarTexto('<?= addslashes($mejorado['mejorado']) ?>')">
                        Copiar Texto Mejorado
                    </button>
                <?php else: ?>
                    <h2><?= $mejorado['tipo'] === 'objetivos' ? ' Objetivos Generados' : ' Análisis de Viabilidad' ?></h2>
                    <div style="background: #f9f9f9; padding: 20px; border-radius: 8px; margin-top: 20px;">
                        <p style="white-space: pre-wrap;"><?= htmlspecialchars($mejorado['contenido']) ?></p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>
</div>

<script>
    function selectTool(tool) {
        document.querySelectorAll('.ai-tool-card').forEach(card => {
            card.classList.remove('active');
        });
        event.currentTarget.classList.add('active');
        document.getElementById('accion').value = tool;
    }

    function cargarProyecto() {
        const select = document.getElementById('proyecto_id');
        const option = select.options[select.selectedIndex];

        if (option.value) {
            document.getElementById('titulo').value = option.dataset.titulo || '';
            document.getElementById('descripcion').value = option.dataset.descripcion || '';
        }
    }

    function copiarTexto(texto) {
        navigator.clipboard.writeText(texto).then(() => {
            alert('Texto copiado al portapapeles');
        });
    }
</script>
</body>
</html>