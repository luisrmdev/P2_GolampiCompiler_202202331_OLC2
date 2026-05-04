<?php

namespace Compiler;

class Simbolo
{
    public string $nombre;
    public string $tipo;    // int32, float32, bool, string, rune
    public int $tamano;     // Bytes requeridos en pila
    public int $desplazamiento; // Offset desde el puntero de marco (x29)
    public int $linea;
    public int $columna;
    public string $valor;    // Valor final o "—"
    public ?array $valoresArreglo = null;
    
    public function __construct(string $nombre, string $tipo, int $tamano, int $desplazamiento, int $linea = 0, int $columna = 0, string $valor = "—")
    {
        $this->nombre = $nombre;
        $this->tipo = $tipo;
        $this->tamano = $tamano;
        $this->desplazamiento = $desplazamiento;
        $this->linea = $linea;
        $this->columna = $columna;
        $this->valor = $valor;
    }
}
