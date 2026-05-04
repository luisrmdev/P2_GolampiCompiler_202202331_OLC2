# SECCIÓN 2 — ARQUITECTURA Y ESTRUCTURA DE ARCHIVOS

El compilador Golampi está diseñado bajo un patrón de pipeline secuencial donde cada etapa transforma la representación del código fuente hasta llegar al binario ejecutable. A continuación se detalla la organización del proyecto y la responsabilidad técnica de cada componente.

### 2.1 Árbol de Directorios
```text
/Proyecto2
├── src/                        # Código fuente del compilador
│   ├── Compiler/               # Lógica de traducción y semántica
│   │   ├── Environment.php     # Gestión de ámbitos y tabla de símbolos
│   │   ├── Symbol.php          # Definición de la estructura de datos del símbolo
│   │   ├── GolampiCompilerVisitor.php # Motor de generación de código ARM64
│   │   └── GolampiErrorListener.php   # Captura y formateo de errores
│   ├── Golampi.g4              # Gramática formal (ANTLR4)
│   ├── GolampiLexer.php        # Analizador léxico (auto-generado)
│   └── GolampiParser.php       # Analizador sintáctico (auto-generado)
├── public/                     # Interfaz web y API
│   ├── index.html              # IDE web (HTML, CSS y JavaScript)
│   └── api.php                 # Puente entre la web y el compilador (API)
├── compile.php                 # Script principal de ejecución por consola
├── vendor/                     # Librerías externas (ANTLR Runtime)
└── composer.json               # Gestión de dependencias de PHP
```

### 2.2 Detalle de Componentes Críticos

#### Golampi.g4 (Gramática y Lexer)
Es el punto de partida del sistema. La gramática define las reglas léxicas y sintácticas. 
- **Organización:** Primero se definen las reglas del parser (estructuras de alto nivel) y al final las reglas del lexer (tokens).
- **Ambigüedad del `*`:** Se resuelve por contexto. En `expr`, `STAR expr` se etiqueta como `Deref`, mientras que `expr STAR expr` es `MultiplicativeExpr`. El parser identifica la posición relativa para decidir.
- **For de tres formas:** Implementado en la regla `forStmt` mediante alternativas: `ForInfinite`, `ForClassic` y `ForWhile`. El lookahead de ANTLR distingue `for {` de `for i:=0;` revisando la presencia de puntos y coma.
- **Hoisting:** No se implementa en la gramática, sino en el Visitor, permitiendo que `topDecl` acepte funciones en cualquier orden.

#### GolampiCompilerVisitor.php (Generador de Código)
Este archivo traduce el AST directamente a ensamblador AArch64. Es la pieza más compleja del software.
- **visitProgram:** Orquestador inicial. Realiza una primera pasada para registrar todas las funciones globales (hoisting), luego emite la sección `.data` con constantes y finalmente la sección `.text`. Define el entry point `_start` que inicializa el heap y llama a `main`.
- **visitFuncDecl (Línea 560):** Calcula el tamaño total del stack frame sumando los offsets de las variables locales. Emite el prólogo (`stp x29, x30, [sp, #-16]!`) y el epílogo (`ldp x29, x30, [sp], #16`).
- **visitVarDecl vs visitShortVarDecl:** El primero soporta tipos explícitos y ámbito global/local. El segundo infiere el tipo de la expresión derecha y es exclusivo de bloques internos.
- **Control de Flujo:** Usa un contador global `$labelCounter` para generar etiquetas únicas como `.L1`, `.L2`. En `visitIfStmt`, implementa saltos condicionales (`cbz`) para saltar al bloque `else` si la condición es falsa.
- **Arreglos:** Los arreglos se asignan en el **Heap** mediante una rutina interna `_malloc`. El stack solo guarda el puntero base. Esto permite que los arreglos persistan fuera del scope de la función si se retornan punteros.

#### Environment.php (Tabla de Símbolos)
Gestiona la visibilidad de los identificadores mediante una estructura de "scopes" anidados.
- **Lógica de búsqueda:** `getVariable` busca en el array `$variables` del scope actual. Si no lo encuentra, sube recursivamente al scope `parent` hasta llegar al global.
- **enterScope / exitScope:** Crea una nueva instancia de `Environment` pasando el actual como padre. Esto permite ocultar variables del mismo nombre en scopes internos (shadowing).

#### GolampiErrorListener.php (Reportero de Errores)
Implementa la interfaz de ANTLR para capturar fallos sin abortar el proceso.
- **Lógica:** Almacena objetos de error con línea, columna y descripción. Al finalizar el análisis, el Visitor consulta esta lista para generar el reporte `errors.html`. Separa errores léxicos (caracteres inválidos) de sintácticos (estructuras mal formadas).

#### api.php (Controlador Web)
Recibe una petición POST con el código fuente.
- **Flujo:** Guarda el código en `web_input.gol`, invoca a `compile.php` mediante `shell_exec`, captura el STDOUT que contiene el log de ejecución de QEMU, y retorna un JSON con el código ASM generado para que el frontend lo muestre.

#### index.html (GUI)
Interfaz minimalista que usa el API para compilar.
- **Decisión de diseño:** Toda la lógica pesada está en el servidor. El cliente solo se encarga de la edición (Ace Editor), la visualización de reportes y la descarga de archivos mediante `Blob` de JavaScript.
