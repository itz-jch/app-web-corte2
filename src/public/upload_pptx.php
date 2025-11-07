<?php
header('Content-Type: application/json');
error_reporting(0);

// === CONFIGURACIÓN ===
$uploadDir = __DIR__ . '/uploads/';
$publicBase = '/uploads/'; // URL base para acceder desde el navegador

// Crear la carpeta si no existe
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

// === VALIDAR ARCHIVO ===
if (!isset($_FILES['file'])) {
    echo json_encode(['success' => false, 'message' => 'No file sent']);
    exit;
}

$file = $_FILES['file'];
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

if ($ext !== 'pptx' && $ext !== 'ppt') {
    echo json_encode(['success' => false, 'message' => 'Invalid file type']);
    exit;
}

// === GUARDAR EL ARCHIVO SUBIDO ===
$basename = uniqid('slides_') . '.' . $ext;
$dest = $uploadDir . $basename;

if (!move_uploaded_file($file['tmp_name'], $dest)) {
    echo json_encode(['success' => false, 'message' => 'Upload failed']);
    exit;
}

// === CONVERTIR PPTX → PDF ===
$soffice = trim(shell_exec('which soffice')); // Busca LibreOffice

if (!$soffice) {
    echo json_encode(['success' => false, 'message' => 'LibreOffice not found']);
    exit;
}

$pdfName = pathinfo($basename, PATHINFO_FILENAME) . '.pdf';
$pdfPath = $uploadDir . $pdfName;

$cmd = "$soffice --headless --convert-to pdf --outdir " . escapeshellarg($uploadDir) . " " . escapeshellarg($dest);
exec($cmd . " 2>&1", $output, $ret);

// === COMPROBAR RESULTADO ===
if ($ret !== 0 || !file_exists($pdfPath)) {
    echo json_encode([
        'success' => false,
        'message' => 'Conversion failed',
        'output' => $output
    ]);
    exit;
}

// === RESPUESTA EXITOSA ===
$pdfUrl = $publicBase . $pdfName;
echo json_encode([
    'success' => true,
    'type' => 'pdf',
    'url' => $pdfUrl
]);
exit;
?>
