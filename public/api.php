<?php
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$code = $input['code'] ?? '';

if (empty($code)) {
    echo json_encode(['success' => false, 'error' => 'Código vacío']);
    exit;
}

// Guardar en un archivo temporal para compilar
$tmpFile = 'web_input.gol';
file_put_contents($tmpFile, $code);

// Ejecutar compile.php y capturar salida
// Redirigimos stderr a stdout para capturar errores de PHP/ANTLR
$cmd = "php ../compile.php $tmpFile 2>&1";
$output = shell_exec($cmd);

// Leer los archivos generados
$asmFile = 'web_input.s';
$asm = file_exists($asmFile) ? file_get_contents($asmFile) : 'No se generó ensamblador.';

// Estructurar respuesta
echo json_encode([
    'success' => strpos($output, '--- Fin de Ejecución ---') !== false,
    'asm' => $asm,
    'execution' => $output,
    'error' => $output
]);
