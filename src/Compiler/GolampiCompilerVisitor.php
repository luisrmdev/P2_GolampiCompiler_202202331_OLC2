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
    private array $globalVarLabels = []; // varName => asmLabel for global scalars
    private array $globalVarTypes  = []; // varName => type for globals
    private string $currentFuncName = 'global'; // track current function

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
        // 1. Emit _start entry point - calls _init_globals then main
        $this->emitLabel("_start");
        $this->emit("bl _init_globals // Initialize global variables");
        $this->emit("bl main");
        $this->emit("mov x0, #0");
        $this->emit("mov x8, #93");
        $this->emit("svc #0");
        $this->emit("");

        $this->emitPrintRoutines();

        // 2. Visit Top Level Declarations (Functions, Global Vars, Consts)
        if ($ctx->topDecl()) {
            foreach ($ctx->topDecl() as $decl) {
                $this->visit($decl);
            }
        }

        // 3. Emit the _init_globals function which initializes all global vars
        $this->emitLabel("_init_globals");
        $this->emit("stp x29, x30, [sp, #-16]!");
        $this->emit("mov x29, sp");
        foreach ($this->globalVarLabels as $varName => $label) {
            $type = $this->globalVarTypes[$varName] ?? 'int32';
            // Load declared value - already stored in .data as .quad
            // Nothing extra needed for compile-time constants
        }
        $this->emit("ldp x29, x30, [sp], #16");
        $this->emit("ret");
        $this->emit("");

        return 'int32';
    }

    private function emitPrintRoutines()
    {
        $this->emitPrintIntRoutine();
        $this->emitPrintStringRoutine();
        $this->emitPrintBoolRoutine();
        $this->emitPrintFloatRoutine();
        $this->emitPrintStringNoline();
        $this->emitPrintBoolNoline();
        $this->emitPrintFloatNoline();
        $this->emitPrintSpace();
        $this->emitPrintNewline();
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

    // ─── No-newline string print ─────────────────────────────────────────
    private function emitPrintStringNoline()
    {
        $this->emitLabel("_print_str_noline");
        $this->emit("stp x29, x30, [sp, #-32]!");
        $this->emit("str x19, [sp, #16]");
        $this->emit("mov x29, sp");
        // null guard
        $this->emit("cbz x0, .L_pstr_nl_end");
        $this->emit("mov x19, x0");
        $this->emit("mov x1, x19");
        $this->emitLabel(".L_pstr_nl_loop");
        $this->emit("ldrb w2, [x1], #1");
        $this->emit("cbnz w2, .L_pstr_nl_loop");
        $this->emit("sub x2, x1, x19");
        $this->emit("sub x2, x2, #1");
        $this->emit("cbz x2, .L_pstr_nl_end");
        $this->emit("mov x0, #1");
        $this->emit("mov x1, x19");
        $this->emit("mov x8, #64");
        $this->emit("svc #0");
        $this->emitLabel(".L_pstr_nl_end");
        $this->emit("ldr x19, [sp, #16]");
        $this->emit("ldp x29, x30, [sp], #32");
        $this->emit("ret");
        $this->emit("");
    }

    // ─── No-newline bool print ────────────────────────────────────────────
    private function emitPrintBoolNoline()
    {
        $lFalse = $this->newLabel(".L_pbn_false");
        $lEnd   = $this->newLabel(".L_pbn_end");
        $lTrue  = $this->newLabel("S_bn_true");
        $lFalseS= $this->newLabel("S_bn_false");
        $this->emitData("$lTrue: .asciz \"true\"");
        $this->emitData("$lFalseS: .asciz \"false\"");
        $this->emitLabel("_print_bool_noline");
        $this->emit("stp x29, x30, [sp, #-16]!");
        $this->emit("mov x29, sp");
        $this->emit("cbz x0, $lFalse");
        $this->emit("adrp x0, $lTrue");
        $this->emit("add x0, x0, :lo12:$lTrue");
        $this->emit("bl _print_str_noline");
        $this->emit("b $lEnd");
        $this->emitLabel($lFalse);
        $this->emit("adrp x0, $lFalseS");
        $this->emit("add x0, x0, :lo12:$lFalseS");
        $this->emit("bl _print_str_noline");
        $this->emitLabel($lEnd);
        $this->emit("ldp x29, x30, [sp], #16");
        $this->emit("ret");
        $this->emit("");
    }

    // ─── No-newline float print ───────────────────────────────────────────
    private function emitPrintFloatNoline()
    {
        $this->emitLabel("_print_float_noline");
        $this->emit("stp x29, x30, [sp, #-32]!");
        $this->emit("mov x29, sp");
        $this->emit("fcvtzs w0, s0");
        $this->emit("str s0, [sp, #-16]!");
        $this->emit("bl _print_int_no_nl");
        $this->emit("mov w1, #'.'");
        $this->emit("strb w1, [sp, #31]");
        $this->emit("mov x0, #1");
        $this->emit("add x1, sp, #31");
        $this->emit("mov x2, #1");
        $this->emit("mov x8, #64");
        $this->emit("svc #0");
        $this->emit("ldr s0, [sp], #16");
        $this->emit("fcvtzs w1, s0");
        $this->emit("scvtf s1, w1");
        $this->emit("fsub s0, s0, s1");
        $this->emit("mov w1, #100");
        $this->emit("scvtf s1, w1");
        $this->emit("fmul s0, s0, s1");
        $this->emit("fcvtzs w0, s0");
        $this->emit("cmp w0, #0");
        $this->emit("b.ge .L_pfln_pos");
        $this->emit("neg w0, w0");
        $this->emitLabel(".L_pfln_pos");
        $this->emit("bl _print_int_no_nl");
        $this->emit("ldp x29, x30, [sp], #32");
        $this->emit("ret");
        $this->emit("");
    }

    // ─── Print space ──────────────────────────────────────────────────────
    private function emitPrintSpace()
    {
        $this->emitLabel("_print_space");
        $this->emit("stp x29, x30, [sp, #-16]!");
        $this->emit("mov x29, sp");
        $this->emit("mov w1, #32 // space");
        $this->emit("strb w1, [sp, #15]");
        $this->emit("mov x0, #1");
        $this->emit("add x1, sp, #15");
        $this->emit("mov x2, #1");
        $this->emit("mov x8, #64");
        $this->emit("svc #0");
        $this->emit("ldp x29, x30, [sp], #16");
        $this->emit("ret");
        $this->emit("");
    }

    // ─── Print newline ────────────────────────────────────────────────────
    private function emitPrintNewline()
    {
        $this->emitLabel("_print_newline");
        $this->emit("stp x29, x30, [sp, #-16]!");
        $this->emit("mov x29, sp");
        $this->emit("mov w1, #10");
        $this->emit("strb w1, [sp, #15]");
        $this->emit("mov x0, #1");
        $this->emit("add x1, sp, #15");
        $this->emit("mov x2, #1");
        $this->emit("mov x8, #64");
        $this->emit("svc #0");
        $this->emit("ldp x29, x30, [sp], #16");
        $this->emit("ret");
        $this->emit("");
    }

    // ─── initArrayFromExpr ────────────────────────────────────────────────
    // Recursively writes elements from an array literal expression.
    // x19 must hold the base heap pointer; $byteOffset tracks position.
    private function initArrayFromExpr($exprCtx, int $byteOffset): int
    {
        // Navigate down to find an ArrayLitContext
        $arrayLit = $this->findArrayLit($exprCtx);
        if ($arrayLit === null) {
            // Try visiting it as a plain expression and store at byteOffset
            $this->emit("stp x19, xzr, [sp, #-16]! // Save base (init)");
            $this->visit($exprCtx);
            $this->emit("ldp x19, xzr, [sp], #16 // Restore base");
            $this->emit("str x0, [x19, #$byteOffset] // elem init");
            return $byteOffset + 8;
        }

        $elements = $arrayLit->arrayElements();
        if ($elements === null) return $byteOffset;

        foreach ($elements->arrayElement() as $elem) {
            if ($elem instanceof \Context\ImplicitArrayElementContext) {
                // Nested array (2D): recurse
                $innerElements = $elem->arrayElements();
                if ($innerElements) {
                    foreach ($innerElements->arrayElement() as $inner) {
                        if ($inner instanceof \Context\ExprArrayElementContext) {
                            $this->emit("stp x19, xzr, [sp, #-16]! // Save base");
                            $this->visit($inner->expr());
                            $this->emit("ldp x19, xzr, [sp], #16 // Restore base");
                            $this->emit("str x0, [x19, #$byteOffset] // nested elem");
                            $byteOffset += 8;
                        }
                    }
                }
            } elseif ($elem instanceof \Context\ExprArrayElementContext) {
                $this->emit("stp x19, xzr, [sp, #-16]! // Save base");
                $this->visit($elem->expr());
                $this->emit("ldp x19, xzr, [sp], #16 // Restore base");
                $this->emit("str x0, [x19, #$byteOffset] // arr elem");
                $byteOffset += 8;
            } elseif ($elem instanceof \Context\ExplicitArrayElementContext) {
                $byteOffset = $this->initArrayFromExpr($elem->arrayLit(), $byteOffset);
            }
        }
        return $byteOffset;
    }

    // Navigate the expression tree to find the first ArrayLitContext
    private function findArrayLit($ctx)
    {
        if ($ctx instanceof \Context\ArrayLitContext) return $ctx;
        if ($ctx instanceof \Context\ArrayLiteralContext) return $ctx->arrayLit();
        
        // Recurse through children
        if (property_exists($ctx, 'children') && $ctx->children !== null) {
            foreach ($ctx->children as $child) {
                if (is_object($child)) {
                    $result = $this->findArrayLit($child);
                    if ($result !== null) return $result;
                }
            }
        }
        return null;
    }

    public function visitFuncDecl(\Context\FuncDeclContext $ctx)
    {
        $funcName = $ctx->ID()->getText();
        
        // Registrar la función usando el nuevo método setFunction (sin afectar el offset de la pila)
        $line = $ctx->ID()->getSymbol()->getLine();
        $col = $ctx->ID()->getSymbol()->getCharPositionInLine();
        $this->env->setFunction($funcName, "func", $line, $col); 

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
        if ($ctx->exprList()) {
            $exprs = $ctx->exprList()->expr();
            $total = count($exprs);
            // Push all return values onto stack in order
            foreach ($exprs as $i => $expr) {
                $this->visit($expr);
                $this->emit("stp x0, xzr, [sp, #-16]! // Push retval $i");
            }
            // Pop in reverse order into x0, x1, x2...
            for ($i = $total - 1; $i >= 0; $i--) {
                $this->emit("ldp x$i, xzr, [sp], #16 // retval $i");
            }
        }
        $this->emit("mov sp, x29 // Return epilogue");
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

        // ── Built-in: len ────────────────────────────────────────────────
        if ($funcName === 'len') {
            if (count($exprs) === 1) {
                $argText = $exprs[0]->getText();
                $sym = $this->env->getVariable($argText);
                if ($sym !== null && strpos($sym->type, '[') !== false) {
                    // Array: size known at compile time
                    preg_match_all('/\[(\d+)\]/', $sym->type, $m);
                    $dims = array_map('intval', $m[1]);
                    $size = $dims[0]; // outer dimension
                    $this->emit("mov x0, #$size // len($argText)");
                } else {
                    // String: compute strlen at runtime
                    $type = $this->visit($exprs[0]);
                    $lLoop = $this->newLabel(".L_len_loop");
                    $this->emit("mov x1, x0 // strlen start");
                    $this->emitLabel($lLoop);
                    $this->emit("ldrb w2, [x1], #1");
                    $this->emit("cbnz w2, $lLoop");
                    $this->emit("sub x0, x1, x0");
                    $this->emit("sub x0, x0, #1 // len result");
                }
            }
            return 'int32';
        }

        // ── Built-in: typeOf ─────────────────────────────────────────────
        if ($funcName === 'typeOf') {
            if (count($exprs) === 1) {
                $argText = $exprs[0]->getText();
                $sym = $this->env->getVariable($argText);
                $typeName = $sym ? $sym->type : 'unknown';
                // Strip pointer/array decoration for display
                $typeName = preg_replace('/[\[\]\*\d]/', '', $typeName);
                $label = $this->newLabel("S_typeof");
                $this->emitData("$label: .asciz \"$typeName\"");
                $this->emit("adrp x0, $label");
                $this->emit("add x0, x0, :lo12:$label // typeOf result");
            }
            return 'string';
        }

        // ── Built-in: substr ─────────────────────────────────────────────
        if ($funcName === 'substr') {
            if (count($exprs) >= 3) {
                // substr(str, start, length) → copy length bytes from str+start to heap
                $this->visit($exprs[2]); // length in x0
                $this->emit("stp x0, xzr, [sp, #-16]! // Push length");
                $this->visit($exprs[1]); // start in x0
                $this->emit("stp x0, xzr, [sp, #-16]! // Push start");
                $this->visit($exprs[0]); // string in x0
                $this->emit("ldp x1, xzr, [sp], #16 // start");
                $this->emit("ldp x2, xzr, [sp], #16 // length");
                $this->emit("add x0, x0, x1 // src = str + start");
                // Allocate length+1 bytes on heap
                $this->emit("stp x0, x2, [sp, #-16]! // Save src and len");
                $this->emit("add x0, x2, #1 // alloc size");
                $this->emit("bl _malloc // dest on heap");
                $this->emit("ldp x1, x2, [sp], #16 // Restore src, len");
                // Copy x2 bytes from x1 to x0
                $this->emit("stp x0, xzr, [sp, #-16]! // Save dest");
                $lCopy = $this->newLabel(".L_substr_copy");
                $lDone = $this->newLabel(".L_substr_done");
                $this->emit("mov x3, x0 // dest ptr");
                $this->emitLabel($lCopy);
                $this->emit("cbz x2, $lDone");
                $this->emit("ldrb w4, [x1], #1");
                $this->emit("strb w4, [x3], #1");
                $this->emit("sub x2, x2, #1");
                $this->emit("b $lCopy");
                $this->emitLabel($lDone);
                $this->emit("strb wzr, [x3] // null terminate");
                $this->emit("ldp x0, xzr, [sp], #16 // return dest");
            }
            return 'string';
        }

        // ── Built-in: now ────────────────────────────────────────────────
        if ($funcName === 'now') {
            // Return a fixed-format timestamp string (simplified: uses date from compile context)
            $ts = date('Y-m-d H:i:s');
            $label = $this->newLabel("S_now");
            $this->emitData("$label: .asciz \"$ts\"");
            $this->emit("adrp x0, $label");
            $this->emit("add x0, x0, :lo12:$label // now()");
            return 'string';
        }

        // ── Regular function call ────────────────────────────────────────
        foreach ($exprs as $i => $expr) {
            $type = $this->visit($expr);
            $this->emit("stp x0, xzr, [sp, #-16]! // Push arg $i");
        }

        $total = count($exprs);
        for ($i = $total - 1; $i >= 0; $i--) {
            $this->emit("ldp x$i, xzr, [sp], #16 // Pop arg $i");
        }

        $this->emit("bl " . $funcName . " // call");
        return 'int32';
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

            // ── GLOBAL SCALAR VARIABLE → store in .data section ──────────
            if ($this->env->getScopeName() === 'global' && strpos($type, '[') === false) {
                $gLabel = "G_" . $varName;
                $this->globalVarLabels[$varName] = $gLabel;
                $this->globalVarTypes[$varName] = $type;
                $sym = $this->env->setVariable($varName, $type, 8, $line, $col);
                $sym->value = '0';

                if ($hasAssign && $ctx->exprList() && $ctx->exprList()->expr($i)) {
                    $valText = $ctx->exprList()->expr($i)->getText();
                    if (is_numeric($valText)) {
                        $this->emitData("$gLabel: .quad $valText");
                        $sym->value = $valText;
                    } else {
                        $this->emitData("$gLabel: .quad 0");
                    }
                } else {
                    $this->emitData("$gLabel: .quad 0");
                }
                continue; // no stack allocation for globals
            }

            $sym = $this->env->setVariable($varName, $type, 8, $line, $col);
            $this->emit("sub sp, sp, #16 // Reservar espacio para variable: $varName");

            // HEAP ALLOCATION FOR ARRAYS
            if (strpos($type, '[') !== false) {
                // Determine all dims: [N][M]T => [N, M]
                preg_match_all('/\[(\d+)\]/', $type, $allDims);
                $dims = array_map('intval', $allDims[1]);
                $totalElems = !empty($dims) ? array_product($dims) : 1;

                $defaultArr = array_fill(0, $totalElems, 0);
                $sym->value = "{" . implode(", ", $defaultArr) . "}";
                $sym->arrayValues = $defaultArr;
                $sym->arrayDims = $dims;

                $totalSize = $totalElems * 8;
                $this->emit("mov x0, #$totalSize");
                $this->emit("bl _malloc");
                $this->emit("str x0, [x29, #" . $sym->offset . "] // Guardar puntero HEAP: $varName");

                // Initialize from literal if provided
                if ($hasAssign && $ctx->exprList() && $ctx->exprList()->expr($i)) {
                    $expr = $ctx->exprList()->expr($i);
                    $this->emit("stp x19, xzr, [sp, #-16]! // Save x19 for array init");
                    $this->emit("ldr x19, [x29, #" . $sym->offset . "] // x19 = heap base");
                    $this->initArrayFromExpr($expr, 0);
                    $this->emit("ldp x19, xzr, [sp], #16 // Restore x19");
                }
            } else if ($hasAssign && $ctx->exprList() && $ctx->exprList()->expr($i)) {
                $expr = $ctx->exprList()->expr($i);
                $exprType = $this->visit($expr);
                $this->emit("str x0, [x29, #" . $sym->offset . "] // Asignar a $varName");
                $valText = $expr->getText();
                if (is_numeric($valText) || preg_match('/^".*"$/', $valText) || $valText === 'true' || $valText === 'false') {
                    $sym->value = $valText;
                }
            } else {
                // Default initialization
                if ($type === "string") {
                    $emptyLabel = $this->newLabel("S_empty");
                    $this->emitData("$emptyLabel: .asciz \"\"");
                    $this->emit("adrp x0, $emptyLabel");
                    $this->emit("add x0, x0, :lo12:$emptyLabel // empty string");
                    $sym->value = '""';
                } else {
                    $this->emit("mov x0, #0");
                    $sym->value = ($type === "bool") ? "false" : "0";
                }
                $this->emit("str x0, [x29, #" . $sym->offset . "] // Init $varName");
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

        // Global scalar variable → load via adrp
        if (isset($this->globalVarLabels[$varName])) {
            $label = $this->globalVarLabels[$varName];
            $this->emit("adrp x0, $label");
            $this->emit("add x0, x0, :lo12:$label");
            $this->emit("ldr x0, [x0] // Load global $varName");
            return $this->globalVarTypes[$varName] ?? 'int32';
        }

        $sym = $this->env->getVariable($varName);
        if ($sym !== null) {
            $this->emit("ldr x0, [x29, #" . $sym->offset . "] // Cargar variable $varName");
            if (strpos($sym->type, '[') !== false) {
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
        $type = $this->visit($ctx->primaryExpr()); // Base address in x0
        $this->emit("mov x1, x0 // x1 = base address");
        $this->emit("stp x1, xzr, [sp, #-16]! // Save base address");
        $this->visit($ctx->expr()); // Index in x0
        $this->emit("ldp x1, xzr, [sp], #16 // Restore base address");

        $elemSize = 8;
        if (strpos($type, '[') !== false) {
            preg_match_all('/\[(\d+)\]/', $type, $dims);
            if (isset($dims[1]) && count($dims[1]) > 1) {
                // Return subarray address
                array_shift($dims[1]);
                $elemSize = array_product($dims[1]) * 8;
                $newType = preg_replace('/^\[\d+\]/', '', $type);
                $this->emit("mov x2, #$elemSize");
                $this->emit("mul x0, x0, x2 // index * size");
                $this->emit("add x0, x1, x0 // sub-array address");
                return $newType;
            }
        }
        
        $this->emit("mov x2, #$elemSize");
        $this->emit("mul x0, x0, x2 // index * size");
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
                $exprs = $ctx->exprList()->expr();
                $count = count($exprs);
                foreach ($exprs as $idx => $expr) {
                    $type = $this->visit($expr);
                    if ($type === 'string') {
                        $this->emit("bl _print_str_noline");
                    } elseif ($type === 'bool') {
                        $this->emit("bl _print_bool_noline");
                    } elseif ($type === 'float32') {
                        $this->emit("fmov s0, w0");
                        $this->emit("bl _print_float_noline");
                    } else {
                        $this->emit("bl _print_int_no_nl");
                    }
                    // Space between args
                    if ($idx < $count - 1) {
                        $this->emit("bl _print_space");
                    }
                }
            }
            // Final newline
            $this->emit("bl _print_newline");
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

    private function visitLvalueAddress($ctx) {
        if ($ctx instanceof \Context\SimpleLvalueContext) {
            $varName = $ctx->getText();
            $sym = $this->env->getVariable($varName);
            if ($sym === null) {
                $this->addError("Variable '$varName' no definida", $ctx);
                return 'int32';
            }
            if (strpos($sym->type, '[') !== false) {
                $this->emit("ldr x0, [x29, #" . $sym->offset . "] // Load heap ptr for $varName");
            } else {
                $this->emit("add x0, x29, #" . $sym->offset . " // Load stack addr for $varName");
            }
            return $sym->type;
        } elseif ($ctx instanceof \Context\IndexLvalueContext) {
            $type = $this->visitLvalueAddress($ctx->lvalue());
            $this->emit("stp x0, xzr, [sp, #-16]! // Save base address");
            $this->visit($ctx->expr());
            $this->emit("ldp x1, xzr, [sp], #16 // Restore base address");
            $elemSize = 8;
            if (strpos($type, '[') !== false) {
                preg_match_all('/\[(\d+)\]/', $type, $dims);
                if (isset($dims[1]) && count($dims[1]) > 1) {
                    array_shift($dims[1]);
                    $elemSize = array_product($dims[1]) * 8;
                    $type = preg_replace('/^\[\d+\]/', '', $type);
                }
            }
            $this->emit("mov x2, #$elemSize");
            $this->emit("mul x0, x0, x2");
            $this->emit("add x0, x1, x0 // Element address");
            return $type;
        } elseif ($ctx instanceof \Context\DerefLvalueContext) {
            $this->visit($ctx->lvalue());
            return 'int32';
        }
        return 'int32';
    }

    public function visitAssignStmt(\Context\AssignStmtContext $ctx)
    {
        $lvalues = $ctx->lvalueList()->lvalue();
        $exprs = $ctx->exprList()->expr();

        foreach ($lvalues as $i => $lval) {
            $expr = $exprs[$i] ?? end($exprs);
            $reg = 0;
            if (isset($exprs[$i])) {
                $this->visit($exprs[$i]); // Resultado en x0
            } else {
                $reg = $i;
                $this->emit("mov x0, x$reg // multi-return $reg");
            }

            if ($lval instanceof \Context\IndexLvalueContext) {
                $this->emit("stp x0, xzr, [sp, #-16]! // Save RHS");
                $this->visitLvalueAddress($lval);
                $this->emit("mov x1, x0 // x1 = cell address");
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
                    $valText = $expr->getText();
                    if (is_numeric($valText) || preg_match('/^["\'].*["\']$/', $valText) || $valText === 'true' || $valText === 'false') {
                        $sym->value = $valText;
                    }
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
            $reg = 0;
            if ($ctx->exprList() && $ctx->exprList()->expr($i)) {
                $type = $this->visit($ctx->exprList()->expr($i));
            } else {
                $reg = $i;
            }
            
            $sym = $this->env->setVariable($varName, $type, 8, $line, $col); 
            $this->emit("sub sp, sp, #16 // var $varName :=");
            $this->emit("str x$reg, [x29, #" . $sym->offset . "]");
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
                // Transformar tipo a categoría descriptiva
                $displayType = $sym->type;
                if (strpos($displayType, 'func') === 0) {
                    $displayType = 'función';
                } elseif (strpos($displayType, '[') !== false) {
                    $displayType = 'arreglo';
                } else {
                    $displayType = 'variable';
                }
                
                $html .= "<tr>";
                $html .= "<td>{$sym->name}</td>";
                $html .= "<td>{$displayType}</td>";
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
