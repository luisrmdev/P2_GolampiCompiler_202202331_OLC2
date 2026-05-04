<?php

namespace Compiler;

class Symbol
{
    public string $name;
    public string $type; // int32, float32, bool, string, rune
    public int $size;    // Bytes required in stack (e.g. 8 bytes for x-registers or stack alignment)
    public int $offset;  // Offset from Frame Pointer (sp / x29 negative)
    public int $line;
    public int $column;
    public string $value; // Final value or "—"
    public ?array $arrayValues = null;
    
    public function __construct(string $name, string $type, int $size, int $offset, int $line = 0, int $column = 0, string $value = "—")
    {
        $this->name = $name;
        $this->type = $type;
        $this->size = $size;
        $this->offset = $offset;
        $this->line = $line;
        $this->column = $column;
        $this->value = $value;
    }
}
