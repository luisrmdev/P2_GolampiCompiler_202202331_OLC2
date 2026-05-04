<?php

namespace Compiler;

class Environment
{
    private ?Environment $parent;
    /** @var array<string, Symbol> */
    private array $variables = [];
    private int $currentOffset = 0; // Current negative offset for this frame pointer
    private string $scopeName;

    public function __construct(?Environment $parent = null, string $scopeName = "bloque")
    {
        $this->parent = $parent;
        $this->scopeName = $scopeName;
        // If we are descending into a block not bound to a new function,
        // we might inherit the frame base from parent. For a compiler, it's safer
        // to manage offsets per FUNCTION frame. We'll track it from the top-level
        // of a function environment.
        $this->currentOffset = $parent ? $parent->getCurrentOffset() : 0;
    }

    public function setVariable(string $name, string $type, int $size, int $line = 0, int $column = 0, string $value = "—"): Symbol
    {
        // Align to 8 bytes in stack typical for AArch64 simple implementation
        $this->currentOffset -= 8; 
        
        $sym = new Symbol($name, $type, $size, $this->currentOffset, $line, $column, $value);
        $this->variables[$name] = $sym;
        return $sym;
    }

    public function setFunction(string $name, string $type, int $line = 0, int $column = 0): Symbol
    {
        // Las funciones no ocupan espacio en la pila del ámbito donde se declaran
        $sym = new Symbol($name, $type, 0, 0, $line, $column, "—");
        $this->variables[$name] = $sym;
        return $sym;
    }

    public function getScopeName(): string
    {
        return $this->scopeName;
    }

    public function existsInCurrentScope(string $name): bool
    {
        return array_key_exists($name, $this->variables);
    }

    public function getVariable(string $name): ?Symbol
    {
        if (array_key_exists($name, $this->variables)) {
            return $this->variables[$name];
        }

        if ($this->parent !== null) {
            return $this->parent->getVariable($name);
        }

        return null;
    }

    public function getAllSymbols(): array
    {
        return $this->variables;
    }

    public function getParent(): ?Environment
    {
        return $this->parent;
    }

    public function getCurrentOffset(): int
    {
        return $this->currentOffset;
    }

    public function getLocalFrameSize(): int
    {
        // Total bytes used in this environment strictly, often we round to 16-byte boundaries (AArch64 stack req):
        $used = abs($this->currentOffset);
        return ceil($used / 16) * 16;
    }
}
