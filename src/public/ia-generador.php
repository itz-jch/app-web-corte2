<?php
session_start();
require_once __DIR__ . '/../../vendor/autoload.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

use Infrastructure\AI\GeminiClient;

$usuario = $_SESSION['usuario'];
$ideas = null;
$error = '';
$loading = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $programa = $_POST['programa'] ?? '';
    $areaInteres = $_POST['area_interes'] ?? '';

    if ($programa) {
        try {
            $config = require __DIR__ . '/../../config/ai.php';
            $gemini = new GeminiClient($config['gemini']['api_key']);

            $resultado = $gemini->generarIdeasProyecto($programa, $areaInteres);

            if ($resultado['success']) {
                $text = $resultado['text'];

                // Limpiar el texto para extraer solo el JSON
                $text = trim($text);

                // Buscar el JSON en el texto
                if (preg_match('/\{[\s\S]*"proyectos"[\s\S]*\}/m', $text, $matches)) {
                    $jsonData = json_decode($matches[0], true);
                    if ($jsonData && isset($jsonData['proyectos'])) {
                        $ideas = $jsonData;
                    } else {
                        // Si no se puede parsear el JSON, mostrar como texto
                        $ideas = ['texto' => $text];
                    }
                } else {
                    // Si no hay JSON, mostrar como texto
                    $ideas = ['texto' => $text];
                }
            } else {
                $error = $resultado['message'];
            }
        } catch (Exception $e) {
            $error = 'Error inesperado: ' . $e->getMessage();
        }
    } else {
        $error = 'Por favor selecciona un programa académico';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generador de Ideas IA</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/accessibility.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            background-color: #fafafa;
        }

        h1,
        p{
            color: #dddddd;
        }

        .ai-header {
            background: #2f3e46;
            color: white;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .ai-header h1 {
            margin: 0 0 10px 0;
            font-size: 28px;
        }

        .ai-header p {
            margin: 0;
            opacity: 0.9;
        }

        .idea-card {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .idea-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .idea-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 12px;
            color: #667eea;
        }

        .idea-description {
            color: #555;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .idea-meta {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 15px;
        }

        .meta-tag {
            background: #f0f0f0;
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 13px;
            color: #555;
            font-weight: 500;
        }

        .complexity-basico { background: #d4edda; color: #155724; }
        .complexity-intermedio { background: #fff3cd; color: #856404; }
        .complexity-avanzado { background: #f8d7da; color: #721c24; }

        .loading-spinner {
            text-align: center;
            padding: 50px;
            background: white;
            border-radius: 10px;
            margin-top: 20px;
        }

        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .use-idea-btn {
            background: #2f3e46;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: opacity 0.2s;
        }

        .use-idea-btn:hover {
            opacity: 0.9;
        }

        .form-container {
            background: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }

        select, input {
            width: 100%;
            padding: 12px;
            border-radius: 6px;
            border: 1px solid #ddd;
            font-size: 14px;
            transition: border-color 0.2s;
        }

        select:focus, input:focus {
            outline: none;
            border-color: #667eea;
        }

        .btn-primary {
            background: #2f3e46;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: opacity 0.2s;
        }

        .btn-primary:hover {
            opacity: 0.9;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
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
            <li><a href="ia-generador.php" class="active">Generador IA</a></li>
            <li><a href="ia-mejorar.php">Mejorar con IA</a></li>
            <li><a href="perfil.php">Mi Perfil</a></li>
            <li><a href="logout.php">Cerrar Sesión</a></li>
        </ul>
    </nav>

    <main class="content">
        <div class="ai-header">
            <h1>Generador de Ideas de Proyectos con IA</h1>
            <p>Deja que la inteligencia artificial te inspire con ideas innovadoras</p>
        </div>

        <div class="form-container">
            <h2>Cuéntanos sobre ti</h2>

            <?php if ($error): ?>
                <div class="error">⚠️ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="" id="generatorForm">
                <div class="form-group">
                    <label for="programa">Programa Académico:</label>
                    <select id="programa" name="programa" required>
                        <option value="">Selecciona tu programa</option>
                        <option value="Ingeniería de Sistemas" <?= (isset($_POST['programa']) && $_POST['programa'] === 'Ingeniería de Sistemas') ? 'selected' : '' ?>>
                            Ingeniería de Sistemas
                        </option>
                        <option value="Diseño Gráfico" <?= (isset($_POST['programa']) && $_POST['programa'] === 'Diseño Gráfico') ? 'selected' : '' ?>>
                            Diseño Gráfico
                        </option>
                        <option value="Tecnología en Desarrollo de Software" <?= (isset($_POST['programa']) && $_POST['programa'] === 'Tecnología en Desarrollo de Software') ? 'selected' : '' ?>>
                            Tecnología en Desarrollo de Software
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="area_interes">Área de Interés (opcional):</label>
                    <input type="text" id="area_interes" name="area_interes"
                           value="<?= htmlspecialchars($_POST['area_interes'] ?? '') ?>"
                           placeholder="Ej: Inteligencia Artificial, IoT, Blockchain, Desarrollo Web, etc.">
                </div>

                <button type="submit" class="btn-primary">Generar Ideas con IA</button>
            </form>
        </div>

        <?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$ideas && !$error): ?>
            <div class="loading-spinner">
                <div class="spinner"></div>
                <p><strong>Pensando ideas personalizadas...</strong></p>
                <p style="color: #666; font-size: 14px;">Esto puede tomar unos segundos</p>
            </div>
        <?php endif; ?>

        <?php if ($ideas): ?>
            <div style="margin-top: 40px;">
                <div class="success-message">
                    ¡Ideas generadas exitosamente! Revisa las propuestas a continuación.
                </div>

                <h2>Ideas Generadas por IA</h2>

                <?php if (isset($ideas['proyectos'])): ?>
                    <?php foreach ($ideas['proyectos'] as $index => $proyecto): ?>
                        <div class="idea-card">
                            <div class="idea-title">
                                <?= ($index + 1) ?>. <?= htmlspecialchars($proyecto['titulo'] ?? 'Proyecto ' . ($index + 1)) ?>
                            </div>
                            <div class="idea-description">
                                <?= nl2br(htmlspecialchars($proyecto['descripcion'] ?? '')) ?>
                            </div>
                            <div class="idea-meta">
                                <?php if (isset($proyecto['complejidad'])): ?>
                                    <span class="meta-tag complexity-<?= strtolower($proyecto['complejidad']) ?>">
                                        📊 <?= htmlspecialchars($proyecto['complejidad']) ?>
                                    </span>
                                <?php endif; ?>

                                <?php if (isset($proyecto['tecnologias']) && is_array($proyecto['tecnologias'])): ?>
                                    <?php foreach ($proyecto['tecnologias'] as $tech): ?>
                                        <span class="meta-tag">🔧 <?= htmlspecialchars($tech) ?></span>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                            <button class="use-idea-btn" onclick="usarIdea(<?= $index ?>)">
                                Usar esta idea →
                            </button>
                        </div>
                    <?php endforeach; ?>
                <?php elseif (isset($ideas['texto'])): ?>
                    <div class="idea-card">
                        <div class="idea-description">
                            <?= nl2br(htmlspecialchars($ideas['texto'])) ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>
</div>

<script>
    const ideasData = <?= json_encode($ideas ?? []) ?>;

    function usarIdea(index) {
        if (ideasData.proyectos && ideasData.proyectos[index]) {
            const idea = ideasData.proyectos[index];

            // Guardar en sessionStorage (más confiable que localStorage)
            sessionStorage.setItem('idea_seleccionada', JSON.stringify(idea));

            // Redirigir
            window.location.href = 'nuevo-proyecto.php?from_ia=1';
        } else {
            alert('Error al cargar la idea. Por favor, intenta de nuevo.');
        }
    }

    // Mostrar spinner mientras se procesa
    document.getElementById('generatorForm')?.addEventListener('submit', function() {
        const button = this.querySelector('button[type="submit"]');
        button.disabled = true;
        button.textContent = 'Pensando...';
    });
</script>
<script src="js/accessibility.js"></script>
</body>
</html>