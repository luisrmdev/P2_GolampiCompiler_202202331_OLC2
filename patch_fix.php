<?php
$str = file_get_contents('src/Compiler/GolampiCompilerVisitor.php');

$old = <<<OLD
    public function visitMethodCallExpr(\Context\MethodCallExprContext \$ctx)
    {
        \$left = \$ctx->primaryExpr()->getText();
        \$method = \$ctx->ID()->getText();
        
        if (\$left === 'fmt' && \$method === 'Println') {
            if (\$ctx->exprList()) {
                foreach (\$ctx->exprList()->expr() as \$expr) {
                    \$type = \$this->visit(\$expr);
                    // Emit Print call expecting x0 to have the print value
                    if (\$type === "string") { \$this->emit("bl _print_string"); } elseif (\$type === "bool") { \$this->emit("bl _print_bool"); } else { if (\$type === "string") { \$this->emit("bl _print_string"); } elseif (\$type === "bool") { \$this->emit("bl _print_bool"); } else { \$this->emit("bl _print_int"); } }
                }
            }
        }
        return 'int32';
    }
OLD;

$new = <<<NEW
    public function visitMethodCallExpr(\Context\MethodCallExprContext \$ctx)
    {
        \$left = \$ctx->primaryExpr()->getText();
        \$method = \$ctx->ID()->getText();
        
        if (\$left === 'fmt' && \$method === 'Println') {
            if (\$ctx->exprList()) {
                foreach (\$ctx->exprList()->expr() as \$expr) {
                    \$type = \$this->visit(\$expr);
                    if (\$type === 'string') {
                        \$this->emit("bl _print_string");
                    } elseif (\$type === 'bool') {
                        \$this->emit("bl _print_bool");
                    } else {
                        \$this->emit("bl _print_int");
                    }
                }
            }
        }
        return 'int32';
    }

    public function visitPrimaryExprRule(\Context\PrimaryExprRuleContext \$ctx) {
        return \$this->visit(\$ctx->primaryExpr());
    }

    public function visitOperandExpr(\Context\OperandExprContext \$ctx) {
        return \$this->visit(\$ctx->operand());
    }

    public function visitLiteralOperand(\Context\LiteralOperandContext \$ctx) {
        return \$this->visit(\$ctx->literal());
    }
NEW;

$str = str_replace($old, $new, $str);
file_put_contents('src/Compiler/GolampiCompilerVisitor.php', $str);

echo "Patched\n";
