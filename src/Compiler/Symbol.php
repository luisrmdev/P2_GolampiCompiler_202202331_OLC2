<?php

namespace Compiler;

class Symbol
{
    public string $name;
    public string $type; // int32, float32, bool, string, rune
    public int $size;    // Bytes required in stack (e.g. 8 bytes for x-registers or stack alignment)
    public int $offset;  // Offset from Frame Pointer (sp / x29 negative)
    
    public function __construct(string $name, string $type, int $size, int $offset)
    {
        $this->name = $name;
        $this->type = $type;
        $this->size = $size;
        $this->offset = $offset;
    }
}
