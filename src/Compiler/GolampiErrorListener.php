<?php
namespace Compiler;

use Antlr\Antlr4\Runtime\Error\Listeners\BaseErrorListener;
use Antlr\Antlr4\Runtime\Recognizer;
use Antlr\Antlr4\Runtime\Error\Exceptions\RecognitionException;

class GolampiErrorListener extends BaseErrorListener
{
    private array $errores = [];

    public function syntaxError(
        Recognizer $recognizer,
        ?object $offendingSymbol,
        int $line,
        int $charPositionInLine,
        string $msg,
        ?RecognitionException $e
    ): void {
        $tipo = ($recognizer instanceof \GolampiLexer) ? "Léxico" : "Sintáctico";
        $this->errores[] = [
            'type' => $tipo,
            'desc' => $msg,
            'line' => $line,
            'col'  => $charPositionInLine
        ];
    }

    public function obtenerErrores(): array
    {
        return $this->errores;
    }
}
