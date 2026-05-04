# SECCIÓN 4 — FLUJO DE PROCESAMIENTO Y TABLA DE SÍMBOLOS

Para comprender el funcionamiento interno del compilador, analizaremos el proceso de traducción del siguiente programa en Golampi:

```go
var contador int32 = 0

func incrementar(n int32) int32 {
    contador = contador + n
    return contador
}

func main() {
    resultado := incrementar(5)
    fmt.Println(resultado)
}
```

### 4.1 Fases de Ejecución

#### 1. Entrada y Tokenización
Al presionar "Compilar", el frontend envía el código al `api.php`. El `GolampiLexer` descompone el texto en una corriente de tokens. Por ejemplo:
- `VAR`, `ID(contador)`, `INT32`, `ASSIGN`, `INT_LIT(0)`
- `FUNC`, `ID(incrementar)`, `LPAREN`, `ID(n)`, `INT32`, `RPAREN`, `INT32`, `LBRACE`...

#### 2. Análisis Sintáctico (Parser)
El `GolampiParser` construye el Árbol de Sintaxis Abstracta (AST). La estructura resultante es una jerarquía de nodos:
- `program` (Nodo raíz)
    - `topDecl` (varDecl: contador)
    - `topDecl` (funcDecl: incrementar)
    - `topDecl` (funcDecl: main)

#### 3. Recorrido del Visitor y Hoisting
El `GolampiCompilerVisitor` inicia el recorrido. Gracias al **Hoisting**, el visitor realiza una primera pasada sobre todos los `funcDecl` antes de procesar el cuerpo de cualquier función.
- Se registra `incrementar` y `main` en el ámbito global.
- Se procesa `var contador int32 = 0`. Como es global, se emite una etiqueta en la sección `.data`:
  ```asm
  contador: .quad 0
  ```

#### 4. Población de la Tabla de Símbolos
Durante el recorrido de `incrementar(n int32)`, se crea un nuevo ámbito local.
- `n`: Se registra con tipo `int32` y offset `-8` (primer parámetro).
- Al entrar en `main`, se procesa `resultado := incrementar(5)`.
- `resultado`: Se registra en el ámbito de `main` con tipo `int32` y offset `-8`.

#### 5. Generación de Código ARM64
Para la llamada `incrementar(5)`, el visitor:
1. Evalúa el argumento `5` y lo pone en `x0`.
2. Emite `bl incrementar`.
3. Al retornar, el valor está en `x0`.
4. Emite `str x0, [x29, #-8]` para guardar el resultado en la variable `resultado`.

### 4.2 Tabla de Símbolos Final

El reporte generado por el método `generateSymbolTableHTML()` para este programa se vería así:

| Nombre | Tipo | Ámbito | Offset | Línea |
| :--- | :--- | :--- | :--- | :--- |
| contador | int32 | Global | 0 (Etiqueta) | 1 |
| incrementar | func | Global | — | 3 |
| n | int32 | incrementar | -8 | 3 |
| main | func | Global | — | 8 |
| resultado | int32 | main | -8 | 9 |

### 4.3 Código Ensamblador Generado (Extracto)

```asm
// --- Sección de Datos ---
.data
contador: .quad 0

// --- Sección de Texto ---
.text
.global _start

incrementar:
    stp x29, x30, [sp, #-16]!
    mov x29, sp
    sub sp, sp, #16
    str x0, [x29, #-8]      // Guardar parámetro n
    
    // contador = contador + n
    adrp x0, contador
    ldr x1, [x0, :lo12:contador]
    ldr x2, [x29, #-8]
    add x1, x1, x2
    str x1, [x0, :lo12:contador]
    
    mov x0, x1              // Preparar retorno
    mov sp, x29
    ldp x29, x30, [sp], #16
    ret

main:
    stp x29, x30, [sp, #-32]!
    mov x29, sp
    
    mov x0, #5
    bl incrementar
    str x0, [x29, #-16]     // resultado := x0
    
    ldr x0, [x29, #-16]
    bl _print_int           // fmt.Println(resultado)
    
    ldp x29, x30, [sp], #32
    ret
```

### 4.4 Manejo de Errores
Si el usuario intentara `resultado := decrementar(5)` sin haber definido la función, el `Environment` fallaría en el `lookup` de "decrementar". El `GolampiCompilerVisitor` capturaría esta excepción semántica y llamaría a `addSemanticError("Función 'decrementar' no definida", ctx)`. El análisis continuaría para detectar otros posibles errores en el resto del programa, pero la fase de ensamblado final no se dispararía, devolviendo al usuario el reporte de errores formateado en HTML.
