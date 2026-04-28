<?php

require_once __DIR__ . '/vendor/autoload.php';

use Antlr\Antlr4\Runtime\CommonTokenStream;
use Antlr\Antlr4\Runtime\InputStream;
use Compiler\GolampiCompilerVisitor;

if ($argc < 2) {
    die("Uso: php compile.php <archivo.gol>\n");
}

$inputFile = $argv[1];
if (!file_exists($inputFile)) {
    die("Error: El archivo $inputFile no existe.\n");
}

$code = file_get_contents($inputFile);

$input = InputStream::fromString($code);
$lexer = new GolampiLexer($input);
$tokens = new CommonTokenStream($lexer);
$parser = new GolampiParser($tokens);

// Obtener el AST (Program)
$tree = $parser->program();
echo $tree->toStringTree($parser->getRuleNames()) . "
";

// Compilar
$visitor = new GolampiCompilerVisitor();
$visitor->visit($tree);

// Generar Reportes (OBLIGATORIO Proyecto 2)
file_put_contents("symbol_table.html", $visitor->generateSymbolTableHTML());
file_put_contents("errors.html", $visitor->generateErrorReportHTML());

$asm = $visitor->getOutput();
$outputFile = str_replace(".gol", ".s", $inputFile);
file_put_contents($outputFile, $asm);

echo "Compilado a $outputFile exitosamente.\n";
echo "Reportes generados: symbol_table.html, errors.html\n";

$objectFile = str_replace(".gol", ".o", $inputFile);
$binFile = str_replace(".gol", ".bin", $inputFile);

// Ensamblar
exec("aarch64-linux-gnu-as $outputFile -o $objectFile", $outAs, $retAs);
if ($retAs !== 0) {
    die("Error ensamblando el archivo.\n");
}

// Ligar
exec("aarch64-linux-gnu-ld $objectFile -o $binFile", $outLd, $retLd);
if ($retLd !== 0) {
    die("Error ligando el archivo.\n");
}

echo "Binario generado: $binFile\n";
echo "Ejecutando QEMU...\n\n";

// Ejecutar
passthru("qemu-aarch64 ./$binFile");

echo "\n--- Fin de Ejecución ---\n";
