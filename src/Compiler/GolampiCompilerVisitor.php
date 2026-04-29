<?php

namespace Compiler;

require_once __DIR__ . '/../GolampiBaseVisitor.php';
require_once __DIR__ . '/Environment.php';

use ContenxtAliases; // Usually an alias map, we'll see if it's needed
use GolampiBaseVisitor;

class GolampiCompilerVisitor extends GolampiBaseVisitor
{
    private array $dataSection = ["_heap_ptr: .quad _heap_start"]; // .data
    private array $bssSection = [
        ".section .bss",
        ".align 4",
        "_heap_start: .skip 1000000 // 1MB Heap"
    ];
    private array $textSection = []; // .text
    private int $labelCounter = 0;
    private Environment $env;
    private array $environments = []; // Store all environments for the report
    private array $errors = [];       // Store semantic errors

    // ARM64 Output buffer
    private array $output = [];

    public function __construct()
    {
        $this->env = new Environment(null, "global"); // Global environment
        $this->environments[] = $this->env;
    }

    public function newLabel(string $prefix = "L"): string
    {
        return $prefix . "_" . $this->labelCounter++;
    }

    public function emit(string $instruction): void
    {
        $this->textSection[] = "\t" . $instruction;
    }

    public function emitLabel(string $label): void
    {
        $this->textSection[] = $label . ":";
    }

    public function emitData(string $instruction): void
    {
        $this->dataSection[] = $instruction;
    }

    public function getOutput(): string
    {
        $out = "# Generado por Golampi Compiler\n\n";

        // Output DATA section
        if (!empty($this->dataSection)) {
            $out .= ".section .data\n";
            $out .= implode("\n", $this->dataSection) . "\n\n";
        }

        // Output BSS section
        $out .= implode("\n", $this->bssSection) . "\n\n";

        // Output TEXT section
        $out .= ".section .text\n";
        $out .= ".align 2\n";
        $out .= ".global _start\n\n";
        
        // Output code
        $out .= implode("\n", $this->textSection) . "\n";

        return $out;
    }

    // =================================================================
    // VISIT METHODS (AST TRANSLATION INTO ARM64)
    // =================================================================

    public function visitProgram(\Context\ProgramContext $ctx)
    {
        // 1. Emmit _start entry point
        $this->emitLabel("_start");
        $this->emit("bl main");    // Call main function
        $this->emit("mov x0, #0"); // Exit code 0
        $this->emit("mov x8, #93");// Exit syscall (93 is aarch64 native exit)
        $this->emit("svc #0");
        $this->emit("");           // Blank line

        $this->emitPrintRoutines();

        // 2. Visit Top Level Declarations (Functions, Global Vars, Consts)
        if ($ctx->topDecl()) {
            foreach ($ctx->topDecl() as $decl) {
                $this->visit($decl);
            }
        }

        return 'int32';
    }

    private function emitPrintRoutines()
    {
        $this->emitPrintIntRoutine();
        $this->emitPrintStringRoutine();
        $this->emitPrintBoolRoutine();
        $this->emitPrintFloatRoutine();
        $this->emitMallocRoutine();
    }

    private function emitMallocRoutine()
    {
        // Simple malloc: returns current _heap_ptr and increments it
        // Size in x0. Return address in x0.
        $this->emitLabel("_malloc");
        $this->emit("adrp x1, _heap_ptr");
        $this->emit("add x1, x1, :lo12:_heap_ptr");
        $this->emit("ldr x2, [x1] // Current ptr");
        $this->emit("mov x3, x2 // Save for return");
        $this->emit("add x2, x2, x0 // Increment");
        
        // Align to 16 bytes
        $this->emit("add x2, x2, #15");
        $this->emit("and x2, x2, #~15");
        
        $this->emit("str x2, [x1] // Update ptr");
        $this->emit("mov x0, x3");
        $this->emit("ret");
    }

    private function emitPrintIntNoNlRoutine()
    {
        $this->emitLabel("_print_int_no_nl");
        $this->emit("stp x29, x30, [sp, #-48]! // Prologo print_int");
        $this->emit("mov x29, sp");
        $this->emit("cbnz x0, .L_print_int_nonzero_no_nl");
        $this->emit("mov w1, #'0'");
        $this->emit("strb w1, [sp, #31]");
        $this->emit("mov x1, sp");
        $this->emit("add x1, x1, #31");
        $this->emit("mov x2, #1");
        $this->emit("b .L_print_int_do_sys_no_nl");
        $this->emitLabel(".L_print_int_nonzero_no_nl");
        $this->emit("mov x10, #0");
        $this->emit("cmp x0, #0");
        $this->emit("b.ge .L_print_int_pos_no_nl");
        $this->emit("mov x10, #1");
        $this->emit("neg x0, x0");
        $this->emitLabel(".L_print_int_pos_no_nl");
        $this->emit("mov x1, sp");
        $this->emit("add x1, x1, #32");
        $this->emit("mov x2, #10");
        $this->emitLabel(".L_print_int_loop_no_nl");
        $this->emit("udiv x3, x0, x2");
        $this->emit("msub x4, x3, x2, x0");
        $this->emit("add x4, x4, #'0'");
        $this->emit("sub x1, x1, #1");
        $this->emit("strb w4, [x1]");
        $this->emit("mov x0, x3");
        $this->emit("cbnz x0, .L_print_int_loop_no_nl");
        $this->emit("cbz x10, .L_print_int_calc_len_no_nl");
        $this->emit("sub x1, x1, #1");
        $this->emit("mov w4, #'-'");
        $this->emit("strb w4, [x1]");
        $this->emitLabel(".L_print_int_calc_len_no_nl");
        $this->emit("mov x2, sp");
        $this->emit("add x2, x2, #32");
        $this->emit("sub x2, x2, x1");
        $this->emitLabel(".L_print_int_do_sys_no_nl");
        $this->emit("mov x0, #1");
        $this->emit("mov x8, #64");
        $this->emit("svc #0");
        $this->emit("ldp x29, x30, [sp], #48");
        $this->emit("ret");
    }

    private function emitPrintFloatRoutine()
    {
        $this->emitPrintIntNoNlRoutine();
        $this->emitLabel("_print_float");
        $this->emit("stp x29, x30, [sp, #-32]!");
        $this->emit("mov x29, sp");
        
        // Whole part
        $this->emit("fcvtzs w0, s0");
        $this->emit("str s0, [sp, #-16]! // Save s0");
        $this->emit("bl _print_int_no_nl");
        
        // Print '.'
        $this->emit("mov w1, #'.'");
        $this->emit("strb w1, [sp, #31]");
        $this->emit("mov x0, #1");
        $this->emit("add x1, sp, #31");
        $this->emit("mov x2, #1");
        $this->emit("mov x8, #64");
        $this->emit("svc #0");
        
        // Decimals (simplificado: x100)
        $this->emit("ldr s0, [sp], #16 // Recover s0");
        $this->emit("fcvtzs w1, s0");
        $this->emit("scvtf s1, w1");
        $this->emit("fsub s0, s0, s1 // fraction");
        $this->emit("mov w1, #100");
        $this->emit("scvtf s1, w1");
        $this->emit("fmul s0, s0, s1");
        $this->emit("fcvtzs w0, s0");
        $this->emit("cmp w0, #0");
        $this->emit("b.ge .L_print_float_pos");
        $this->emit("neg w0, w0");
        $this->emitLabel(".L_print_float_pos");
        $this->emit("bl _print_int"); // Con newline al final
        
        $this->emit("ldp x29, x30, [sp], #32");
        $this->emit("ret");
    }

    private function emitPrintIntRoutine()
    {
        // ARM64 Routine to print an integer
        // Takes the integer in x0
        // Using x0-x8. Preserves other registers if needed.
        $this->emitLabel("_print_int");
        $this->emit("stp x29, x30, [sp, #-48]! // Prologo print_int");
        $this->emit("mov x29, sp");
        
        // Handling 0 explicitly
        $this->emit("cbnz x0, .L_print_int_nonzero");
        $this->emit("mov w1, #'0'");
        $this->emit("strb w1, [sp, #31]"); // sp+31 is top of our small string buffer
        $this->emit("mov x1, sp");
        $this->emit("add x1, x1, #31");
        $this->emit("mov x2, #1");
        $this->emit("b .L_print_int_do_sys");
        
        $this->emitLabel(".L_print_int_nonzero");
        // Is negative?
        $this->emit("mov x10, #0 // x10 is sign flag");
        $this->emit("cmp x0, #0");
        $this->emit("b.ge .L_print_int_pos");
        $this->emit("mov x10, #1");
        $this->emit("neg x0, x0"); // make positive
        
        $this->emitLabel(".L_print_int_pos");
        $this->emit("mov x1, sp");
        $this->emit("add x1, x1, #32 // x1 points to end of buffer");
        $this->emit("mov x2, #10 // divisor");
        
        $this->emitLabel(".L_print_int_loop");
        $this->emit("udiv x3, x0, x2");
        $this->emit("msub x4, x3, x2, x0"); // x4 = x0 % 10
        $this->emit("add x4, x4, #'0'");
        $this->emit("sub x1, x1, #1");
        $this->emit("strb w4, [x1]");
        $this->emit("mov x0, x3");
        $this->emit("cbnz x0, .L_print_int_loop");
        
        // Apply sign
        $this->emit("cbz x10, .L_print_int_calc_len");
        $this->emit("sub x1, x1, #1");
        $this->emit("mov w4, #'-'");
        $this->emit("strb w4, [x1]");
        
        $this->emitLabel(".L_print_int_calc_len");
        $this->emit("mov x2, sp");
        $this->emit("add x2, x2, #32");
        $this->emit("sub x2, x2, x1 // x2 has the length");
        
        $this->emitLabel(".L_print_int_do_sys");
        // sys_write (fd=1, buf=x1, len=x2)
        $this->emit("mov x0, #1");
        $this->emit("mov x8, #64 // sys_write");
        $this->emit("svc #0");
        
        // Print newline
        $this->emit("mov w1, #10");
        $this->emit("strb w1, [sp, #32]");
        $this->emit("mov x0, #1");
        $this->emit("mov x1, sp");
        $this->emit("add x1, x1, #32");
        $this->emit("mov x2, #1");
        $this->emit("mov x8, #64");
        $this->emit("svc #0");
        
        $this->emit("ldp x29, x30, [sp], #48 // Epilogo print_int");
        $this->emit("ret");
        $this->emit("");
    }

    private function emitPrintStringRoutine()
    {
        // ARM64 Routine to print a string address in x0
        $this->emitLabel("_print_string");
        $this->emit("stp x29, x30, [sp, #-32]! // Prologo print_string");
        $this->emit("str x19, [sp, #16] // Preserve x19");
        $this->emit("mov x29, sp");
        $this->emit("mov x19, x0 // x19 = buf address");

        // Calculate length (strlen)
        $this->emit("mov x1, x19");
        $this->emitLabel(".L_strlen_loop");
        $this->emit("ldrb w2, [x1], #1");
        $this->emit("cbnz w2, .L_strlen_loop");
        $this->emit("sub x2, x1, x19");
        $this->emit("sub x2, x2, #1 // x2 has the length");

        // sys_write (fd=1, buf=x19, len=x2)
        $this->emit("mov x0, #1");
        $this->emit("mov x1, x19");
        $this->emit("mov x8, #64 // sys_write");
        $this->emit("svc #0");

        // Print newline
        $this->emit("mov w1, #10");
        $this->emit("strb w1, [sp, #31]");
        $this->emit("mov x0, #1");
        $this->emit("add x1, sp, #31");
        $this->emit("mov x2, #1");
        $this->emit("mov x8, #64");
        $this->emit("svc #0");

        $this->emit("ldr x19, [sp, #16] // Restore x19");
        $this->emit("ldp x29, x30, [sp], #32");
        $this->emit("ret");
        $this->emit("");
    }

    private function emitPrintBoolRoutine()
    {
        $this->emitLabel("_print_bool");
        $this->emit("stp x29, x30, [sp, #-16]!");
        $this->emit("mov x29, sp");
        
        $labelFalse = $this->newLabel(".L_pbool_false");
        $labelEnd = $this->newLabel(".L_pbool_end");
        
        $this->emit("cbz x0, $labelFalse");
        
        // Print "true"
        $lTrue = $this->newLabel("S_true");
        $this->emitData("$lTrue: .asciz \"true\"");
        $this->emit("adrp x0, $lTrue");
        $this->emit("add x0, x0, :lo12:$lTrue");
        $this->emit("bl _print_string");
        $this->emit("b $labelEnd");
        
        $this->emitLabel($labelFalse);
        // Print "false"
        $lFalse = $this->newLabel("S_false");
        $this->emitData("$lFalse: .asciz \"false\"");
        $this->emit("adrp x0, $lFalse");
        $this->emit("add x0, x0, :lo12:$lFalse");
        $this->emit("bl _print_string");
        
        $this->emitLabel($labelEnd);
        $this->emit("ldp x29, x30, [sp], #16");
        $this->emit("ret");
        $this->emit("");
    }

    public function visitFuncDecl(\Context\FuncDeclContext $ctx)
    {
        $funcName = $ctx->ID()->getText();
        
        // Registrar la función en el ámbito actual (Global) antes de entrar a su propio entorno
        $line = $ctx->ID()->getSymbol()->getLine();
        $col = $ctx->ID()->getSymbol()->getCharPositionInLine();
        $this->env->setVariable($funcName, "func", 0, $line, $col); 

        $this->emitLabel($funcName);

        // PROLOGUE
        $this->emit("stp x29, x30, [sp, #-16]! // Prologo $funcName");
        $this->emit("mov x29, sp");
        
        // Push a new scope - Usamos el nombre de la función como nombre del ámbito
        $oldEnv = $this->env;
        $this->env = new Environment($oldEnv, $funcName);
        $this->environments[] = $this->env;

        // Param mapping
        // x0, x1.. x7 -> offset local variables
        if ($ctx->paramList()) {
            foreach ($ctx->paramList()->param() as $i => $paramNode) {
                if ($i > 7) break; // Limit simple to 8 parameters for ARM64 conv
                $pName = $paramNode->ID()->getText();
                $pType = $paramNode->type_()->getText();
                $sym = $this->env->setVariable($pName, $pType, 8);
                $this->emit("sub sp, sp, #16 // Reserva parametro: $pName");
                $this->emit("str x$i, [x29, #" . $sym->offset . "]");
            }
        }

        // 3. Visit Body
        if ($ctx->block()) {
            $this->visit($ctx->block());
        }

        $this->emitLabel(".L_func_end_" . $funcName);
        // EPILOGUE 
        $this->emit("mov sp, x29 // Epilogo $funcName");
        $this->emit("ldp x29, x30, [sp], #16");
        $this->emit("ret");
        $this->emit("");

        // Restore scope
        $this->env = $oldEnv;

        return 'int32';
    }

    public function visitStmtReturn(\Context\StmtReturnContext $ctx)
    {
        $this->visit($ctx->returnStmt());
        return 'int32';
    }

    public function visitReturnWithValue(\Context\ReturnWithValueContext $ctx)
    {
        // Simple case: evaluate expression 0 and put it in x0
        if ($ctx->exprList() && $ctx->exprList()->expr(0)) {
            $this->visit($ctx->exprList()->expr(0));
            // Multi-return could be x0, x1, x2..
            $total = count($ctx->exprList()->expr());
            for ($i = 1; $i < $total; $i++) {
                $this->emit("stp x0, xzr, [sp, #-16]!"); // Save current
                $this->visit($ctx->exprList()->expr($i));
                $this->emit("mov x$i, x0");
                // Pop the rest but this requires a more complex structure, keeping simple for ret 1 for now.
            }
        }
        
        // Find current function ending to jump to
        // Because of the strict bottom up, we will just emit the epilogue right here for now, 
        // or since we know it's a ret:
        $this->emit("mov sp, x29 // Return epilogue shortcut");
        $this->emit("ldp x29, x30, [sp], #16");
        $this->emit("ret");
        
        return 'int32';
    }

    public function visitReturnVoid(\Context\ReturnVoidContext $ctx)
    {
        $this->emit("mov sp, x29 // Void return epilogue shortcut");
        $this->emit("ldp x29, x30, [sp], #16");
        $this->emit("ret");
        return 'int32';
    }

    public function visitCallExpr(\Context\CallExprContext $ctx)
    {
        $funcName = $ctx->primaryExpr()->getText();
        
        $exprs = [];
        if ($ctx->exprList()) {
            $exprs = $ctx->exprList()->expr();
        }

        // PUSH ALL ARGS TO STACK
        foreach ($exprs as $i => $expr) {
            $type = $this->visit($expr);
            $this->emit("stp x0, xzr, [sp, #-16]! // Push arg $i");
        }

        // POP ALL ARGS INTO REGISTERS x0-x7 IN ORDER
        // (Iterate backwards since stack is LIFO)
        $total = count($exprs);
        for ($i = $total - 1; $i >= 0; $i--) {
             $this->emit("ldp x$i, xzr, [sp], #16 // Pop arg $i");
        }
        
        $this->emit("bl " . $funcName . " // call");
        return 'int32'; // Default return type
    }

    public function visitVarDecl(\Context\VarDeclContext $ctx)
    {
        $idList = $ctx->idList()->ID();
        $type = $ctx->type_()->getText(); 
        $hasAssign = $ctx->ASSIGN() !== null;

        foreach ($idList as $i => $idNode) {
            $varName = $idNode->getText();
            $line = $idNode->getSymbol()->getLine();
            $col = $idNode->getSymbol()->getCharPositionInLine();
            
            if ($this->env->existsInCurrentScope($varName)) {
                $this->addError("La variable '$varName' ya ha sido declarada en este ámbito", $idNode);
                continue;
            }

            $sym = $this->env->setVariable($varName, $type, 8, $line, $col);
            $this->emit("sub sp, sp, #16 // Reservar espacio para variable: $varName");

            // HEAP ALLOCATION FOR ARRAYS
            if (strpos($type, '[') !== false) {
                // Determine size: [N]T
                preg_match('/\[(\d+)\]/', $type, $matches);
                $count = isset($matches[1]) ? (int)$matches[1] : 1;
                $totalSize = $count * 8;
                
                $this->emit("mov x0, #$totalSize");
                $this->emit("bl _malloc");
                $this->emit("str x0, [x29, #" . $sym->offset . "] // Guardar puntero al HEAP para el arreglo");
            } else if ($hasAssign && $ctx->exprList() && $ctx->exprList()->expr($i)) {
                $exprType = $this->visit($ctx->exprList()->expr($i));
                $this->emit("str x0, [x29, #" . $sym->offset . "] // Asignar a $varName");
            } else {
                $this->emit("mov x0, #0");
                $this->emit("str x0, [x29, #" . $sym->offset . "] // Init $varName a 0");
            }
        }

        return 'int32';
    }

    public function visitConstDecl(\Context\ConstDeclContext $ctx)
    {
        $id = $ctx->ID()->getText();
        $type = $ctx->type_()->getText();
        $sym = $this->env->setVariable($id, $type, 8);
        
        $this->emit("sub sp, sp, #16 // Constante: $id");
        $this->visit($ctx->expr());
        $this->emit("str x0, [x29, #" . $sym->offset . "] // Init const $id");
        
        return $type;
    }

    // Literals evaluation
    public function visitIntLit(\Context\IntLitContext $ctx)
    {
        $val = $ctx->getText();
        $this->emit("mov x0, #$val // Cargar literal $val");
        return 'int32';
    }

    public function visitRuneLit(\Context\RuneLitContext $ctx)
    {
        $char = trim($ctx->getText(), "'");
        $val = ord($char);
        $this->emit("mov x0, #$val // Cargar rune $char ($val)");
        return 'rune';
    }

    public function visitFloatLit(\Context\FloatLitContext $ctx)
    {
        $val = $ctx->getText();
        $label = $this->newLabel("F_LIT");
        $this->dataSection[] = "$label: .float $val";
        
        $this->emit("adrp x0, $label");
        $this->emit("add x0, x0, :lo12:$label");
        $this->emit("ldr s0, [x0] // Cargar float $val");
        $this->emit("fmov w0, s0");
        return 'float32';
    }

    public function visitStringLit(\Context\StringLitContext $ctx)
    {
        $val = $ctx->getText();
        $val = trim($val, '"');
        $label = $this->newLabel("S");
        $this->emitData("$label: .asciz \"$val\"");
        
        $this->emit("adrp x0, $label");
        $this->emit("add x0, x0, :lo12:$label");
        return 'string';
    }

    public function visitBoolLit(\Context\BoolLitContext $ctx)
    {
        $val = $ctx->getText() === 'true' ? '#1' : '#0';
        $this->emit("mov x0, $val");
        return 'bool';
    }

    public function visitNilLit(\Context\NilLitContext $ctx)
    {
        $this->emit("mov x0, #0 // nil");
        return 'nil';
    }

    public function visitIdentOperand(\Context\IdentOperandContext $ctx)
    {
        $varName = $ctx->getText();
        $sym = $this->env->getVariable($varName);
        if ($sym !== null) {
            $this->emit("ldr x0, [x29, #" . $sym->offset . "] // Cargar variable $varName");
            if (strpos($sym->type, '[') !== false) {
                // Now arrays are in Heap, and x0 already contains the pointer loaded from [x29, offset]
                $this->emit("// Es arreglo (HEAP), x0 ya tiene la dirección base");
            }
            return $sym->type;
        } else {
            $this->addError("Variable '$varName' no definida", $ctx);
            return 'int32';
        }
    }

    // =================================================================
    // FASE 1: EXTRA OPERATORS
    // =================================================================

    public function visitUnaryMinus(\Context\UnaryMinusContext $ctx) {
        $type = $this->visit($ctx->expr());
        $this->emit("neg x0, x0 // -x0");
        return $type;
    }

    public function visitUnaryNot(\Context\UnaryNotContext $ctx) {
        $this->visit($ctx->expr());
        $this->emit("cmp x0, #0");
        $this->emit("cset x0, eq // !expr -> 1 if eq 0");
        return 'bool';
    }

    public function visitIndexExpr(\Context\IndexExprContext $ctx) {
        $this->visit($ctx->primaryExpr()); // Base address in x0
        $this->emit("mov x1, x0 // x1 = base address");
        $this->visit($ctx->expr()); // Index in x0
        $this->emit("mov x2, #8");
        $this->emit("mul x0, x0, x2 // index * 8");
        $this->emit("ldr x0, [x1, x0] // Load value from array index");
        return 'int32';
    }

    public function visitAddressOf(\Context\AddressOfContext $ctx) {
        $varName = $ctx->expr()->getText();
        $sym = $this->env->getVariable($varName);
        if ($sym) {
            $this->emit("mov x0, x29");
            $this->emit("add x0, x0, #" . $sym->offset . " // Load address of $varName");
        }
        return 'pointer';
    }

    public function visitDeref(\Context\DerefContext $ctx) {
        $this->visit($ctx->expr()); // Direccion en x0
        $this->emit("ldr x0, [x0] // Dereferencia puntero");
        return 'int32';
    }

    public function visitMultiplicativeExpr(\Context\MultiplicativeExprContext $ctx) {
        $typeL = $this->visit($ctx->expr(0));
        $this->emit("stp x0, xzr, [sp, #-16]! // Save left operand");

        $typeR = $this->visit($ctx->expr(1));
        $this->emit("ldp x1, xzr, [sp], #16 // Pop left operand into x1");

        $op = $ctx->op->getText();

        if ($typeL === 'float32' || $typeR === 'float32') {
            $this->emit("fmov s1, w1");
            $this->emit("fmov s0, w0");
            if ($op === '*') $this->emit("fmul s0, s1, s0");
            elseif ($op === '/') $this->emit("fdiv s0, s1, s0");
            $this->emit("fmov w0, s0");
            return 'float32';
        }

        if ($op === '*') {
            $this->emit("mul x0, x1, x0 // x1 * x0");
        } elseif ($op === '/') {
            $this->emit("sdiv x0, x1, x0 // x1 / x0");
        } elseif ($op === '%') {
            $this->emit("sdiv x2, x1, x0");
            $this->emit("msub x0, x2, x0, x1 // x1 % x0");
        }
        return 'int32';
    }

    public function visitStmtAugAssign(\Context\StmtAugAssignContext $ctx) {
        return $this->visit($ctx->augAssignStmt());
    }

    public function visitForPostAugAssign(\Context\ForPostAugAssignContext $ctx) {
        return $this->visit($ctx->augAssignStmt());
    }

    public function visitAugAssignStmt(\Context\AugAssignStmtContext $ctx) {
        $varName = $ctx->lvalue()->getText();
        $sym = $this->env->getVariable($varName);
        if ($sym !== null) {
            $this->visit($ctx->expr());
            $this->emit("ldr x1, [x29, #" . $sym->offset . "] // Load LHS ($varName)");
            
            $op = $ctx->op->getText();
            if ($op === '+=') {
                $this->emit("add x0, x1, x0");
            } elseif ($op === '-=') {
                $this->emit("sub x0, x1, x0");
            } elseif ($op === '*=') {
                $this->emit("mul x0, x1, x0");
            } elseif ($op === '/=') {
                $this->emit("sdiv x0, x1, x0");
            }
            
            $this->emit("str x0, [x29, #" . $sym->offset . "]");
        }
        return 'int32';
    }

    // Operations 
    public function visitAdditiveExpr(\Context\AdditiveExprContext $ctx)
    {
        $typeL = $this->visit($ctx->expr(0));
        $this->emit("stp x0, xzr, [sp, #-16]! // Save left operand");

        $typeR = $this->visit($ctx->expr(1));
        $this->emit("ldp x1, xzr, [sp], #16 // Pop left operand");

        $op = $ctx->op->getText();

        if ($typeL === 'float32' || $typeR === 'float32') {
            $this->emit("fmov s1, w1");
            $this->emit("fmov s0, w0");
            if ($op === '+') $this->emit("fadd s0, s1, s0");
            else $this->emit("fsub s0, s1, s0");
            $this->emit("fmov w0, s0");
            return 'float32';
        }

        if ($op === '+') {
            $this->emit("add x0, x1, x0 // x0 = x1 + x0");
        } elseif ($op === '-') {
            $this->emit("sub x0, x1, x0 // x0 = x1 - x0");
        }

        return 'int32';
    }

    public function visitMethodCallExpr(\Context\MethodCallExprContext $ctx)
    {
        $left = $ctx->primaryExpr()->getText();
        $method = $ctx->ID()->getText();
        
        if ($left === 'fmt' && $method === 'Println') {
            if ($ctx->exprList()) {
                foreach ($ctx->exprList()->expr() as $expr) {
                    $type = $this->visit($expr);
                    if ($type === 'string') {
                        $this->emit("bl _print_string");
                    } elseif ($type === 'bool') {
                        $this->emit("bl _print_bool");
                    } elseif ($type === 'float32') {
                        $this->emit("fmov s0, w0");
                        $this->emit("bl _print_float");
                    } else {
                        $this->emit("bl _print_int");
                    }
                }
            }
        }
        return 'int32';
    }

    public function visitPrimaryExprRule(\Context\PrimaryExprRuleContext $ctx) {
        return $this->visit($ctx->primaryExpr());
    }

    public function visitOperandExpr(\Context\OperandExprContext $ctx) {
        return $this->visit($ctx->operand());
    }

    public function visitLiteralOperand(\Context\LiteralOperandContext $ctx) {
        return $this->visit($ctx->literal());
    }

    // =================================================================
    // BLOCK B: CONTROL FLOW, RELATIONAL & LOGICAL OPS
    // =================================================================

    public function visitSimpleLvalue(\Context\SimpleLvalueContext $ctx) {
        $varName = $ctx->getText();
        $sym = $this->env->getVariable($varName);
        if ($sym) {
            $this->emit("ldr x0, [x29, #" . $sym->offset . "] // Cargar variable $varName (simple lvalue)");
            return $sym->type;
        }
        return 'int32';
    }

    public function visitAssignStmt(\Context\AssignStmtContext $ctx)
    {
        $lvalues = $ctx->lvalueList()->lvalue();
        $exprs = $ctx->exprList()->expr();

        foreach ($lvalues as $i => $lval) {
            $expr = $exprs[$i] ?? end($exprs);
            $this->visit($expr); // Resultado en x0

            if ($lval instanceof \Context\IndexLvalueContext) {
                $this->emit("stp x0, xzr, [sp, #-16]! // Save RHS");
                
                $baseLval = $lval->lvalue();
                $varName = $baseLval->getText();
                $sym = $this->env->getVariable($varName);

                if ($sym === null) {
                    $this->addError("Arreglo '$varName' no definido", $baseLval);
                    $this->emit("add sp, sp, #16 // Clean stack");
                    continue;
                }

                $this->visit($lval->expr()); // Indice en x0
                $this->emit("mov x1, #8");
                $this->emit("mul x0, x0, x1 // index * 8");
                
                $this->emit("ldr x1, [x29, #" . $sym->offset . "] // Base address from Heap");
                $this->emit("add x1, x1, x0 // x1 = base + offset");
                
                $this->emit("ldp x0, xzr, [sp], #16 // Recuperar RHS");
                $this->emit("str x0, [x1] // Guardar en arreglo");

            } elseif ($lval instanceof \Context\DerefLvalueContext) {
                $this->emit("stp x0, xzr, [sp, #-16]! // Save RHS");
                $this->visit($lval->lvalue()); // La dirección del puntero ahora en x0
                $this->emit("mov x1, x0 // x1 = direccion destino");
                $this->emit("ldp x0, xzr, [sp], #16 // Recuperar RHS");
                $this->emit("str x0, [x1] // Guardar en destino del puntero");

            } else {
                $varName = $lval->getText();
                $sym = $this->env->getVariable($varName);
                if ($sym) {
                    $this->emit("str x0, [x29, #" . $sym->offset . "] // Asignar a $varName");
                } else {
                    $this->addError("Variable '$varName' no definida", $lval);
                }
            }
        }
        return 'int32';
    }

    public function visitRelationalExpr(\Context\RelationalExprContext $ctx)
    {
        $this->visit($ctx->expr(0));
        $this->emit("stp x0, xzr, [sp, #-16]! // Save left");
        $this->visit($ctx->expr(1));
        $this->emit("ldp x1, xzr, [sp], #16 // Pop left to x1");
        
        $op = $ctx->op->getText();
        $this->emit("cmp x1, x0"); // Compare Left with Right
        if ($op === '==') $this->emit("cset x0, eq");
        elseif ($op === '!=') $this->emit("cset x0, ne");
        elseif ($op === '<') $this->emit("cset x0, lt");
        elseif ($op === '<=') $this->emit("cset x0, le");
        elseif ($op === '>') $this->emit("cset x0, gt");
        elseif ($op === '>=') $this->emit("cset x0, ge");
        
        return 'int32';
    }

    public function visitOrExpr(\Context\OrExprContext $ctx)
    {
        $labelTrue = $this->newLabel(".L_or_true");
        $labelEnd = $this->newLabel(".L_or_end");

        $this->visit($ctx->expr(0));
        $this->emit("cbnz x0, " . $labelTrue . " // Short circuit OR");
        
        $this->visit($ctx->expr(1));
        $this->emit("cbnz x0, " . $labelTrue);
        
        $this->emit("mov x0, #0");
        $this->emit("b " . $labelEnd);
        
        $this->emitLabel($labelTrue);
        $this->emit("mov x0, #1");
        
        $this->emitLabel($labelEnd);
        return 'int32';
    }

    public function visitAndExpr(\Context\AndExprContext $ctx)
    {
        $labelFalse = $this->newLabel(".L_and_false");
        $labelEnd = $this->newLabel(".L_and_end");

        $this->visit($ctx->expr(0));
        $this->emit("cbz x0, " . $labelFalse . " // Short circuit AND");
        
        $this->visit($ctx->expr(1));
        $this->emit("cbz x0, " . $labelFalse);
        
        $this->emit("mov x0, #1");
        $this->emit("b " . $labelEnd);
        
        $this->emitLabel($labelFalse);
        $this->emit("mov x0, #0");
        
        $this->emitLabel($labelEnd);
        return 'int32';
    }

    public function visitIfStmt(\Context\IfStmtContext $ctx)
    {
        $labelElse = $this->newLabel(".L_else");
        $labelEnd = $this->newLabel(".L_endif");

        $this->visit($ctx->expr());
        $this->emit("cbz x0, " . $labelElse);

        // block(0) is the "then" block
        $this->visit($ctx->block(0));
        $this->emit("b " . $labelEnd);

        $this->emitLabel($labelElse);
        if ($ctx->ELSE()) {
            if ($ctx->ifStmt()) {
                $this->visit($ctx->ifStmt());
            } elseif ($ctx->block(1)) {
                $this->visit($ctx->block(1));
            }
        }
        
        $this->emitLabel($labelEnd);
        return 'int32';
    }

    private array $loopStack = [];

    public function visitForWhile(\Context\ForWhileContext $ctx)
    {
        $labelStart = $this->newLabel(".L_for_start");
        $labelEnd = $this->newLabel(".L_for_end");
        
        $this->loopStack[] = [$labelStart, $labelEnd];

        $this->emitLabel($labelStart);
        $this->visit($ctx->expr());
        $this->emit("cbz x0, " . $labelEnd);
        
        $this->visit($ctx->block());
        
        $this->emit("b " . $labelStart);
        $this->emitLabel($labelEnd);
        
        array_pop($this->loopStack);
        return 'int32';
    }

    public function visitStmtBreak(\Context\StmtBreakContext $ctx)
    {
        if (!empty($this->loopStack)) {
            $labels = end($this->loopStack);
            $this->emit("b " . $labels[1] . " // break");
        } else {
            $this->addError("Sentencia break fuera de un ciclo", $ctx);
        }
        return 'int32';
    }

    public function visitStmtContinue(\Context\StmtContinueContext $ctx)
    {
        if (!empty($this->loopStack)) {
            $labels = end($this->loopStack);
            // For simple While logic, continue jumps to start
            $this->emit("b " . $labels[0] . " // continue");
        } else {
            $this->addError("Sentencia continue fuera de un ciclo", $ctx);
        }
        return 'int32';
    }

    public function visitForClassic(\Context\ForClassicContext $ctx)
    {
        $clause = $ctx->forClause();
        
        $oldEnv = $this->env;
        $this->env = new Environment($oldEnv, "ciclo");
        $this->environments[] = $this->env;

        if ($clause->forInit()) {
            $this->visit($clause->forInit());
        }

        $labelStart = $this->newLabel(".L_for_start");
        $labelCont  = $this->newLabel(".L_for_cont");
        $labelEnd   = $this->newLabel(".L_for_end");

        $this->loopStack[] = [$labelCont, $labelEnd];

        $this->emitLabel($labelStart);
        if ($clause->expr()) {
            $this->visit($clause->expr());
            $this->emit("cbz x0, " . $labelEnd);
        }
        
        $this->visit($ctx->block());

        $this->emitLabel($labelCont);
        if ($clause->forPost()) {
            $this->visit($clause->forPost());
        }
        $this->emit("b " . $labelStart);

        $this->emitLabel($labelEnd);

        array_pop($this->loopStack);
        $this->env = $oldEnv; 

        return 'int32';
    }

    public function visitForInfinite(\Context\ForInfiniteContext $ctx)
    {
        $labelStart = $this->newLabel(".L_for_start");
        $labelEnd = $this->newLabel(".L_for_end");

        $this->loopStack[] = [$labelStart, $labelEnd];

        $oldEnv = $this->env;
        $this->env = new Environment($oldEnv, "ciclo");
        $this->environments[] = $this->env;

        $this->emitLabel($labelStart);
        
        $this->visit($ctx->block());

        $this->emit("b " . $labelStart);
        $this->emitLabel($labelEnd);

        array_pop($this->loopStack);
        return 'int32';
    }

    public function visitStmtSwitch(\Context\StmtSwitchContext $ctx) {
        return $this->visit($ctx->switchStmt());
    }

    public function visitSwitchStmt(\Context\SwitchStmtContext $ctx)
    {
        if ($ctx->expr()) {
            $this->visit($ctx->expr());
        } else {
            $this->emit("mov x0, #1 // switch true");
        }
        
        $this->emit("stp x0, xzr, [sp, #-16]! // Save switch value");

        $labelEnd = $this->newLabel(".L_switch_end");
        $defaultLabel = null;
        $caseLabels = [];

        // 1. Comparison Phase
        foreach ($ctx->caseClause() as $i => $clause) {
            if ($clause instanceof \Context\SwitchCaseContext) {
                $blockLabel = $this->newLabel(".L_case_block_$i");
                $caseLabels[$i] = $blockLabel;
                
                foreach ($clause->exprList()->expr() as $expr) {
                    $this->visit($expr);
                    $this->emit("ldr x1, [sp] // Get switch value");
                    $this->emit("cmp x1, x0");
                    $this->emit("b.eq $blockLabel");
                }
            } else {
                $defaultLabel = $this->newLabel(".L_case_default");
                $caseLabels[$i] = $defaultLabel;
            }
        }

        if ($defaultLabel) {
            $this->emit("b $defaultLabel");
        } else {
            $this->emit("b $labelEnd");
        }

        // 2. Blocks Phase
        foreach ($ctx->caseClause() as $i => $clause) {
            $this->emitLabel($caseLabels[$i]);
            
            // Push new scope for case block
            $oldEnv = $this->env;
            $this->env = new Environment($oldEnv, "bloque");
            $this->environments[] = $this->env;

            foreach ($clause->stmt() as $stmt) {
                $this->visit($stmt);
            }

            $this->env = $oldEnv;
            $this->emit("b $labelEnd");
        }

        $this->emitLabel($labelEnd);
        $this->emit("add sp, sp, #16 // Clean switch value");

        return 'int32';
    }

    public function visitStmtShortVarDecl(\Context\StmtShortVarDeclContext $ctx)
    {
        $this->visit($ctx->shortVarDecl());
        return 'int32';
    }

    public function visitShortVarDecl(\Context\ShortVarDeclContext $ctx)
    {
        $idList = $ctx->idList()->ID();
        foreach ($idList as $i => $idNode) {
            $varName = $idNode->getText();
            $line = $idNode->getSymbol()->getLine();
            $col = $idNode->getSymbol()->getCharPositionInLine();
            
            if ($this->env->existsInCurrentScope($varName)) {
                $this->addError("La variable '$varName' ya ha sido declarada con :=", $idNode);
                continue;
            }

            // First visit the expression to get the type
            $type = 'int32';
            if ($ctx->exprList() && $ctx->exprList()->expr($i)) {
                $type = $this->visit($ctx->exprList()->expr($i));
            }
            
            $sym = $this->env->setVariable($varName, $type, 8, $line, $col); 
            $this->emit("sub sp, sp, #16 // var $varName :=");
            // x0 already has the value from $this->visit(...) above
            $this->emit("str x0, [x29, #" . $sym->offset . "]");
        }
        return 'int32';
    }

    public function visitStmtIncDec(\Context\StmtIncDecContext $ctx)
    {
        $this->visit($ctx->incDecStmt());
        return 'int32';
    }

    public function visitIncDecStmt(\Context\IncDecStmtContext $ctx)
    {
        $varName = $ctx->lvalue()->getText();
        $sym = $this->env->getVariable($varName);
        if ($sym !== null) {
            $this->emit("ldr x0, [x29, #" . $sym->offset . "]");
            if ($ctx->op->getText() === '++') {
                $this->emit("add x0, x0, #1 // ++");
            } else {
                $this->emit("sub x0, x0, #1 // --");
            }
            $this->emit("str x0, [x29, #" . $sym->offset . "]");
        }
        return 'int32';
    }
    
    // Fallback delegators
    public function visitForInitShort(\Context\ForInitShortContext $ctx) { $this->visit($ctx->shortVarDecl()); return 'int32'; }
    public function visitForInitAssign(\Context\ForInitAssignContext $ctx) { $this->visit($ctx->assignStmt()); return 'int32'; }
    public function visitForPostIncDec(\Context\ForPostIncDecContext $ctx) { $this->visit($ctx->incDecStmt()); return 'int32'; }
    public function visitForPostAssign(\Context\ForPostAssignContext $ctx) { $this->visit($ctx->assignStmt()); return 'int32'; }

    // =================================================================
    // REPORT GENERATION
    // =================================================================

    public function generateSymbolTableHTML(): string
    {
        $html = "<html><head><title>Tabla de Símbolos</title>";
        $html .= "<style>table { border-collapse: collapse; width: 100%; } th, td { border: 1px solid #ddd; padding: 8px; text-align: left; } th { background-color: #4CAF50; color: white; } h1 { text-align: center; }</style></head>";
        $html .= "<body><h1>Reporte: Tabla de Símbolos</h1><table>";
        $html .= "<tr><th>Identificador</th><th>Tipo</th><th>Ámbito</th><th>Valor</th><th>Línea</th><th>Columna</th></tr>";

        foreach ($this->environments as $env) {
            $scopeName = $env->getScopeName();
            foreach ($env->getAllSymbols() as $sym) {
                $html .= "<tr>";
                $html .= "<td>{$sym->name}</td>";
                $html .= "<td>{$sym->type}</td>";
                $html .= "<td>$scopeName</td>";
                $html .= "<td>{$sym->value}</td>";
                $html .= "<td>{$sym->line}</td>";
                $html .= "<td>{$sym->column}</td>";
                $html .= "</tr>";
            }
        }

        $html .= "</table></body></html>";
        return $html;
    }

    public function generateErrorReportHTML(): string
    {
        $html = "<html><head><title>Reporte de Errores</title>";
        $html .= "<style>table { border-collapse: collapse; width: 100%; } th, td { border: 1px solid #ddd; padding: 8px; text-align: left; } th { background-color: #f44336; color: white; } h1 { text-align: center; }</style></head>";
        $html .= "<body><h1>Reporte: Errores Semánticos</h1><table>";
        $html .= "<tr><th>#</th><th>Tipo</th><th>Descripción</th><th>Línea</th><th>Columna</th></tr>";

        if (empty($this->errors)) {
            $html .= "<tr><td colspan='5'>No se detectaron errores semánticos.</td></tr>";
        } else {
            foreach ($this->errors as $idx => $err) {
                $html .= "<tr>";
                $html .= "<td>" . ($idx + 1) . "</td>";
                $html .= "<td>{$err['type']}</td>";
                $html .= "<td>{$err['desc']}</td>";
                $html .= "<td>{$err['line']}</td>";
                $html .= "<td>{$err['col']}</td>";
                $html .= "</tr>";
            }
        }

        $html .= "</table></body></html>";
        return $html;
    }

    private function addError(string $desc, $ctx, string $type = "Semántico")
    {
        $line = 0;
        $col = 0;
        
        if ($ctx instanceof \Antlr\Antlr4\Runtime\Tree\TerminalNode) {
            $line = $ctx->getSymbol()->getLine();
            $col = $ctx->getSymbol()->getCharPositionInLine();
        } else {
            $line = $ctx->start->getLine();
            $col = $ctx->start->getCharPositionInLine();
        }

        $this->errors[] = [
            'type' => $type,
            'desc' => $desc,
            'line' => $line,
            'col'  => $col
        ];
    }

    public function addExternalError(string $type, string $desc, int $line, int $col)
    {
        $this->errors[] = [
            'type' => $type,
            'desc' => $desc,
            'line' => $line,
            'col'  => $col
        ];
    }
}
