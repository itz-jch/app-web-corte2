<?php
echo "<h2>Diagnóstico del Sistema</h2>";

$base = __DIR__ . '/src/';

$archivos = [
    'Domain/Entities/Usuario.php',
    'Domain/Repositories/UsuarioRepositoryInterface.php',
    'Application/UseCases/Usuario/AutenticarUsuario.php',
    'Infrastructure/Database/MySQLConnection.php',
    'Infrastructure/Repositories/MySQLUsuarioRepository.php'
];

foreach ($archivos as $archivo) {
    $path = $base . $archivo;
    if (file_exists($path)) {
        echo "$archivo - EXISTE<br>";
    } else {
        echo "$archivo - NO EXISTE<br>";
    }
}

echo "<hr>";
echo "Directorio actual: " . __DIR__;