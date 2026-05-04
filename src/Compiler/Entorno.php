<?php

namespace Compiler;

class Entorno
{
    private ?Entorno $padre;
    /** @var array<string, Simbolo> */
    private array $simbolos = [];
    private int $desplazamientoActual = 16; // Empezar después de FP y LR (16 bytes)
    private string $nombreAmbito;

    public function __construct(?Entorno $padre = null, string $nombreAmbito = "bloque")
    {
        $this->padre = $padre;
        $this->nombreAmbito = $nombreAmbito;
        // Si es un bloque interno, heredar desplazamiento del padre
        if ($padre && $nombreAmbito === "bloque") {
            $this->desplazamientoActual = $padre->obtenerDesplazamientoActual();
        } else {
            $this->desplazamientoActual = 16;
        }
    }

    public function declararVariable(string $nombre, string $tipo, int $tamano, int $linea = 0, int $columna = 0, string $valor = "—"): Simbolo
    {
        $sim = new Simbolo($nombre, $tipo, $tamano, $this->desplazamientoActual, $linea, $columna, $valor);
        $this->simbolos[$nombre] = $sim;
        $this->desplazamientoActual += 8; // Siempre 8 bytes para simplificar (AArch64 x-registers)
        return $sim;
    }

    public function declararFuncion(string $nombre, string $tipo, int $linea = 0, int $columna = 0): Simbolo
    {
        $sim = new Simbolo($nombre, $tipo, 0, 0, $linea, $columna, "—");
        $this->simbolos[$nombre] = $sim;
        return $sim;
    }

    public function obtenerNombreAmbito(): string { return $this->nombreAmbito; }
    public function existeEnAmbitoActual(string $nombre): bool { return array_key_exists($nombre, $this->simbolos); }

    public function obtenerSimbolo(string $nombre): ?Simbolo
    {
        if (array_key_exists($nombre, $this->simbolos)) return $this->simbolos[$nombre];
        if ($this->padre !== null) return $this->padre->obtenerSimbolo($nombre);
        return null;
    }

    public function obtenerTodosLosSimbolos(): array { return $this->simbolos; }
    public function obtenerPadre(): ?Entorno { return $this->padre; }
    public function obtenerDesplazamientoActual(): int { return $this->desplazamientoActual; }

    public function obtenerTamanoPila(): int
    {
        // Redondear a 16 bytes para alineación AArch64
        return (int)ceil($this->desplazamientoActual / 16) * 16;
    }
}
