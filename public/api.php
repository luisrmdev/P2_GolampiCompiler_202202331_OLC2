<?php
// Reportar el contenido como JSON
header('Content-Type: application/json');
require_once __DIR__ . '/../vendor/autoload.php';

use Antlr\Antlr4\Runtime\CommonTokenStream;
use Antlr\Antlr4\Runtime\InputStream;
use Compiler\GolampiCompilerVisitor;

// Leer los datos que vienen por el cuerpo de la petición
$datosEntrada = json_decode(file_get_contents('php://input'), true);
$codigo = $datosEntrada['code'] ?? '';

if (empty($codigo)) {
    echo json_encode(['success' => false, 'error' => 'No se recibió código']);
    exit;
}

// 1. Análisis con ANTLR
$inputStream = InputStream::fromString($codigo);
$lexer = new \GolampiLexer($inputStream);
$errorListener = new \Compiler\GolampiErrorListener();
$lexer->removeErrorListeners();
$lexer->addErrorListener($errorListener);

$tokens = new CommonTokenStream($lexer);
$parser = new \GolampiParser($tokens);
$parser->removeErrorListeners();
$parser->addErrorListener($errorListener);

$arbol = $parser->program();

// 2. Compilación con el Visitor
$visitor = new GolampiCompilerVisitor();
// Pasar los errores que detectó el parser al visitor para el reporte
foreach ($errorListener->obtenerErrores() as $err) {
    $visitor->agregarErrorExterno($err['type'], $err['desc'], $err['line'], $err['col']);
}
$visitor->visit($arbol);

// 3. Crear los reportes requeridos
file_put_contents('symbol_table.html', $visitor->generarHTMLTablaSimbolos());
file_put_contents('errors.html', $visitor->generarHTMLReporteErrores());

// 4. Crear archivos para ARM64
$ensamblador = $visitor->obtenerSalida();
$baseArchivo = 'web_input';
file_put_contents("$baseArchivo.s", $ensamblador);

// Ensamblar y Ligar (herramientas de ARM64)
exec("aarch64-linux-gnu-as $baseArchivo.s -o $baseArchivo.o 2>&1", $salidaAs, $retAs);
exec("aarch64-linux-gnu-ld $baseArchivo.o -o $baseArchivo.bin 2>&1", $salidaLd, $retLd);

$salidaEjecucion = "";
if ($retAs === 0 && $retLd === 0) {
    // Ejecutar con QEMU
    $salidaEjecucion = shell_exec("qemu-aarch64 ./$baseArchivo.bin 2>&1");
    $salidaEjecucion .= "\n--- Fin de Ejecución ---";
} else {
    $salidaEjecucion = "Error al ensamblar o ligar:\n" . implode("\n", array_merge($salidaAs, $salidaLd));
}

// Responder al cliente
echo json_encode([
    'success' => strpos($salidaEjecucion, '--- Fin de Ejecución ---') !== false,
    'asm' => $ensamblador,
    'execution' => $salidaEjecucion,
    'error' => $salidaEjecucion
]);
