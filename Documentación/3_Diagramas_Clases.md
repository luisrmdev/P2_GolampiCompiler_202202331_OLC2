# SECCIÓN 3 — DIAGRAMA DE CLASES

La arquitectura del compilador está fundamentada en el patrón Visitor y una gestión jerárquica de entornos de ejecución. El siguiente diagrama representa las relaciones entre los componentes principales del sistema.

```mermaid
classDiagram
    class GolampiCompilerVisitor {
        -string output
        -int labelCounter
        -Environment symbolTable
        -array errors
        +visitProgram(ctx)
        +visitFuncDecl(ctx)
        +visitVarDecl(ctx)
        +emit(instr)
        +generateSymbolTableHTML()
    }

    class Environment {
        -Environment parent
        -array variables
        -int currentOffset
        +setVariable(name, type, size)
        +getVariable(name)
        +enterScope()
        +exitScope()
    }

    class Symbol {
        +string name
        +string type
        +int offset
        +string value
    }

    class GolampiErrorListener {
        -array errors
        +syntaxError(recognizer, symbol, line, col, msg)
        +getErrors()
    }

    class GolampiVisitor {
        <<interface>>
        +visit(tree)
    }

    class GolampiParser {
        <<service>>
        +program()
        +funcDecl()
    }

    class GolampiLexer {
        <<service>>
        +nextToken()
    }

    GolampiCompilerVisitor ..|> GolampiVisitor : implementa
    GolampiCompilerVisitor *-- Environment : posee
    GolampiCompilerVisitor *-- GolampiErrorListener : usa
    Environment "1" *-- "many" Symbol : contiene
    Environment -- Environment : jerarquía (parent)
    GolampiCompilerVisitor ..> GolampiParser : recorre árbol de
    GolampiParser ..> GolampiLexer : usa tokens de
```

### 3.1 Descripción de Clases Principales

#### GolampiCompilerVisitor
Es la clase central del proyecto. Hereda de la base generada por ANTLR y redefine los métodos `visit` para inyectar la lógica de generación de código AArch64. Su estado interno más importante es el buffer `$output`, donde se acumulan las instrucciones. La decisión de manejar un contador de etiquetas `$labelCounter` centralizado evita colisiones de saltos en estructuras de control anidadas.

#### Environment (Tabla de Símbolos)
Esta clase representa la "conciencia" del compilador sobre las variables. Su atributo más crítico es `$parent`. Cuando se entra en un bloque `if` o `for`, se instancia un nuevo `Environment` que apunta al anterior. El método `getVariable` es el más complejo, ya que realiza una búsqueda recursiva hacia arriba. Si una variable no se encuentra en el scope global, se dispara un error semántico. Esta estructura de árbol invertido garantiza que el scope de Golang se respete estrictamente.

#### Symbol
Es una clase de datos pura (POJO). Almacena el nombre, tipo y el **offset**. El offset es fundamental porque indica la posición exacta en el stack relativa al Frame Pointer (`x29`). Sin esta información, el generador no podría emitir instrucciones `str` o `ldr` válidas.

#### GolampiErrorListener
Funciona como un sumidero de eventos. No interrumpe la ejecución del parser; simplemente recolecta los errores. Esto permite que el usuario vea todos los fallos de su código de una sola vez en lugar de corregir uno por uno. Clasifica los errores comparando la instancia del `recognizer` para determinar si el fallo ocurrió en la fase léxica o sintáctica.
