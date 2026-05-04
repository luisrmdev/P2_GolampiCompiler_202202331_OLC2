# SECCIÓN 1 — GRAMÁTICA FORMAL DE GOLAMPI

La gramática de Golampi está definida para permitir un análisis sintáctico eficiente mediante ANTLR4, utilizando una estructura que prioriza la resolución de ambigüedades comunes en lenguajes derivados de C y Go. A continuación se presenta la definición en notación EBNF.

### 1.1 Estructura Global y Declaraciones
```ebnf
program      ::= topDecl* EOF
topDecl      ::= funcDecl 
               | varDecl (";")? 
               | constDecl (";")?
(* topDecl permite hoisting: las funciones y variables globales se registran antes de la ejecución de main *)

funcDecl     ::= "func" ID "(" paramList? ")" (returnType)? block
returnType   ::= type | "(" typeList ")"
typeList     ::= type ("," type)*
paramList    ::= param ("," param)*
param        ::= ID type
(* La distinción entre retorno simple y múltiple se hace mediante el uso de paréntesis en returnType *)

block        ::= "{" stmt* "}"
stmt         ::= varDecl (";")?
               | constDecl (";")?
               | shortVarDecl (";")?
               | assignStmt        (";")?
               | augAssignStmt     (";")?
               | incDecStmt        (";")?
               | ifStmt
               | forStmt
               | switchStmt
               | returnStmt (";")?
               | "break" (";")?
               | "continue" (";")?
               | exprStmt (";")?
               | block
```

### 1.2 Declaraciones de Variables y Constantes
```ebnf
varDecl      ::= "var" idList type ("=" exprList)?
(* varDecl soporta inicialización opcional; si no existe, el visitor asigna valores nulos o cero por defecto *)

constDecl    ::= "const" ID type "=" expr
idList       ::= ID ("," ID)*
shortVarDecl ::= idList ":=" exprList
(* shortVarDecl solo es válida dentro de bloques (funciones), lo que se valida en el análisis semántico *)
```

### 1.3 Sistema de Tipos
```ebnf
type          ::= primitiveType 
                | "*" type 
                | "[]" type 
                | "[" expr "]" type
primitiveType ::= "int32" | "float32" | "bool" | "rune" | "string"
(* Los tipos puntero y arreglo son recursivos, permitiendo estructuras como [2][3]*int32 *)
```

### 1.4 Sentencias de Control de Flujo
```ebnf
assignStmt    ::= lvalueList "=" exprList
lvalueList    ::= lvalue ("," lvalue)*
lvalue        ::= ID 
                | lvalue "[" expr "]" 
                | "*" lvalue

ifStmt        ::= "if" ifInit ";" expr block ("else" (ifStmt | block))?
                | "if" expr block ("else" (ifStmt | block))?
ifInit        ::= varDecl | shortVarDecl | assignStmt
(* El ifInit permite declarar variables cuyo scope termina al cerrar el bloque del if o sus ramas else *)

forStmt       ::= "for" block                      (* Ciclo infinito *)
                | "for" forClause block             (* Ciclo clásico init;cond;post *)
                | "for" expr block                  (* Ciclo tipo while *)
forClause     ::= forInit ";" (expr)? ";" forPost
forInit       ::= shortVarDecl | assignStmt | epsilon
forPost       ::= incDecStmt | augAssignStmt | assignStmt | epsilon

switchStmt    ::= "switch" (expr)? "{" caseClause* "}"
caseClause    ::= "case" exprList ":" stmt*
                | "default" ":" stmt*
```

### 1.5 Expresiones y Precedencia
La precedencia está implementada por el orden de las reglas en el parser, de menor a mayor jerarquía:

```ebnf
expr          ::= expr "||" expr
                | expr "&&" expr
                | expr ("==" | "!=" | "<" | "<=" | ">" | ">=") expr
                | expr ("+" | "-") expr
                | expr ("*" | "/" | "%") expr
                | ("-" | "!" | "&" | "*") expr      (* Operadores unarios y punteros *)
                | primaryExpr

primaryExpr   ::= primaryExpr "." ID "(" exprList? ")" (* Llamada a método/embebida *)
                | primaryExpr "(" exprList? ")"        (* Llamada a función *)
                | primaryExpr "[" expr "]"             (* Acceso a arreglo *)
                | operand

operand       ::= literal | ID | "(" expr ")"
literal       ::= INT_LIT | FLOAT_LIT | BOOL_LIT | RUNE_LIT | STRING_LIT | "nil" | arrayLit
arrayLit      ::= "[" expr "]" type "{" arrayElements? "}"
arrayElements ::= arrayElement ("," arrayElement)* (",")?
arrayElement  ::= arrayLit | "{" arrayElements? "}" | expr
```

### 1.6 Reglas Léxicas
```ebnf
ID            ::= [a-zA-Z_][a-zA-Z0-9_]*
INT_LIT       ::= [0-9]+
FLOAT_LIT     ::= [0-9]+ "." [0-9]*
STRING_LIT    ::= "\"" (~["\\] | "\\" .)* "\""
LINE_COMMENT  ::= "//" ~[\r\n]*
BLOCK_COMMENT ::= "/*" .*? "*/"
(* Los comentarios y espacios en blanco se envían al canal skip para no interferir con el parser *)
```

### 1.7 Funciones Embebidas
Las llamadas a funciones como `fmt.Println`, `len`, `now`, `substr` y `typeOf` se manejan sintácticamente como llamadas a métodos o funciones estándar, pero el `GolampiCompilerVisitor` las intercepta para generar código específico de biblioteca en lugar de un `bl` a una etiqueta de usuario.
