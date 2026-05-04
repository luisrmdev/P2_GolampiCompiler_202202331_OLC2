# MANUAL TÉCNICO

Este documento detalla el diseño de clases y el flujo de procesamiento interno del compilador Golampi, diseñado para traducir código fuente a instrucciones de bajo nivel para ARM64.

## 1. ARQUITECTURA Y ESTRUCTURA DE ARCHIVOS

El sistema opera bajo un patrón de pipeline secuencial donde cada etapa transforma la representación del código fuente hasta llegar al binario ejecutable.

### 1.1 Árbol de Directorios

```text
/Proyecto2
├── src/                        # Núcleo del compilador
│   ├── Compiler/               # Lógica de traducción y semántica
│   │   ├── Environment.php     # Tabla de simbolo
│   │   ├── Symbol.php          # Estructura del símbolo
│   │   ├── GolampiCompilerVisitor.php # Generador de código ARM64
│   │   └── GolampiErrorListener.php   # Captura de errores
│   ├── Golampi.g4              # Grramatica antlr4
│   ├── GolampiLexer.php        # Lexer generado
│   └── GolampiParser.php       # Parser generado
├── public/                     # Interfaz web
│   ├── index.html              # Frontend IDE
│   └── api.php                 # Controlador de la API
├── compile.php                 # Orquestador de compilación CLI
└── composer.json
```

### 1.2 Funciones Técnicas

- **Golampi.g4**: Define las reglas léxicas y sintácticas. Resuelve la ambigüedad del operador \* mediante el orden de las reglas y maneja las tres formas del ciclo for mediante alternativas etiquetadas.
- **GolampiCompilerVisitor.php**: Implementa el patrón Visitor. Se encarga de la primera pasada de funciones, cálculo de stack frames, gestión del heap para arreglos y emisión de instrucciones ARM64.
- **Environment.php**: Implementa una tabla de símbolos basada en una pila de ámbitos. Permite el shadowing de variables y la búsqueda recursiva hacia el ámbito global.

---

## 2. DIAGRAMA DE CLASES

La arquitectura se fundamenta en la separación de la lógica de análisis (Parser) y la lógica de traducción (Visitor).

```mermaid
classDiagram
    class GolampiCompilerVisitor {
        -string output
        -Environment symbolTable
        +visitProgram(ctx)
        +visitFuncDecl(ctx)
        +emit(instr)
    }

    class Environment {
        -Environment parent
        -array variables
        +setVariable(name, type, size)
        +getVariable(name)
    }

    class Symbol {
        +string name
        +int offset
        +string value
    }

    GolampiCompilerVisitor *-- Environment
    Environment "1" *-- "many" Symbol
```

### 2.1 Detalle de Diseño

- **Patrón Visitor**: Permite extender el compilador sin modificar la gramática.
- **Gestión de Memoria**: Las variables locales se posicionan con offsets negativos respecto al Frame Pointer (x29). Los arreglos se alojan en el Heap y sus punteros se gestionan en el stack.

---

## 3. FLUJO DE PROCESAMIENTO Y TABLA DE SÍMBOLOS

### Ejemplo

```go
var contador int32 = 0
func main() {
    contador = contador + 1
}
```

### Ejemplo de procesamiento

1.  **Lexer/Parser**: El código se transforma en un AST. El nodo varDecl para contador se identifica como global.
2.  **Analisis semantico y tabla de simbolos**:
    - Se registra contador en el ámbito global.
    - Se registra main como función global.
3.  **Generación de código**:
    - Se emite la sección .data con la etiqueta contador: .quad 0.
    - En main, se emite el prólogo ARM64.
    - Para la suma, se carga la dirección de contador usando adrp y ldr, se incrementa el registro y se guarda con str.
