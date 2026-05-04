// Generated from /home/luisrmdev/Escritorio/Desarrollo/Proyecto2/src/Golampi.g4 by ANTLR 4.13.1
import org.antlr.v4.runtime.tree.ParseTreeListener;

/**
 * This interface defines a complete listener for a parse tree produced by
 * {@link GolampiParser}.
 */
public interface GolampiListener extends ParseTreeListener {
	/**
	 * Enter a parse tree produced by {@link GolampiParser#program}.
	 * @param ctx the parse tree
	 */
	void enterProgram(GolampiParser.ProgramContext ctx);
	/**
	 * Exit a parse tree produced by {@link GolampiParser#program}.
	 * @param ctx the parse tree
	 */
	void exitProgram(GolampiParser.ProgramContext ctx);
	/**
	 * Enter a parse tree produced by {@link GolampiParser#topDecl}.
	 * @param ctx the parse tree
	 */
	void enterTopDecl(GolampiParser.TopDeclContext ctx);
	/**
	 * Exit a parse tree produced by {@link GolampiParser#topDecl}.
	 * @param ctx the parse tree
	 */
	void exitTopDecl(GolampiParser.TopDeclContext ctx);
	/**
	 * Enter a parse tree produced by {@link GolampiParser#funcDecl}.
	 * @param ctx the parse tree
	 */
	void enterFuncDecl(GolampiParser.FuncDeclContext ctx);
	/**
	 * Exit a parse tree produced by {@link GolampiParser#funcDecl}.
	 * @param ctx the parse tree
	 */
	void exitFuncDecl(GolampiParser.FuncDeclContext ctx);
	/**
	 * Enter a parse tree produced by {@link GolampiParser#returnType}.
	 * @param ctx the parse tree
	 */
	void enterReturnType(GolampiParser.ReturnTypeContext ctx);
	/**
	 * Exit a parse tree produced by {@link GolampiParser#returnType}.
	 * @param ctx the parse tree
	 */
	void exitReturnType(GolampiParser.ReturnTypeContext ctx);
	/**
	 * Enter a parse tree produced by {@link GolampiParser#typeList}.
	 * @param ctx the parse tree
	 */
	void enterTypeList(GolampiParser.TypeListContext ctx);
	/**
	 * Exit a parse tree produced by {@link GolampiParser#typeList}.
	 * @param ctx the parse tree
	 */
	void exitTypeList(GolampiParser.TypeListContext ctx);
	/**
	 * Enter a parse tree produced by {@link GolampiParser#paramList}.
	 * @param ctx the parse tree
	 */
	void enterParamList(GolampiParser.ParamListContext ctx);
	/**
	 * Exit a parse tree produced by {@link GolampiParser#paramList}.
	 * @param ctx the parse tree
	 */
	void exitParamList(GolampiParser.ParamListContext ctx);
	/**
	 * Enter a parse tree produced by {@link GolampiParser#param}.
	 * @param ctx the parse tree
	 */
	void enterParam(GolampiParser.ParamContext ctx);
	/**
	 * Exit a parse tree produced by {@link GolampiParser#param}.
	 * @param ctx the parse tree
	 */
	void exitParam(GolampiParser.ParamContext ctx);
	/**
	 * Enter a parse tree produced by {@link GolampiParser#block}.
	 * @param ctx the parse tree
	 */
	void enterBlock(GolampiParser.BlockContext ctx);
	/**
	 * Exit a parse tree produced by {@link GolampiParser#block}.
	 * @param ctx the parse tree
	 */
	void exitBlock(GolampiParser.BlockContext ctx);
	/**
	 * Enter a parse tree produced by the {@code StmtVarDecl}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void enterStmtVarDecl(GolampiParser.StmtVarDeclContext ctx);
	/**
	 * Exit a parse tree produced by the {@code StmtVarDecl}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void exitStmtVarDecl(GolampiParser.StmtVarDeclContext ctx);
	/**
	 * Enter a parse tree produced by the {@code StmtConstDecl}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void enterStmtConstDecl(GolampiParser.StmtConstDeclContext ctx);
	/**
	 * Exit a parse tree produced by the {@code StmtConstDecl}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void exitStmtConstDecl(GolampiParser.StmtConstDeclContext ctx);
	/**
	 * Enter a parse tree produced by the {@code StmtShortVarDecl}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void enterStmtShortVarDecl(GolampiParser.StmtShortVarDeclContext ctx);
	/**
	 * Exit a parse tree produced by the {@code StmtShortVarDecl}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void exitStmtShortVarDecl(GolampiParser.StmtShortVarDeclContext ctx);
	/**
	 * Enter a parse tree produced by the {@code StmtAssign}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void enterStmtAssign(GolampiParser.StmtAssignContext ctx);
	/**
	 * Exit a parse tree produced by the {@code StmtAssign}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void exitStmtAssign(GolampiParser.StmtAssignContext ctx);
	/**
	 * Enter a parse tree produced by the {@code StmtAugAssign}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void enterStmtAugAssign(GolampiParser.StmtAugAssignContext ctx);
	/**
	 * Exit a parse tree produced by the {@code StmtAugAssign}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void exitStmtAugAssign(GolampiParser.StmtAugAssignContext ctx);
	/**
	 * Enter a parse tree produced by the {@code StmtIncDec}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void enterStmtIncDec(GolampiParser.StmtIncDecContext ctx);
	/**
	 * Exit a parse tree produced by the {@code StmtIncDec}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void exitStmtIncDec(GolampiParser.StmtIncDecContext ctx);
	/**
	 * Enter a parse tree produced by the {@code StmtIf}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void enterStmtIf(GolampiParser.StmtIfContext ctx);
	/**
	 * Exit a parse tree produced by the {@code StmtIf}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void exitStmtIf(GolampiParser.StmtIfContext ctx);
	/**
	 * Enter a parse tree produced by the {@code StmtFor}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void enterStmtFor(GolampiParser.StmtForContext ctx);
	/**
	 * Exit a parse tree produced by the {@code StmtFor}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void exitStmtFor(GolampiParser.StmtForContext ctx);
	/**
	 * Enter a parse tree produced by the {@code StmtSwitch}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void enterStmtSwitch(GolampiParser.StmtSwitchContext ctx);
	/**
	 * Exit a parse tree produced by the {@code StmtSwitch}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void exitStmtSwitch(GolampiParser.StmtSwitchContext ctx);
	/**
	 * Enter a parse tree produced by the {@code StmtReturn}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void enterStmtReturn(GolampiParser.StmtReturnContext ctx);
	/**
	 * Exit a parse tree produced by the {@code StmtReturn}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void exitStmtReturn(GolampiParser.StmtReturnContext ctx);
	/**
	 * Enter a parse tree produced by the {@code StmtBreak}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void enterStmtBreak(GolampiParser.StmtBreakContext ctx);
	/**
	 * Exit a parse tree produced by the {@code StmtBreak}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void exitStmtBreak(GolampiParser.StmtBreakContext ctx);
	/**
	 * Enter a parse tree produced by the {@code StmtContinue}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void enterStmtContinue(GolampiParser.StmtContinueContext ctx);
	/**
	 * Exit a parse tree produced by the {@code StmtContinue}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void exitStmtContinue(GolampiParser.StmtContinueContext ctx);
	/**
	 * Enter a parse tree produced by the {@code StmtExpr}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void enterStmtExpr(GolampiParser.StmtExprContext ctx);
	/**
	 * Exit a parse tree produced by the {@code StmtExpr}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void exitStmtExpr(GolampiParser.StmtExprContext ctx);
	/**
	 * Enter a parse tree produced by the {@code StmtBlock}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void enterStmtBlock(GolampiParser.StmtBlockContext ctx);
	/**
	 * Exit a parse tree produced by the {@code StmtBlock}
	 * labeled alternative in {@link GolampiParser#stmt}.
	 * @param ctx the parse tree
	 */
	void exitStmtBlock(GolampiParser.StmtBlockContext ctx);
	/**
	 * Enter a parse tree produced by {@link GolampiParser#varDecl}.
	 * @param ctx the parse tree
	 */
	void enterVarDecl(GolampiParser.VarDeclContext ctx);
	/**
	 * Exit a parse tree produced by {@link GolampiParser#varDecl}.
	 * @param ctx the parse tree
	 */
	void exitVarDecl(GolampiParser.VarDeclContext ctx);
	/**
	 * Enter a parse tree produced by {@link GolampiParser#constDecl}.
	 * @param ctx the parse tree
	 */
	void enterConstDecl(GolampiParser.ConstDeclContext ctx);
	/**
	 * Exit a parse tree produced by {@link GolampiParser#constDecl}.
	 * @param ctx the parse tree
	 */
	void exitConstDecl(GolampiParser.ConstDeclContext ctx);
	/**
	 * Enter a parse tree produced by {@link GolampiParser#idList}.
	 * @param ctx the parse tree
	 */
	void enterIdList(GolampiParser.IdListContext ctx);
	/**
	 * Exit a parse tree produced by {@link GolampiParser#idList}.
	 * @param ctx the parse tree
	 */
	void exitIdList(GolampiParser.IdListContext ctx);
	/**
	 * Enter a parse tree produced by {@link GolampiParser#shortVarDecl}.
	 * @param ctx the parse tree
	 */
	void enterShortVarDecl(GolampiParser.ShortVarDeclContext ctx);
	/**
	 * Exit a parse tree produced by {@link GolampiParser#shortVarDecl}.
	 * @param ctx the parse tree
	 */
	void exitShortVarDecl(GolampiParser.ShortVarDeclContext ctx);
	/**
	 * Enter a parse tree produced by {@link GolampiParser#assignStmt}.
	 * @param ctx the parse tree
	 */
	void enterAssignStmt(GolampiParser.AssignStmtContext ctx);
	/**
	 * Exit a parse tree produced by {@link GolampiParser#assignStmt}.
	 * @param ctx the parse tree
	 */
	void exitAssignStmt(GolampiParser.AssignStmtContext ctx);
	/**
	 * Enter a parse tree produced by {@link GolampiParser#lvalueList}.
	 * @param ctx the parse tree
	 */
	void enterLvalueList(GolampiParser.LvalueListContext ctx);
	/**
	 * Exit a parse tree produced by {@link GolampiParser#lvalueList}.
	 * @param ctx the parse tree
	 */
	void exitLvalueList(GolampiParser.LvalueListContext ctx);
	/**
	 * Enter a parse tree produced by the {@code DerefLvalue}
	 * labeled alternative in {@link GolampiParser#lvalue}.
	 * @param ctx the parse tree
	 */
	void enterDerefLvalue(GolampiParser.DerefLvalueContext ctx);
	/**
	 * Exit a parse tree produced by the {@code DerefLvalue}
	 * labeled alternative in {@link GolampiParser#lvalue}.
	 * @param ctx the parse tree
	 */
	void exitDerefLvalue(GolampiParser.DerefLvalueContext ctx);
	/**
	 * Enter a parse tree produced by the {@code IndexLvalue}
	 * labeled alternative in {@link GolampiParser#lvalue}.
	 * @param ctx the parse tree
	 */
	void enterIndexLvalue(GolampiParser.IndexLvalueContext ctx);
	/**
	 * Exit a parse tree produced by the {@code IndexLvalue}
	 * labeled alternative in {@link GolampiParser#lvalue}.
	 * @param ctx the parse tree
	 */
	void exitIndexLvalue(GolampiParser.IndexLvalueContext ctx);
	/**
	 * Enter a parse tree produced by the {@code SimpleLvalue}
	 * labeled alternative in {@link GolampiParser#lvalue}.
	 * @param ctx the parse tree
	 */
	void enterSimpleLvalue(GolampiParser.SimpleLvalueContext ctx);
	/**
	 * Exit a parse tree produced by the {@code SimpleLvalue}
	 * labeled alternative in {@link GolampiParser#lvalue}.
	 * @param ctx the parse tree
	 */
	void exitSimpleLvalue(GolampiParser.SimpleLvalueContext ctx);
	/**
	 * Enter a parse tree produced by {@link GolampiParser#augAssignStmt}.
	 * @param ctx the parse tree
	 */
	void enterAugAssignStmt(GolampiParser.AugAssignStmtContext ctx);
	/**
	 * Exit a parse tree produced by {@link GolampiParser#augAssignStmt}.
	 * @param ctx the parse tree
	 */
	void exitAugAssignStmt(GolampiParser.AugAssignStmtContext ctx);
	/**
	 * Enter a parse tree produced by {@link GolampiParser#incDecStmt}.
	 * @param ctx the parse tree
	 */
	void enterIncDecStmt(GolampiParser.IncDecStmtContext ctx);
	/**
	 * Exit a parse tree produced by {@link GolampiParser#incDecStmt}.
	 * @param ctx the parse tree
	 */
	void exitIncDecStmt(GolampiParser.IncDecStmtContext ctx);
	/**
	 * Enter a parse tree produced by {@link GolampiParser#ifStmt}.
	 * @param ctx the parse tree
	 */
	void enterIfStmt(GolampiParser.IfStmtContext ctx);
	/**
	 * Exit a parse tree produced by {@link GolampiParser#ifStmt}.
	 * @param ctx the parse tree
	 */
	void exitIfStmt(GolampiParser.IfStmtContext ctx);
	/**
	 * Enter a parse tree produced by the {@code IfInitVar}
	 * labeled alternative in {@link GolampiParser#ifInit}.
	 * @param ctx the parse tree
	 */
	void enterIfInitVar(GolampiParser.IfInitVarContext ctx);
	/**
	 * Exit a parse tree produced by the {@code IfInitVar}
	 * labeled alternative in {@link GolampiParser#ifInit}.
	 * @param ctx the parse tree
	 */
	void exitIfInitVar(GolampiParser.IfInitVarContext ctx);
	/**
	 * Enter a parse tree produced by the {@code IfInitShort}
	 * labeled alternative in {@link GolampiParser#ifInit}.
	 * @param ctx the parse tree
	 */
	void enterIfInitShort(GolampiParser.IfInitShortContext ctx);
	/**
	 * Exit a parse tree produced by the {@code IfInitShort}
	 * labeled alternative in {@link GolampiParser#ifInit}.
	 * @param ctx the parse tree
	 */
	void exitIfInitShort(GolampiParser.IfInitShortContext ctx);
	/**
	 * Enter a parse tree produced by the {@code IfInitAssign}
	 * labeled alternative in {@link GolampiParser#ifInit}.
	 * @param ctx the parse tree
	 */
	void enterIfInitAssign(GolampiParser.IfInitAssignContext ctx);
	/**
	 * Exit a parse tree produced by the {@code IfInitAssign}
	 * labeled alternative in {@link GolampiParser#ifInit}.
	 * @param ctx the parse tree
	 */
	void exitIfInitAssign(GolampiParser.IfInitAssignContext ctx);
	/**
	 * Enter a parse tree produced by the {@code ForInfinite}
	 * labeled alternative in {@link GolampiParser#forStmt}.
	 * @param ctx the parse tree
	 */
	void enterForInfinite(GolampiParser.ForInfiniteContext ctx);
	/**
	 * Exit a parse tree produced by the {@code ForInfinite}
	 * labeled alternative in {@link GolampiParser#forStmt}.
	 * @param ctx the parse tree
	 */
	void exitForInfinite(GolampiParser.ForInfiniteContext ctx);
	/**
	 * Enter a parse tree produced by the {@code ForClassic}
	 * labeled alternative in {@link GolampiParser#forStmt}.
	 * @param ctx the parse tree
	 */
	void enterForClassic(GolampiParser.ForClassicContext ctx);
	/**
	 * Exit a parse tree produced by the {@code ForClassic}
	 * labeled alternative in {@link GolampiParser#forStmt}.
	 * @param ctx the parse tree
	 */
	void exitForClassic(GolampiParser.ForClassicContext ctx);
	/**
	 * Enter a parse tree produced by the {@code ForWhile}
	 * labeled alternative in {@link GolampiParser#forStmt}.
	 * @param ctx the parse tree
	 */
	void enterForWhile(GolampiParser.ForWhileContext ctx);
	/**
	 * Exit a parse tree produced by the {@code ForWhile}
	 * labeled alternative in {@link GolampiParser#forStmt}.
	 * @param ctx the parse tree
	 */
	void exitForWhile(GolampiParser.ForWhileContext ctx);
	/**
	 * Enter a parse tree produced by {@link GolampiParser#forClause}.
	 * @param ctx the parse tree
	 */
	void enterForClause(GolampiParser.ForClauseContext ctx);
	/**
	 * Exit a parse tree produced by {@link GolampiParser#forClause}.
	 * @param ctx the parse tree
	 */
	void exitForClause(GolampiParser.ForClauseContext ctx);
	/**
	 * Enter a parse tree produced by the {@code ForInitShort}
	 * labeled alternative in {@link GolampiParser#forInit}.
	 * @param ctx the parse tree
	 */
	void enterForInitShort(GolampiParser.ForInitShortContext ctx);
	/**
	 * Exit a parse tree produced by the {@code ForInitShort}
	 * labeled alternative in {@link GolampiParser#forInit}.
	 * @param ctx the parse tree
	 */
	void exitForInitShort(GolampiParser.ForInitShortContext ctx);
	/**
	 * Enter a parse tree produced by the {@code ForInitAssign}
	 * labeled alternative in {@link GolampiParser#forInit}.
	 * @param ctx the parse tree
	 */
	void enterForInitAssign(GolampiParser.ForInitAssignContext ctx);
	/**
	 * Exit a parse tree produced by the {@code ForInitAssign}
	 * labeled alternative in {@link GolampiParser#forInit}.
	 * @param ctx the parse tree
	 */
	void exitForInitAssign(GolampiParser.ForInitAssignContext ctx);
	/**
	 * Enter a parse tree produced by the {@code ForInitEmpty}
	 * labeled alternative in {@link GolampiParser#forInit}.
	 * @param ctx the parse tree
	 */
	void enterForInitEmpty(GolampiParser.ForInitEmptyContext ctx);
	/**
	 * Exit a parse tree produced by the {@code ForInitEmpty}
	 * labeled alternative in {@link GolampiParser#forInit}.
	 * @param ctx the parse tree
	 */
	void exitForInitEmpty(GolampiParser.ForInitEmptyContext ctx);
	/**
	 * Enter a parse tree produced by the {@code ForPostIncDec}
	 * labeled alternative in {@link GolampiParser#forPost}.
	 * @param ctx the parse tree
	 */
	void enterForPostIncDec(GolampiParser.ForPostIncDecContext ctx);
	/**
	 * Exit a parse tree produced by the {@code ForPostIncDec}
	 * labeled alternative in {@link GolampiParser#forPost}.
	 * @param ctx the parse tree
	 */
	void exitForPostIncDec(GolampiParser.ForPostIncDecContext ctx);
	/**
	 * Enter a parse tree produced by the {@code ForPostAugAssign}
	 * labeled alternative in {@link GolampiParser#forPost}.
	 * @param ctx the parse tree
	 */
	void enterForPostAugAssign(GolampiParser.ForPostAugAssignContext ctx);
	/**
	 * Exit a parse tree produced by the {@code ForPostAugAssign}
	 * labeled alternative in {@link GolampiParser#forPost}.
	 * @param ctx the parse tree
	 */
	void exitForPostAugAssign(GolampiParser.ForPostAugAssignContext ctx);
	/**
	 * Enter a parse tree produced by the {@code ForPostAssign}
	 * labeled alternative in {@link GolampiParser#forPost}.
	 * @param ctx the parse tree
	 */
	void enterForPostAssign(GolampiParser.ForPostAssignContext ctx);
	/**
	 * Exit a parse tree produced by the {@code ForPostAssign}
	 * labeled alternative in {@link GolampiParser#forPost}.
	 * @param ctx the parse tree
	 */
	void exitForPostAssign(GolampiParser.ForPostAssignContext ctx);
	/**
	 * Enter a parse tree produced by the {@code ForPostEmpty}
	 * labeled alternative in {@link GolampiParser#forPost}.
	 * @param ctx the parse tree
	 */
	void enterForPostEmpty(GolampiParser.ForPostEmptyContext ctx);
	/**
	 * Exit a parse tree produced by the {@code ForPostEmpty}
	 * labeled alternative in {@link GolampiParser#forPost}.
	 * @param ctx the parse tree
	 */
	void exitForPostEmpty(GolampiParser.ForPostEmptyContext ctx);
	/**
	 * Enter a parse tree produced by {@link GolampiParser#switchStmt}.
	 * @param ctx the parse tree
	 */
	void enterSwitchStmt(GolampiParser.SwitchStmtContext ctx);
	/**
	 * Exit a parse tree produced by {@link GolampiParser#switchStmt}.
	 * @param ctx the parse tree
	 */
	void exitSwitchStmt(GolampiParser.SwitchStmtContext ctx);
	/**
	 * Enter a parse tree produced by the {@code SwitchCase}
	 * labeled alternative in {@link GolampiParser#caseClause}.
	 * @param ctx the parse tree
	 */
	void enterSwitchCase(GolampiParser.SwitchCaseContext ctx);
	/**
	 * Exit a parse tree produced by the {@code SwitchCase}
	 * labeled alternative in {@link GolampiParser#caseClause}.
	 * @param ctx the parse tree
	 */
	void exitSwitchCase(GolampiParser.SwitchCaseContext ctx);
	/**
	 * Enter a parse tree produced by the {@code SwitchDefault}
	 * labeled alternative in {@link GolampiParser#caseClause}.
	 * @param ctx the parse tree
	 */
	void enterSwitchDefault(GolampiParser.SwitchDefaultContext ctx);
	/**
	 * Exit a parse tree produced by the {@code SwitchDefault}
	 * labeled alternative in {@link GolampiParser#caseClause}.
	 * @param ctx the parse tree
	 */
	void exitSwitchDefault(GolampiParser.SwitchDefaultContext ctx);
	/**
	 * Enter a parse tree produced by the {@code ReturnWithValue}
	 * labeled alternative in {@link GolampiParser#returnStmt}.
	 * @param ctx the parse tree
	 */
	void enterReturnWithValue(GolampiParser.ReturnWithValueContext ctx);
	/**
	 * Exit a parse tree produced by the {@code ReturnWithValue}
	 * labeled alternative in {@link GolampiParser#returnStmt}.
	 * @param ctx the parse tree
	 */
	void exitReturnWithValue(GolampiParser.ReturnWithValueContext ctx);
	/**
	 * Enter a parse tree produced by the {@code ReturnVoid}
	 * labeled alternative in {@link GolampiParser#returnStmt}.
	 * @param ctx the parse tree
	 */
	void enterReturnVoid(GolampiParser.ReturnVoidContext ctx);
	/**
	 * Exit a parse tree produced by the {@code ReturnVoid}
	 * labeled alternative in {@link GolampiParser#returnStmt}.
	 * @param ctx the parse tree
	 */
	void exitReturnVoid(GolampiParser.ReturnVoidContext ctx);
	/**
	 * Enter a parse tree produced by {@link GolampiParser#exprStmt}.
	 * @param ctx the parse tree
	 */
	void enterExprStmt(GolampiParser.ExprStmtContext ctx);
	/**
	 * Exit a parse tree produced by {@link GolampiParser#exprStmt}.
	 * @param ctx the parse tree
	 */
	void exitExprStmt(GolampiParser.ExprStmtContext ctx);
	/**
	 * Enter a parse tree produced by {@link GolampiParser#exprList}.
	 * @param ctx the parse tree
	 */
	void enterExprList(GolampiParser.ExprListContext ctx);
	/**
	 * Exit a parse tree produced by {@link GolampiParser#exprList}.
	 * @param ctx the parse tree
	 */
	void exitExprList(GolampiParser.ExprListContext ctx);
	/**
	 * Enter a parse tree produced by the {@code PrimaryExprRule}
	 * labeled alternative in {@link GolampiParser#expr}.
	 * @param ctx the parse tree
	 */
	void enterPrimaryExprRule(GolampiParser.PrimaryExprRuleContext ctx);
	/**
	 * Exit a parse tree produced by the {@code PrimaryExprRule}
	 * labeled alternative in {@link GolampiParser#expr}.
	 * @param ctx the parse tree
	 */
	void exitPrimaryExprRule(GolampiParser.PrimaryExprRuleContext ctx);
	/**
	 * Enter a parse tree produced by the {@code AndExpr}
	 * labeled alternative in {@link GolampiParser#expr}.
	 * @param ctx the parse tree
	 */
	void enterAndExpr(GolampiParser.AndExprContext ctx);
	/**
	 * Exit a parse tree produced by the {@code AndExpr}
	 * labeled alternative in {@link GolampiParser#expr}.
	 * @param ctx the parse tree
	 */
	void exitAndExpr(GolampiParser.AndExprContext ctx);
	/**
	 * Enter a parse tree produced by the {@code MultiplicativeExpr}
	 * labeled alternative in {@link GolampiParser#expr}.
	 * @param ctx the parse tree
	 */
	void enterMultiplicativeExpr(GolampiParser.MultiplicativeExprContext ctx);
	/**
	 * Exit a parse tree produced by the {@code MultiplicativeExpr}
	 * labeled alternative in {@link GolampiParser#expr}.
	 * @param ctx the parse tree
	 */
	void exitMultiplicativeExpr(GolampiParser.MultiplicativeExprContext ctx);
	/**
	 * Enter a parse tree produced by the {@code UnaryNot}
	 * labeled alternative in {@link GolampiParser#expr}.
	 * @param ctx the parse tree
	 */
	void enterUnaryNot(GolampiParser.UnaryNotContext ctx);
	/**
	 * Exit a parse tree produced by the {@code UnaryNot}
	 * labeled alternative in {@link GolampiParser#expr}.
	 * @param ctx the parse tree
	 */
	void exitUnaryNot(GolampiParser.UnaryNotContext ctx);
	/**
	 * Enter a parse tree produced by the {@code AdditiveExpr}
	 * labeled alternative in {@link GolampiParser#expr}.
	 * @param ctx the parse tree
	 */
	void enterAdditiveExpr(GolampiParser.AdditiveExprContext ctx);
	/**
	 * Exit a parse tree produced by the {@code AdditiveExpr}
	 * labeled alternative in {@link GolampiParser#expr}.
	 * @param ctx the parse tree
	 */
	void exitAdditiveExpr(GolampiParser.AdditiveExprContext ctx);
	/**
	 * Enter a parse tree produced by the {@code AddressOf}
	 * labeled alternative in {@link GolampiParser#expr}.
	 * @param ctx the parse tree
	 */
	void enterAddressOf(GolampiParser.AddressOfContext ctx);
	/**
	 * Exit a parse tree produced by the {@code AddressOf}
	 * labeled alternative in {@link GolampiParser#expr}.
	 * @param ctx the parse tree
	 */
	void exitAddressOf(GolampiParser.AddressOfContext ctx);
	/**
	 * Enter a parse tree produced by the {@code UnaryMinus}
	 * labeled alternative in {@link GolampiParser#expr}.
	 * @param ctx the parse tree
	 */
	void enterUnaryMinus(GolampiParser.UnaryMinusContext ctx);
	/**
	 * Exit a parse tree produced by the {@code UnaryMinus}
	 * labeled alternative in {@link GolampiParser#expr}.
	 * @param ctx the parse tree
	 */
	void exitUnaryMinus(GolampiParser.UnaryMinusContext ctx);
	/**
	 * Enter a parse tree produced by the {@code RelationalExpr}
	 * labeled alternative in {@link GolampiParser#expr}.
	 * @param ctx the parse tree
	 */
	void enterRelationalExpr(GolampiParser.RelationalExprContext ctx);
	/**
	 * Exit a parse tree produced by the {@code RelationalExpr}
	 * labeled alternative in {@link GolampiParser#expr}.
	 * @param ctx the parse tree
	 */
	void exitRelationalExpr(GolampiParser.RelationalExprContext ctx);
	/**
	 * Enter a parse tree produced by the {@code OrExpr}
	 * labeled alternative in {@link GolampiParser#expr}.
	 * @param ctx the parse tree
	 */
	void enterOrExpr(GolampiParser.OrExprContext ctx);
	/**
	 * Exit a parse tree produced by the {@code OrExpr}
	 * labeled alternative in {@link GolampiParser#expr}.
	 * @param ctx the parse tree
	 */
	void exitOrExpr(GolampiParser.OrExprContext ctx);
	/**
	 * Enter a parse tree produced by the {@code Deref}
	 * labeled alternative in {@link GolampiParser#expr}.
	 * @param ctx the parse tree
	 */
	void enterDeref(GolampiParser.DerefContext ctx);
	/**
	 * Exit a parse tree produced by the {@code Deref}
	 * labeled alternative in {@link GolampiParser#expr}.
	 * @param ctx the parse tree
	 */
	void exitDeref(GolampiParser.DerefContext ctx);
	/**
	 * Enter a parse tree produced by the {@code OperandExpr}
	 * labeled alternative in {@link GolampiParser#primaryExpr}.
	 * @param ctx the parse tree
	 */
	void enterOperandExpr(GolampiParser.OperandExprContext ctx);
	/**
	 * Exit a parse tree produced by the {@code OperandExpr}
	 * labeled alternative in {@link GolampiParser#primaryExpr}.
	 * @param ctx the parse tree
	 */
	void exitOperandExpr(GolampiParser.OperandExprContext ctx);
	/**
	 * Enter a parse tree produced by the {@code CallExpr}
	 * labeled alternative in {@link GolampiParser#primaryExpr}.
	 * @param ctx the parse tree
	 */
	void enterCallExpr(GolampiParser.CallExprContext ctx);
	/**
	 * Exit a parse tree produced by the {@code CallExpr}
	 * labeled alternative in {@link GolampiParser#primaryExpr}.
	 * @param ctx the parse tree
	 */
	void exitCallExpr(GolampiParser.CallExprContext ctx);
	/**
	 * Enter a parse tree produced by the {@code IndexExpr}
	 * labeled alternative in {@link GolampiParser#primaryExpr}.
	 * @param ctx the parse tree
	 */
	void enterIndexExpr(GolampiParser.IndexExprContext ctx);
	/**
	 * Exit a parse tree produced by the {@code IndexExpr}
	 * labeled alternative in {@link GolampiParser#primaryExpr}.
	 * @param ctx the parse tree
	 */
	void exitIndexExpr(GolampiParser.IndexExprContext ctx);
	/**
	 * Enter a parse tree produced by the {@code MethodCallExpr}
	 * labeled alternative in {@link GolampiParser#primaryExpr}.
	 * @param ctx the parse tree
	 */
	void enterMethodCallExpr(GolampiParser.MethodCallExprContext ctx);
	/**
	 * Exit a parse tree produced by the {@code MethodCallExpr}
	 * labeled alternative in {@link GolampiParser#primaryExpr}.
	 * @param ctx the parse tree
	 */
	void exitMethodCallExpr(GolampiParser.MethodCallExprContext ctx);
	/**
	 * Enter a parse tree produced by the {@code LiteralOperand}
	 * labeled alternative in {@link GolampiParser#operand}.
	 * @param ctx the parse tree
	 */
	void enterLiteralOperand(GolampiParser.LiteralOperandContext ctx);
	/**
	 * Exit a parse tree produced by the {@code LiteralOperand}
	 * labeled alternative in {@link GolampiParser#operand}.
	 * @param ctx the parse tree
	 */
	void exitLiteralOperand(GolampiParser.LiteralOperandContext ctx);
	/**
	 * Enter a parse tree produced by the {@code IdentOperand}
	 * labeled alternative in {@link GolampiParser#operand}.
	 * @param ctx the parse tree
	 */
	void enterIdentOperand(GolampiParser.IdentOperandContext ctx);
	/**
	 * Exit a parse tree produced by the {@code IdentOperand}
	 * labeled alternative in {@link GolampiParser#operand}.
	 * @param ctx the parse tree
	 */
	void exitIdentOperand(GolampiParser.IdentOperandContext ctx);
	/**
	 * Enter a parse tree produced by the {@code ParenExpr}
	 * labeled alternative in {@link GolampiParser#operand}.
	 * @param ctx the parse tree
	 */
	void enterParenExpr(GolampiParser.ParenExprContext ctx);
	/**
	 * Exit a parse tree produced by the {@code ParenExpr}
	 * labeled alternative in {@link GolampiParser#operand}.
	 * @param ctx the parse tree
	 */
	void exitParenExpr(GolampiParser.ParenExprContext ctx);
	/**
	 * Enter a parse tree produced by the {@code IntLit}
	 * labeled alternative in {@link GolampiParser#literal}.
	 * @param ctx the parse tree
	 */
	void enterIntLit(GolampiParser.IntLitContext ctx);
	/**
	 * Exit a parse tree produced by the {@code IntLit}
	 * labeled alternative in {@link GolampiParser#literal}.
	 * @param ctx the parse tree
	 */
	void exitIntLit(GolampiParser.IntLitContext ctx);
	/**
	 * Enter a parse tree produced by the {@code FloatLit}
	 * labeled alternative in {@link GolampiParser#literal}.
	 * @param ctx the parse tree
	 */
	void enterFloatLit(GolampiParser.FloatLitContext ctx);
	/**
	 * Exit a parse tree produced by the {@code FloatLit}
	 * labeled alternative in {@link GolampiParser#literal}.
	 * @param ctx the parse tree
	 */
	void exitFloatLit(GolampiParser.FloatLitContext ctx);
	/**
	 * Enter a parse tree produced by the {@code BoolLit}
	 * labeled alternative in {@link GolampiParser#literal}.
	 * @param ctx the parse tree
	 */
	void enterBoolLit(GolampiParser.BoolLitContext ctx);
	/**
	 * Exit a parse tree produced by the {@code BoolLit}
	 * labeled alternative in {@link GolampiParser#literal}.
	 * @param ctx the parse tree
	 */
	void exitBoolLit(GolampiParser.BoolLitContext ctx);
	/**
	 * Enter a parse tree produced by the {@code RuneLit}
	 * labeled alternative in {@link GolampiParser#literal}.
	 * @param ctx the parse tree
	 */
	void enterRuneLit(GolampiParser.RuneLitContext ctx);
	/**
	 * Exit a parse tree produced by the {@code RuneLit}
	 * labeled alternative in {@link GolampiParser#literal}.
	 * @param ctx the parse tree
	 */
	void exitRuneLit(GolampiParser.RuneLitContext ctx);
	/**
	 * Enter a parse tree produced by the {@code StringLit}
	 * labeled alternative in {@link GolampiParser#literal}.
	 * @param ctx the parse tree
	 */
	void enterStringLit(GolampiParser.StringLitContext ctx);
	/**
	 * Exit a parse tree produced by the {@code StringLit}
	 * labeled alternative in {@link GolampiParser#literal}.
	 * @param ctx the parse tree
	 */
	void exitStringLit(GolampiParser.StringLitContext ctx);
	/**
	 * Enter a parse tree produced by the {@code NilLit}
	 * labeled alternative in {@link GolampiParser#literal}.
	 * @param ctx the parse tree
	 */
	void enterNilLit(GolampiParser.NilLitContext ctx);
	/**
	 * Exit a parse tree produced by the {@code NilLit}
	 * labeled alternative in {@link GolampiParser#literal}.
	 * @param ctx the parse tree
	 */
	void exitNilLit(GolampiParser.NilLitContext ctx);
	/**
	 * Enter a parse tree produced by the {@code ArrayLiteral}
	 * labeled alternative in {@link GolampiParser#literal}.
	 * @param ctx the parse tree
	 */
	void enterArrayLiteral(GolampiParser.ArrayLiteralContext ctx);
	/**
	 * Exit a parse tree produced by the {@code ArrayLiteral}
	 * labeled alternative in {@link GolampiParser#literal}.
	 * @param ctx the parse tree
	 */
	void exitArrayLiteral(GolampiParser.ArrayLiteralContext ctx);
	/**
	 * Enter a parse tree produced by {@link GolampiParser#arrayLit}.
	 * @param ctx the parse tree
	 */
	void enterArrayLit(GolampiParser.ArrayLitContext ctx);
	/**
	 * Exit a parse tree produced by {@link GolampiParser#arrayLit}.
	 * @param ctx the parse tree
	 */
	void exitArrayLit(GolampiParser.ArrayLitContext ctx);
	/**
	 * Enter a parse tree produced by {@link GolampiParser#arrayElements}.
	 * @param ctx the parse tree
	 */
	void enterArrayElements(GolampiParser.ArrayElementsContext ctx);
	/**
	 * Exit a parse tree produced by {@link GolampiParser#arrayElements}.
	 * @param ctx the parse tree
	 */
	void exitArrayElements(GolampiParser.ArrayElementsContext ctx);
	/**
	 * Enter a parse tree produced by the {@code ExplicitArrayElement}
	 * labeled alternative in {@link GolampiParser#arrayElement}.
	 * @param ctx the parse tree
	 */
	void enterExplicitArrayElement(GolampiParser.ExplicitArrayElementContext ctx);
	/**
	 * Exit a parse tree produced by the {@code ExplicitArrayElement}
	 * labeled alternative in {@link GolampiParser#arrayElement}.
	 * @param ctx the parse tree
	 */
	void exitExplicitArrayElement(GolampiParser.ExplicitArrayElementContext ctx);
	/**
	 * Enter a parse tree produced by the {@code ImplicitArrayElement}
	 * labeled alternative in {@link GolampiParser#arrayElement}.
	 * @param ctx the parse tree
	 */
	void enterImplicitArrayElement(GolampiParser.ImplicitArrayElementContext ctx);
	/**
	 * Exit a parse tree produced by the {@code ImplicitArrayElement}
	 * labeled alternative in {@link GolampiParser#arrayElement}.
	 * @param ctx the parse tree
	 */
	void exitImplicitArrayElement(GolampiParser.ImplicitArrayElementContext ctx);
	/**
	 * Enter a parse tree produced by the {@code ExprArrayElement}
	 * labeled alternative in {@link GolampiParser#arrayElement}.
	 * @param ctx the parse tree
	 */
	void enterExprArrayElement(GolampiParser.ExprArrayElementContext ctx);
	/**
	 * Exit a parse tree produced by the {@code ExprArrayElement}
	 * labeled alternative in {@link GolampiParser#arrayElement}.
	 * @param ctx the parse tree
	 */
	void exitExprArrayElement(GolampiParser.ExprArrayElementContext ctx);
	/**
	 * Enter a parse tree produced by the {@code TypePrimitive}
	 * labeled alternative in {@link GolampiParser#type_}.
	 * @param ctx the parse tree
	 */
	void enterTypePrimitive(GolampiParser.TypePrimitiveContext ctx);
	/**
	 * Exit a parse tree produced by the {@code TypePrimitive}
	 * labeled alternative in {@link GolampiParser#type_}.
	 * @param ctx the parse tree
	 */
	void exitTypePrimitive(GolampiParser.TypePrimitiveContext ctx);
	/**
	 * Enter a parse tree produced by the {@code TypePointer}
	 * labeled alternative in {@link GolampiParser#type_}.
	 * @param ctx the parse tree
	 */
	void enterTypePointer(GolampiParser.TypePointerContext ctx);
	/**
	 * Exit a parse tree produced by the {@code TypePointer}
	 * labeled alternative in {@link GolampiParser#type_}.
	 * @param ctx the parse tree
	 */
	void exitTypePointer(GolampiParser.TypePointerContext ctx);
	/**
	 * Enter a parse tree produced by the {@code TypeSlice}
	 * labeled alternative in {@link GolampiParser#type_}.
	 * @param ctx the parse tree
	 */
	void enterTypeSlice(GolampiParser.TypeSliceContext ctx);
	/**
	 * Exit a parse tree produced by the {@code TypeSlice}
	 * labeled alternative in {@link GolampiParser#type_}.
	 * @param ctx the parse tree
	 */
	void exitTypeSlice(GolampiParser.TypeSliceContext ctx);
	/**
	 * Enter a parse tree produced by the {@code TypeArray}
	 * labeled alternative in {@link GolampiParser#type_}.
	 * @param ctx the parse tree
	 */
	void enterTypeArray(GolampiParser.TypeArrayContext ctx);
	/**
	 * Exit a parse tree produced by the {@code TypeArray}
	 * labeled alternative in {@link GolampiParser#type_}.
	 * @param ctx the parse tree
	 */
	void exitTypeArray(GolampiParser.TypeArrayContext ctx);
	/**
	 * Enter a parse tree produced by the {@code MultiDimArrayType}
	 * labeled alternative in {@link GolampiParser#arrayType}.
	 * @param ctx the parse tree
	 */
	void enterMultiDimArrayType(GolampiParser.MultiDimArrayTypeContext ctx);
	/**
	 * Exit a parse tree produced by the {@code MultiDimArrayType}
	 * labeled alternative in {@link GolampiParser#arrayType}.
	 * @param ctx the parse tree
	 */
	void exitMultiDimArrayType(GolampiParser.MultiDimArrayTypeContext ctx);
	/**
	 * Enter a parse tree produced by the {@code BaseDimArrayType}
	 * labeled alternative in {@link GolampiParser#arrayType}.
	 * @param ctx the parse tree
	 */
	void enterBaseDimArrayType(GolampiParser.BaseDimArrayTypeContext ctx);
	/**
	 * Exit a parse tree produced by the {@code BaseDimArrayType}
	 * labeled alternative in {@link GolampiParser#arrayType}.
	 * @param ctx the parse tree
	 */
	void exitBaseDimArrayType(GolampiParser.BaseDimArrayTypeContext ctx);
	/**
	 * Enter a parse tree produced by the {@code SliceMultiDimType}
	 * labeled alternative in {@link GolampiParser#arrayType}.
	 * @param ctx the parse tree
	 */
	void enterSliceMultiDimType(GolampiParser.SliceMultiDimTypeContext ctx);
	/**
	 * Exit a parse tree produced by the {@code SliceMultiDimType}
	 * labeled alternative in {@link GolampiParser#arrayType}.
	 * @param ctx the parse tree
	 */
	void exitSliceMultiDimType(GolampiParser.SliceMultiDimTypeContext ctx);
	/**
	 * Enter a parse tree produced by the {@code SliceBaseType}
	 * labeled alternative in {@link GolampiParser#arrayType}.
	 * @param ctx the parse tree
	 */
	void enterSliceBaseType(GolampiParser.SliceBaseTypeContext ctx);
	/**
	 * Exit a parse tree produced by the {@code SliceBaseType}
	 * labeled alternative in {@link GolampiParser#arrayType}.
	 * @param ctx the parse tree
	 */
	void exitSliceBaseType(GolampiParser.SliceBaseTypeContext ctx);
	/**
	 * Enter a parse tree produced by the {@code Int32Type}
	 * labeled alternative in {@link GolampiParser#primitiveType}.
	 * @param ctx the parse tree
	 */
	void enterInt32Type(GolampiParser.Int32TypeContext ctx);
	/**
	 * Exit a parse tree produced by the {@code Int32Type}
	 * labeled alternative in {@link GolampiParser#primitiveType}.
	 * @param ctx the parse tree
	 */
	void exitInt32Type(GolampiParser.Int32TypeContext ctx);
	/**
	 * Enter a parse tree produced by the {@code Float32Type}
	 * labeled alternative in {@link GolampiParser#primitiveType}.
	 * @param ctx the parse tree
	 */
	void enterFloat32Type(GolampiParser.Float32TypeContext ctx);
	/**
	 * Exit a parse tree produced by the {@code Float32Type}
	 * labeled alternative in {@link GolampiParser#primitiveType}.
	 * @param ctx the parse tree
	 */
	void exitFloat32Type(GolampiParser.Float32TypeContext ctx);
	/**
	 * Enter a parse tree produced by the {@code BoolType}
	 * labeled alternative in {@link GolampiParser#primitiveType}.
	 * @param ctx the parse tree
	 */
	void enterBoolType(GolampiParser.BoolTypeContext ctx);
	/**
	 * Exit a parse tree produced by the {@code BoolType}
	 * labeled alternative in {@link GolampiParser#primitiveType}.
	 * @param ctx the parse tree
	 */
	void exitBoolType(GolampiParser.BoolTypeContext ctx);
	/**
	 * Enter a parse tree produced by the {@code RuneType}
	 * labeled alternative in {@link GolampiParser#primitiveType}.
	 * @param ctx the parse tree
	 */
	void enterRuneType(GolampiParser.RuneTypeContext ctx);
	/**
	 * Exit a parse tree produced by the {@code RuneType}
	 * labeled alternative in {@link GolampiParser#primitiveType}.
	 * @param ctx the parse tree
	 */
	void exitRuneType(GolampiParser.RuneTypeContext ctx);
	/**
	 * Enter a parse tree produced by the {@code StringType}
	 * labeled alternative in {@link GolampiParser#primitiveType}.
	 * @param ctx the parse tree
	 */
	void enterStringType(GolampiParser.StringTypeContext ctx);
	/**
	 * Exit a parse tree produced by the {@code StringType}
	 * labeled alternative in {@link GolampiParser#primitiveType}.
	 * @param ctx the parse tree
	 */
	void exitStringType(GolampiParser.StringTypeContext ctx);
}