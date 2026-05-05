<?php

/*
 * Generated from src/Golampi.g4 by ANTLR 4.13.2
 */

use Antlr\Antlr4\Runtime\Tree\ParseTreeVisitor;

/**
 * This interface defines a complete generic visitor for a parse tree produced by {@see GolampiParser}.
 */
interface GolampiVisitor extends ParseTreeVisitor
{
	/**
	 * Visit a parse tree produced by {@see GolampiParser::program()}.
	 *
	 * @param Context\ProgramContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitProgram(Context\ProgramContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::topDecl()}.
	 *
	 * @param Context\TopDeclContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitTopDecl(Context\TopDeclContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::funcDecl()}.
	 *
	 * @param Context\FuncDeclContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitFuncDecl(Context\FuncDeclContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::returnType()}.
	 *
	 * @param Context\ReturnTypeContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitReturnType(Context\ReturnTypeContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::typeList()}.
	 *
	 * @param Context\TypeListContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitTypeList(Context\TypeListContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::paramList()}.
	 *
	 * @param Context\ParamListContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitParamList(Context\ParamListContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::param()}.
	 *
	 * @param Context\ParamContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitParam(Context\ParamContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::block()}.
	 *
	 * @param Context\BlockContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitBlock(Context\BlockContext $context);

	/**
	 * Visit a parse tree produced by the `StmtVarDecl` labeled alternative
	 * in {@see GolampiParser::stmt()}.
	 *
	 * @param Context\StmtVarDeclContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitStmtVarDecl(Context\StmtVarDeclContext $context);

	/**
	 * Visit a parse tree produced by the `StmtConstDecl` labeled alternative
	 * in {@see GolampiParser::stmt()}.
	 *
	 * @param Context\StmtConstDeclContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitStmtConstDecl(Context\StmtConstDeclContext $context);

	/**
	 * Visit a parse tree produced by the `StmtShortVarDecl` labeled alternative
	 * in {@see GolampiParser::stmt()}.
	 *
	 * @param Context\StmtShortVarDeclContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitStmtShortVarDecl(Context\StmtShortVarDeclContext $context);

	/**
	 * Visit a parse tree produced by the `StmtAssign` labeled alternative
	 * in {@see GolampiParser::stmt()}.
	 *
	 * @param Context\StmtAssignContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitStmtAssign(Context\StmtAssignContext $context);

	/**
	 * Visit a parse tree produced by the `StmtAugAssign` labeled alternative
	 * in {@see GolampiParser::stmt()}.
	 *
	 * @param Context\StmtAugAssignContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitStmtAugAssign(Context\StmtAugAssignContext $context);

	/**
	 * Visit a parse tree produced by the `StmtIncDec` labeled alternative
	 * in {@see GolampiParser::stmt()}.
	 *
	 * @param Context\StmtIncDecContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitStmtIncDec(Context\StmtIncDecContext $context);

	/**
	 * Visit a parse tree produced by the `StmtIf` labeled alternative
	 * in {@see GolampiParser::stmt()}.
	 *
	 * @param Context\StmtIfContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitStmtIf(Context\StmtIfContext $context);

	/**
	 * Visit a parse tree produced by the `StmtFor` labeled alternative
	 * in {@see GolampiParser::stmt()}.
	 *
	 * @param Context\StmtForContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitStmtFor(Context\StmtForContext $context);

	/**
	 * Visit a parse tree produced by the `StmtSwitch` labeled alternative
	 * in {@see GolampiParser::stmt()}.
	 *
	 * @param Context\StmtSwitchContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitStmtSwitch(Context\StmtSwitchContext $context);

	/**
	 * Visit a parse tree produced by the `StmtReturn` labeled alternative
	 * in {@see GolampiParser::stmt()}.
	 *
	 * @param Context\StmtReturnContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitStmtReturn(Context\StmtReturnContext $context);

	/**
	 * Visit a parse tree produced by the `StmtBreak` labeled alternative
	 * in {@see GolampiParser::stmt()}.
	 *
	 * @param Context\StmtBreakContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitStmtBreak(Context\StmtBreakContext $context);

	/**
	 * Visit a parse tree produced by the `StmtContinue` labeled alternative
	 * in {@see GolampiParser::stmt()}.
	 *
	 * @param Context\StmtContinueContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitStmtContinue(Context\StmtContinueContext $context);

	/**
	 * Visit a parse tree produced by the `StmtExpr` labeled alternative
	 * in {@see GolampiParser::stmt()}.
	 *
	 * @param Context\StmtExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitStmtExpr(Context\StmtExprContext $context);

	/**
	 * Visit a parse tree produced by the `StmtBlock` labeled alternative
	 * in {@see GolampiParser::stmt()}.
	 *
	 * @param Context\StmtBlockContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitStmtBlock(Context\StmtBlockContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::varDecl()}.
	 *
	 * @param Context\VarDeclContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitVarDecl(Context\VarDeclContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::constDecl()}.
	 *
	 * @param Context\ConstDeclContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitConstDecl(Context\ConstDeclContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::idList()}.
	 *
	 * @param Context\IdListContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitIdList(Context\IdListContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::shortVarDecl()}.
	 *
	 * @param Context\ShortVarDeclContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitShortVarDecl(Context\ShortVarDeclContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::assignStmt()}.
	 *
	 * @param Context\AssignStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAssignStmt(Context\AssignStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::lvalueList()}.
	 *
	 * @param Context\LvalueListContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitLvalueList(Context\LvalueListContext $context);

	/**
	 * Visit a parse tree produced by the `DerefLvalue` labeled alternative
	 * in {@see GolampiParser::lvalue()}.
	 *
	 * @param Context\DerefLvalueContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitDerefLvalue(Context\DerefLvalueContext $context);

	/**
	 * Visit a parse tree produced by the `IndexLvalue` labeled alternative
	 * in {@see GolampiParser::lvalue()}.
	 *
	 * @param Context\IndexLvalueContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitIndexLvalue(Context\IndexLvalueContext $context);

	/**
	 * Visit a parse tree produced by the `SimpleLvalue` labeled alternative
	 * in {@see GolampiParser::lvalue()}.
	 *
	 * @param Context\SimpleLvalueContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitSimpleLvalue(Context\SimpleLvalueContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::augAssignStmt()}.
	 *
	 * @param Context\AugAssignStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAugAssignStmt(Context\AugAssignStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::incDecStmt()}.
	 *
	 * @param Context\IncDecStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitIncDecStmt(Context\IncDecStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::ifStmt()}.
	 *
	 * @param Context\IfStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitIfStmt(Context\IfStmtContext $context);

	/**
	 * Visit a parse tree produced by the `IfInitVar` labeled alternative
	 * in {@see GolampiParser::ifInit()}.
	 *
	 * @param Context\IfInitVarContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitIfInitVar(Context\IfInitVarContext $context);

	/**
	 * Visit a parse tree produced by the `IfInitShort` labeled alternative
	 * in {@see GolampiParser::ifInit()}.
	 *
	 * @param Context\IfInitShortContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitIfInitShort(Context\IfInitShortContext $context);

	/**
	 * Visit a parse tree produced by the `IfInitAssign` labeled alternative
	 * in {@see GolampiParser::ifInit()}.
	 *
	 * @param Context\IfInitAssignContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitIfInitAssign(Context\IfInitAssignContext $context);

	/**
	 * Visit a parse tree produced by the `ForInfinite` labeled alternative
	 * in {@see GolampiParser::forStmt()}.
	 *
	 * @param Context\ForInfiniteContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitForInfinite(Context\ForInfiniteContext $context);

	/**
	 * Visit a parse tree produced by the `ForClassic` labeled alternative
	 * in {@see GolampiParser::forStmt()}.
	 *
	 * @param Context\ForClassicContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitForClassic(Context\ForClassicContext $context);

	/**
	 * Visit a parse tree produced by the `ForWhile` labeled alternative
	 * in {@see GolampiParser::forStmt()}.
	 *
	 * @param Context\ForWhileContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitForWhile(Context\ForWhileContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::forClause()}.
	 *
	 * @param Context\ForClauseContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitForClause(Context\ForClauseContext $context);

	/**
	 * Visit a parse tree produced by the `ForInitShort` labeled alternative
	 * in {@see GolampiParser::forInit()}.
	 *
	 * @param Context\ForInitShortContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitForInitShort(Context\ForInitShortContext $context);

	/**
	 * Visit a parse tree produced by the `ForInitAssign` labeled alternative
	 * in {@see GolampiParser::forInit()}.
	 *
	 * @param Context\ForInitAssignContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitForInitAssign(Context\ForInitAssignContext $context);

	/**
	 * Visit a parse tree produced by the `ForInitEmpty` labeled alternative
	 * in {@see GolampiParser::forInit()}.
	 *
	 * @param Context\ForInitEmptyContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitForInitEmpty(Context\ForInitEmptyContext $context);

	/**
	 * Visit a parse tree produced by the `ForPostIncDec` labeled alternative
	 * in {@see GolampiParser::forPost()}.
	 *
	 * @param Context\ForPostIncDecContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitForPostIncDec(Context\ForPostIncDecContext $context);

	/**
	 * Visit a parse tree produced by the `ForPostAugAssign` labeled alternative
	 * in {@see GolampiParser::forPost()}.
	 *
	 * @param Context\ForPostAugAssignContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitForPostAugAssign(Context\ForPostAugAssignContext $context);

	/**
	 * Visit a parse tree produced by the `ForPostAssign` labeled alternative
	 * in {@see GolampiParser::forPost()}.
	 *
	 * @param Context\ForPostAssignContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitForPostAssign(Context\ForPostAssignContext $context);

	/**
	 * Visit a parse tree produced by the `ForPostEmpty` labeled alternative
	 * in {@see GolampiParser::forPost()}.
	 *
	 * @param Context\ForPostEmptyContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitForPostEmpty(Context\ForPostEmptyContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::switchStmt()}.
	 *
	 * @param Context\SwitchStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitSwitchStmt(Context\SwitchStmtContext $context);

	/**
	 * Visit a parse tree produced by the `SwitchCase` labeled alternative
	 * in {@see GolampiParser::caseClause()}.
	 *
	 * @param Context\SwitchCaseContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitSwitchCase(Context\SwitchCaseContext $context);

	/**
	 * Visit a parse tree produced by the `SwitchDefault` labeled alternative
	 * in {@see GolampiParser::caseClause()}.
	 *
	 * @param Context\SwitchDefaultContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitSwitchDefault(Context\SwitchDefaultContext $context);

	/**
	 * Visit a parse tree produced by the `ReturnWithValue` labeled alternative
	 * in {@see GolampiParser::returnStmt()}.
	 *
	 * @param Context\ReturnWithValueContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitReturnWithValue(Context\ReturnWithValueContext $context);

	/**
	 * Visit a parse tree produced by the `ReturnVoid` labeled alternative
	 * in {@see GolampiParser::returnStmt()}.
	 *
	 * @param Context\ReturnVoidContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitReturnVoid(Context\ReturnVoidContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::exprStmt()}.
	 *
	 * @param Context\ExprStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitExprStmt(Context\ExprStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::exprList()}.
	 *
	 * @param Context\ExprListContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitExprList(Context\ExprListContext $context);

	/**
	 * Visit a parse tree produced by the `PrimaryExprRule` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\PrimaryExprRuleContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitPrimaryExprRule(Context\PrimaryExprRuleContext $context);

	/**
	 * Visit a parse tree produced by the `AndExpr` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\AndExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAndExpr(Context\AndExprContext $context);

	/**
	 * Visit a parse tree produced by the `RangeNotInExpr` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\RangeNotInExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitRangeNotInExpr(Context\RangeNotInExprContext $context);

	/**
	 * Visit a parse tree produced by the `UnaryMinus` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\UnaryMinusContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitUnaryMinus(Context\UnaryMinusContext $context);

	/**
	 * Visit a parse tree produced by the `RelationalExpr` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\RelationalExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitRelationalExpr(Context\RelationalExprContext $context);

	/**
	 * Visit a parse tree produced by the `OrExpr` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\OrExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitOrExpr(Context\OrExprContext $context);

	/**
	 * Visit a parse tree produced by the `MultiplicativeExpr` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\MultiplicativeExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitMultiplicativeExpr(Context\MultiplicativeExprContext $context);

	/**
	 * Visit a parse tree produced by the `UnaryNot` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\UnaryNotContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitUnaryNot(Context\UnaryNotContext $context);

	/**
	 * Visit a parse tree produced by the `AdditiveExpr` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\AdditiveExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAdditiveExpr(Context\AdditiveExprContext $context);

	/**
	 * Visit a parse tree produced by the `PipeExpr` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\PipeExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitPipeExpr(Context\PipeExprContext $context);

	/**
	 * Visit a parse tree produced by the `AddressOf` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\AddressOfContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAddressOf(Context\AddressOfContext $context);

	/**
	 * Visit a parse tree produced by the `RangeInExpr` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\RangeInExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitRangeInExpr(Context\RangeInExprContext $context);

	/**
	 * Visit a parse tree produced by the `Deref` labeled alternative
	 * in {@see GolampiParser::expr()}.
	 *
	 * @param Context\DerefContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitDeref(Context\DerefContext $context);

	/**
	 * Visit a parse tree produced by the `OperandExpr` labeled alternative
	 * in {@see GolampiParser::primaryExpr()}.
	 *
	 * @param Context\OperandExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitOperandExpr(Context\OperandExprContext $context);

	/**
	 * Visit a parse tree produced by the `CallExpr` labeled alternative
	 * in {@see GolampiParser::primaryExpr()}.
	 *
	 * @param Context\CallExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitCallExpr(Context\CallExprContext $context);

	/**
	 * Visit a parse tree produced by the `IndexExpr` labeled alternative
	 * in {@see GolampiParser::primaryExpr()}.
	 *
	 * @param Context\IndexExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitIndexExpr(Context\IndexExprContext $context);

	/**
	 * Visit a parse tree produced by the `MethodCallExpr` labeled alternative
	 * in {@see GolampiParser::primaryExpr()}.
	 *
	 * @param Context\MethodCallExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitMethodCallExpr(Context\MethodCallExprContext $context);

	/**
	 * Visit a parse tree produced by the `LiteralOperand` labeled alternative
	 * in {@see GolampiParser::operand()}.
	 *
	 * @param Context\LiteralOperandContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitLiteralOperand(Context\LiteralOperandContext $context);

	/**
	 * Visit a parse tree produced by the `IdentOperand` labeled alternative
	 * in {@see GolampiParser::operand()}.
	 *
	 * @param Context\IdentOperandContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitIdentOperand(Context\IdentOperandContext $context);

	/**
	 * Visit a parse tree produced by the `ParenExpr` labeled alternative
	 * in {@see GolampiParser::operand()}.
	 *
	 * @param Context\ParenExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitParenExpr(Context\ParenExprContext $context);

	/**
	 * Visit a parse tree produced by the `IntLit` labeled alternative
	 * in {@see GolampiParser::literal()}.
	 *
	 * @param Context\IntLitContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitIntLit(Context\IntLitContext $context);

	/**
	 * Visit a parse tree produced by the `FloatLit` labeled alternative
	 * in {@see GolampiParser::literal()}.
	 *
	 * @param Context\FloatLitContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitFloatLit(Context\FloatLitContext $context);

	/**
	 * Visit a parse tree produced by the `BoolLit` labeled alternative
	 * in {@see GolampiParser::literal()}.
	 *
	 * @param Context\BoolLitContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitBoolLit(Context\BoolLitContext $context);

	/**
	 * Visit a parse tree produced by the `RuneLit` labeled alternative
	 * in {@see GolampiParser::literal()}.
	 *
	 * @param Context\RuneLitContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitRuneLit(Context\RuneLitContext $context);

	/**
	 * Visit a parse tree produced by the `StringLit` labeled alternative
	 * in {@see GolampiParser::literal()}.
	 *
	 * @param Context\StringLitContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitStringLit(Context\StringLitContext $context);

	/**
	 * Visit a parse tree produced by the `NilLit` labeled alternative
	 * in {@see GolampiParser::literal()}.
	 *
	 * @param Context\NilLitContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitNilLit(Context\NilLitContext $context);

	/**
	 * Visit a parse tree produced by the `ArrayLiteral` labeled alternative
	 * in {@see GolampiParser::literal()}.
	 *
	 * @param Context\ArrayLiteralContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitArrayLiteral(Context\ArrayLiteralContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::arrayLit()}.
	 *
	 * @param Context\ArrayLitContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitArrayLit(Context\ArrayLitContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::arrayElements()}.
	 *
	 * @param Context\ArrayElementsContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitArrayElements(Context\ArrayElementsContext $context);

	/**
	 * Visit a parse tree produced by the `ExplicitArrayElement` labeled alternative
	 * in {@see GolampiParser::arrayElement()}.
	 *
	 * @param Context\ExplicitArrayElementContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitExplicitArrayElement(Context\ExplicitArrayElementContext $context);

	/**
	 * Visit a parse tree produced by the `ImplicitArrayElement` labeled alternative
	 * in {@see GolampiParser::arrayElement()}.
	 *
	 * @param Context\ImplicitArrayElementContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitImplicitArrayElement(Context\ImplicitArrayElementContext $context);

	/**
	 * Visit a parse tree produced by the `ExprArrayElement` labeled alternative
	 * in {@see GolampiParser::arrayElement()}.
	 *
	 * @param Context\ExprArrayElementContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitExprArrayElement(Context\ExprArrayElementContext $context);

	/**
	 * Visit a parse tree produced by the `TypePrimitive` labeled alternative
	 * in {@see GolampiParser::type_()}.
	 *
	 * @param Context\TypePrimitiveContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitTypePrimitive(Context\TypePrimitiveContext $context);

	/**
	 * Visit a parse tree produced by the `TypePointer` labeled alternative
	 * in {@see GolampiParser::type_()}.
	 *
	 * @param Context\TypePointerContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitTypePointer(Context\TypePointerContext $context);

	/**
	 * Visit a parse tree produced by the `TypeSlice` labeled alternative
	 * in {@see GolampiParser::type_()}.
	 *
	 * @param Context\TypeSliceContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitTypeSlice(Context\TypeSliceContext $context);

	/**
	 * Visit a parse tree produced by the `TypeArray` labeled alternative
	 * in {@see GolampiParser::type_()}.
	 *
	 * @param Context\TypeArrayContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitTypeArray(Context\TypeArrayContext $context);

	/**
	 * Visit a parse tree produced by the `MultiDimArrayType` labeled alternative
	 * in {@see GolampiParser::arrayType()}.
	 *
	 * @param Context\MultiDimArrayTypeContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitMultiDimArrayType(Context\MultiDimArrayTypeContext $context);

	/**
	 * Visit a parse tree produced by the `BaseDimArrayType` labeled alternative
	 * in {@see GolampiParser::arrayType()}.
	 *
	 * @param Context\BaseDimArrayTypeContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitBaseDimArrayType(Context\BaseDimArrayTypeContext $context);

	/**
	 * Visit a parse tree produced by the `SliceMultiDimType` labeled alternative
	 * in {@see GolampiParser::arrayType()}.
	 *
	 * @param Context\SliceMultiDimTypeContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitSliceMultiDimType(Context\SliceMultiDimTypeContext $context);

	/**
	 * Visit a parse tree produced by the `SliceBaseType` labeled alternative
	 * in {@see GolampiParser::arrayType()}.
	 *
	 * @param Context\SliceBaseTypeContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitSliceBaseType(Context\SliceBaseTypeContext $context);

	/**
	 * Visit a parse tree produced by the `Int32Type` labeled alternative
	 * in {@see GolampiParser::primitiveType()}.
	 *
	 * @param Context\Int32TypeContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitInt32Type(Context\Int32TypeContext $context);

	/**
	 * Visit a parse tree produced by the `Float32Type` labeled alternative
	 * in {@see GolampiParser::primitiveType()}.
	 *
	 * @param Context\Float32TypeContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitFloat32Type(Context\Float32TypeContext $context);

	/**
	 * Visit a parse tree produced by the `BoolType` labeled alternative
	 * in {@see GolampiParser::primitiveType()}.
	 *
	 * @param Context\BoolTypeContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitBoolType(Context\BoolTypeContext $context);

	/**
	 * Visit a parse tree produced by the `RuneType` labeled alternative
	 * in {@see GolampiParser::primitiveType()}.
	 *
	 * @param Context\RuneTypeContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitRuneType(Context\RuneTypeContext $context);

	/**
	 * Visit a parse tree produced by the `StringType` labeled alternative
	 * in {@see GolampiParser::primitiveType()}.
	 *
	 * @param Context\StringTypeContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitStringType(Context\StringTypeContext $context);
}