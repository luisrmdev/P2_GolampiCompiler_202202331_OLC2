<?php
namespace Compiler;

use Antlr\Antlr4\Runtime\Error\Listeners\BaseErrorListener;
use Antlr\Antlr4\Runtime\Recognizer;
use Antlr\Antlr4\Runtime\Error\Exceptions\RecognitionException;

class GolampiErrorListener extends BaseErrorListener
{
    private array $errors = [];

    public function syntaxError(
        Recognizer $recognizer,
        ?object $offendingSymbol,
        int $line,
        int $charPositionInLine,
        string $msg,
        ?RecognitionException $e
    ): void {
        $type = ($recognizer instanceof \GolampiLexer) ? "Léxico" : "Sintáctico";
        $this->errors[] = [
            'type' => $type,
            'desc' => $msg,
            'line' => $line,
            'col'  => $charPositionInLine
        ];
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
