// Generated from /home/luisrmdev/Escritorio/Desarrollo/Proyecto2/src/Golampi.g4 by ANTLR 4.13.1
import org.antlr.v4.runtime.atn.*;
import org.antlr.v4.runtime.dfa.DFA;
import org.antlr.v4.runtime.*;
import org.antlr.v4.runtime.misc.*;
import org.antlr.v4.runtime.tree.*;
import java.util.List;
import java.util.Iterator;
import java.util.ArrayList;

@SuppressWarnings({"all", "warnings", "unchecked", "unused", "cast", "CheckReturnValue"})
public class GolampiParser extends Parser {
	static { RuntimeMetaData.checkVersion("4.13.1", RuntimeMetaData.VERSION); }

	protected static final DFA[] _decisionToDFA;
	protected static final PredictionContextCache _sharedContextCache =
		new PredictionContextCache();
	public static final int
		VAR=1, CONST=2, FUNC=3, RETURN=4, IF=5, ELSE=6, FOR=7, SWITCH=8, CASE=9, 
		DEFAULT=10, BREAK=11, CONTINUE=12, IN=13, NOT=14, INT32=15, FLOAT32=16, 
		BOOL_TYPE=17, RUNE_TYPE=18, STRING_TYPE=19, BOOL_LIT=20, NIL=21, PLUS_ASSIGN=22, 
		MINUS_ASSIGN=23, STAR_ASSIGN=24, DIV_ASSIGN=25, DEFINE=26, INC=27, DEC=28, 
		AND=29, OR=30, EQ=31, NEQ=32, LE=33, GE=34, PIPE=35, RANGE=36, ASSIGN=37, 
		PLUS=38, MINUS=39, STAR=40, SLASH=41, PERCENT=42, BANG=43, LT=44, GT=45, 
		AMP=46, LPAREN=47, RPAREN=48, LBRACE=49, RBRACE=50, LBRACK=51, RBRACK=52, 
		COMMA=53, SEMI=54, COLON=55, DOT=56, FLOAT_LIT=57, INT_LIT=58, RUNE_LIT=59, 
		STRING_LIT=60, ID=61, WS=62, NEWLINE=63, LINE_COMMENT=64, BLOCK_COMMENT=65;
	public static final int
		RULE_program = 0, RULE_topDecl = 1, RULE_funcDecl = 2, RULE_returnType = 3, 
		RULE_typeList = 4, RULE_paramList = 5, RULE_param = 6, RULE_block = 7, 
		RULE_stmt = 8, RULE_varDecl = 9, RULE_constDecl = 10, RULE_idList = 11, 
		RULE_shortVarDecl = 12, RULE_assignStmt = 13, RULE_lvalueList = 14, RULE_lvalue = 15, 
		RULE_augAssignStmt = 16, RULE_incDecStmt = 17, RULE_ifStmt = 18, RULE_ifInit = 19, 
		RULE_forStmt = 20, RULE_forClause = 21, RULE_forInit = 22, RULE_forPost = 23, 
		RULE_switchStmt = 24, RULE_caseClause = 25, RULE_returnStmt = 26, RULE_exprStmt = 27, 
		RULE_exprList = 28, RULE_expr = 29, RULE_primaryExpr = 30, RULE_operand = 31, 
		RULE_literal = 32, RULE_arrayLit = 33, RULE_arrayElements = 34, RULE_arrayElement = 35, 
		RULE_type_ = 36, RULE_arrayType = 37, RULE_primitiveType = 38;
	private static String[] makeRuleNames() {
		return new String[] {
			"program", "topDecl", "funcDecl", "returnType", "typeList", "paramList", 
			"param", "block", "stmt", "varDecl", "constDecl", "idList", "shortVarDecl", 
			"assignStmt", "lvalueList", "lvalue", "augAssignStmt", "incDecStmt", 
			"ifStmt", "ifInit", "forStmt", "forClause", "forInit", "forPost", "switchStmt", 
			"caseClause", "returnStmt", "exprStmt", "exprList", "expr", "primaryExpr", 
			"operand", "literal", "arrayLit", "arrayElements", "arrayElement", "type_", 
			"arrayType", "primitiveType"
		};
	}
	public static final String[] ruleNames = makeRuleNames();

	private static String[] makeLiteralNames() {
		return new String[] {
			null, "'var'", "'const'", "'func'", "'return'", "'if'", "'else'", "'for'", 
			"'switch'", "'case'", "'default'", "'break'", "'continue'", "'in'", "'not'", 
			null, null, "'bool'", "'rune'", "'string'", null, "'nil'", "'+='", "'-='", 
			"'*='", "'/='", "':='", "'++'", "'--'", "'&&'", "'||'", "'=='", "'!='", 
			"'<='", "'>='", "'|>'", "'..'", "'='", "'+'", "'-'", "'*'", "'/'", "'%'", 
			"'!'", "'<'", "'>'", "'&'", "'('", "')'", "'{'", "'}'", "'['", "']'", 
			"','", "';'", "':'", "'.'"
		};
	}
	private static final String[] _LITERAL_NAMES = makeLiteralNames();
	private static String[] makeSymbolicNames() {
		return new String[] {
			null, "VAR", "CONST", "FUNC", "RETURN", "IF", "ELSE", "FOR", "SWITCH", 
			"CASE", "DEFAULT", "BREAK", "CONTINUE", "IN", "NOT", "INT32", "FLOAT32", 
			"BOOL_TYPE", "RUNE_TYPE", "STRING_TYPE", "BOOL_LIT", "NIL", "PLUS_ASSIGN", 
			"MINUS_ASSIGN", "STAR_ASSIGN", "DIV_ASSIGN", "DEFINE", "INC", "DEC", 
			"AND", "OR", "EQ", "NEQ", "LE", "GE", "PIPE", "RANGE", "ASSIGN", "PLUS", 
			"MINUS", "STAR", "SLASH", "PERCENT", "BANG", "LT", "GT", "AMP", "LPAREN", 
			"RPAREN", "LBRACE", "RBRACE", "LBRACK", "RBRACK", "COMMA", "SEMI", "COLON", 
			"DOT", "FLOAT_LIT", "INT_LIT", "RUNE_LIT", "STRING_LIT", "ID", "WS", 
			"NEWLINE", "LINE_COMMENT", "BLOCK_COMMENT"
		};
	}
	private static final String[] _SYMBOLIC_NAMES = makeSymbolicNames();
	public static final Vocabulary VOCABULARY = new VocabularyImpl(_LITERAL_NAMES, _SYMBOLIC_NAMES);

	/**
	 * @deprecated Use {@link #VOCABULARY} instead.
	 */
	@Deprecated
	public static final String[] tokenNames;
	static {
		tokenNames = new String[_SYMBOLIC_NAMES.length];
		for (int i = 0; i < tokenNames.length; i++) {
			tokenNames[i] = VOCABULARY.getLiteralName(i);
			if (tokenNames[i] == null) {
				tokenNames[i] = VOCABULARY.getSymbolicName(i);
			}

			if (tokenNames[i] == null) {
				tokenNames[i] = "<INVALID>";
			}
		}
	}

	@Override
	@Deprecated
	public String[] getTokenNames() {
		return tokenNames;
	}

	@Override

	public Vocabulary getVocabulary() {
		return VOCABULARY;
	}

	@Override
	public String getGrammarFileName() { return "Golampi.g4"; }

	@Override
	public String[] getRuleNames() { return ruleNames; }

	@Override
	public String getSerializedATN() { return _serializedATN; }

	@Override
	public ATN getATN() { return _ATN; }

	public GolampiParser(TokenStream input) {
		super(input);
		_interp = new ParserATNSimulator(this,_ATN,_decisionToDFA,_sharedContextCache);
	}

	@SuppressWarnings("CheckReturnValue")
	public static class ProgramContext extends ParserRuleContext {
		public TerminalNode EOF() { return getToken(GolampiParser.EOF, 0); }
		public List<TopDeclContext> topDecl() {
			return getRuleContexts(TopDeclContext.class);
		}
		public TopDeclContext topDecl(int i) {
			return getRuleContext(TopDeclContext.class,i);
		}
		public ProgramContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_program; }
	}

	public final ProgramContext program() throws RecognitionException {
		ProgramContext _localctx = new ProgramContext(_ctx, getState());
		enterRule(_localctx, 0, RULE_program);
		int _la;
		try {
			enterOuterAlt(_localctx, 1);
			{
			setState(81);
			_errHandler.sync(this);
			_la = _input.LA(1);
			while ((((_la) & ~0x3f) == 0 && ((1L << _la) & 14L) != 0)) {
				{
				{
				setState(78);
				topDecl();
				}
				}
				setState(83);
				_errHandler.sync(this);
				_la = _input.LA(1);
			}
			setState(84);
			match(EOF);
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class TopDeclContext extends ParserRuleContext {
		public FuncDeclContext funcDecl() {
			return getRuleContext(FuncDeclContext.class,0);
		}
		public VarDeclContext varDecl() {
			return getRuleContext(VarDeclContext.class,0);
		}
		public TerminalNode SEMI() { return getToken(GolampiParser.SEMI, 0); }
		public ConstDeclContext constDecl() {
			return getRuleContext(ConstDeclContext.class,0);
		}
		public TopDeclContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_topDecl; }
	}

	public final TopDeclContext topDecl() throws RecognitionException {
		TopDeclContext _localctx = new TopDeclContext(_ctx, getState());
		enterRule(_localctx, 2, RULE_topDecl);
		int _la;
		try {
			setState(95);
			_errHandler.sync(this);
			switch (_input.LA(1)) {
			case FUNC:
				enterOuterAlt(_localctx, 1);
				{
				setState(86);
				funcDecl();
				}
				break;
			case VAR:
				enterOuterAlt(_localctx, 2);
				{
				setState(87);
				varDecl();
				setState(89);
				_errHandler.sync(this);
				_la = _input.LA(1);
				if (_la==SEMI) {
					{
					setState(88);
					match(SEMI);
					}
				}

				}
				break;
			case CONST:
				enterOuterAlt(_localctx, 3);
				{
				setState(91);
				constDecl();
				setState(93);
				_errHandler.sync(this);
				_la = _input.LA(1);
				if (_la==SEMI) {
					{
					setState(92);
					match(SEMI);
					}
				}

				}
				break;
			default:
				throw new NoViableAltException(this);
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class FuncDeclContext extends ParserRuleContext {
		public TerminalNode FUNC() { return getToken(GolampiParser.FUNC, 0); }
		public TerminalNode ID() { return getToken(GolampiParser.ID, 0); }
		public TerminalNode LPAREN() { return getToken(GolampiParser.LPAREN, 0); }
		public TerminalNode RPAREN() { return getToken(GolampiParser.RPAREN, 0); }
		public BlockContext block() {
			return getRuleContext(BlockContext.class,0);
		}
		public ParamListContext paramList() {
			return getRuleContext(ParamListContext.class,0);
		}
		public ReturnTypeContext returnType() {
			return getRuleContext(ReturnTypeContext.class,0);
		}
		public FuncDeclContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_funcDecl; }
	}

	public final FuncDeclContext funcDecl() throws RecognitionException {
		FuncDeclContext _localctx = new FuncDeclContext(_ctx, getState());
		enterRule(_localctx, 4, RULE_funcDecl);
		int _la;
		try {
			enterOuterAlt(_localctx, 1);
			{
			setState(97);
			match(FUNC);
			setState(98);
			match(ID);
			setState(99);
			match(LPAREN);
			setState(101);
			_errHandler.sync(this);
			_la = _input.LA(1);
			if (_la==ID) {
				{
				setState(100);
				paramList();
				}
			}

			setState(103);
			match(RPAREN);
			setState(105);
			_errHandler.sync(this);
			_la = _input.LA(1);
			if ((((_la) & ~0x3f) == 0 && ((1L << _la) & 2393636814684160L) != 0)) {
				{
				setState(104);
				returnType();
				}
			}

			setState(107);
			block();
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class ReturnTypeContext extends ParserRuleContext {
		public Type_Context type_() {
			return getRuleContext(Type_Context.class,0);
		}
		public TerminalNode LPAREN() { return getToken(GolampiParser.LPAREN, 0); }
		public TypeListContext typeList() {
			return getRuleContext(TypeListContext.class,0);
		}
		public TerminalNode RPAREN() { return getToken(GolampiParser.RPAREN, 0); }
		public ReturnTypeContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_returnType; }
	}

	public final ReturnTypeContext returnType() throws RecognitionException {
		ReturnTypeContext _localctx = new ReturnTypeContext(_ctx, getState());
		enterRule(_localctx, 6, RULE_returnType);
		try {
			setState(114);
			_errHandler.sync(this);
			switch (_input.LA(1)) {
			case INT32:
			case FLOAT32:
			case BOOL_TYPE:
			case RUNE_TYPE:
			case STRING_TYPE:
			case STAR:
			case LBRACK:
				enterOuterAlt(_localctx, 1);
				{
				setState(109);
				type_();
				}
				break;
			case LPAREN:
				enterOuterAlt(_localctx, 2);
				{
				setState(110);
				match(LPAREN);
				setState(111);
				typeList();
				setState(112);
				match(RPAREN);
				}
				break;
			default:
				throw new NoViableAltException(this);
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class TypeListContext extends ParserRuleContext {
		public List<Type_Context> type_() {
			return getRuleContexts(Type_Context.class);
		}
		public Type_Context type_(int i) {
			return getRuleContext(Type_Context.class,i);
		}
		public List<TerminalNode> COMMA() { return getTokens(GolampiParser.COMMA); }
		public TerminalNode COMMA(int i) {
			return getToken(GolampiParser.COMMA, i);
		}
		public TypeListContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_typeList; }
	}

	public final TypeListContext typeList() throws RecognitionException {
		TypeListContext _localctx = new TypeListContext(_ctx, getState());
		enterRule(_localctx, 8, RULE_typeList);
		int _la;
		try {
			enterOuterAlt(_localctx, 1);
			{
			setState(116);
			type_();
			setState(121);
			_errHandler.sync(this);
			_la = _input.LA(1);
			while (_la==COMMA) {
				{
				{
				setState(117);
				match(COMMA);
				setState(118);
				type_();
				}
				}
				setState(123);
				_errHandler.sync(this);
				_la = _input.LA(1);
			}
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class ParamListContext extends ParserRuleContext {
		public List<ParamContext> param() {
			return getRuleContexts(ParamContext.class);
		}
		public ParamContext param(int i) {
			return getRuleContext(ParamContext.class,i);
		}
		public List<TerminalNode> COMMA() { return getTokens(GolampiParser.COMMA); }
		public TerminalNode COMMA(int i) {
			return getToken(GolampiParser.COMMA, i);
		}
		public ParamListContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_paramList; }
	}

	public final ParamListContext paramList() throws RecognitionException {
		ParamListContext _localctx = new ParamListContext(_ctx, getState());
		enterRule(_localctx, 10, RULE_paramList);
		int _la;
		try {
			enterOuterAlt(_localctx, 1);
			{
			setState(124);
			param();
			setState(129);
			_errHandler.sync(this);
			_la = _input.LA(1);
			while (_la==COMMA) {
				{
				{
				setState(125);
				match(COMMA);
				setState(126);
				param();
				}
				}
				setState(131);
				_errHandler.sync(this);
				_la = _input.LA(1);
			}
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class ParamContext extends ParserRuleContext {
		public TerminalNode ID() { return getToken(GolampiParser.ID, 0); }
		public Type_Context type_() {
			return getRuleContext(Type_Context.class,0);
		}
		public ParamContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_param; }
	}

	public final ParamContext param() throws RecognitionException {
		ParamContext _localctx = new ParamContext(_ctx, getState());
		enterRule(_localctx, 12, RULE_param);
		try {
			enterOuterAlt(_localctx, 1);
			{
			setState(132);
			match(ID);
			setState(133);
			type_();
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class BlockContext extends ParserRuleContext {
		public TerminalNode LBRACE() { return getToken(GolampiParser.LBRACE, 0); }
		public TerminalNode RBRACE() { return getToken(GolampiParser.RBRACE, 0); }
		public List<StmtContext> stmt() {
			return getRuleContexts(StmtContext.class);
		}
		public StmtContext stmt(int i) {
			return getRuleContext(StmtContext.class,i);
		}
		public BlockContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_block; }
	}

	public final BlockContext block() throws RecognitionException {
		BlockContext _localctx = new BlockContext(_ctx, getState());
		enterRule(_localctx, 14, RULE_block);
		int _la;
		try {
			enterOuterAlt(_localctx, 1);
			{
			setState(135);
			match(LBRACE);
			setState(139);
			_errHandler.sync(this);
			_la = _input.LA(1);
			while ((((_la) & ~0x3f) == 0 && ((1L << _la) & 4470607131714787766L) != 0)) {
				{
				{
				setState(136);
				stmt();
				}
				}
				setState(141);
				_errHandler.sync(this);
				_la = _input.LA(1);
			}
			setState(142);
			match(RBRACE);
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class StmtContext extends ParserRuleContext {
		public StmtContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_stmt; }
	 
		public StmtContext() { }
		public void copyFrom(StmtContext ctx) {
			super.copyFrom(ctx);
		}
	}
	@SuppressWarnings("CheckReturnValue")
	public static class StmtReturnContext extends StmtContext {
		public ReturnStmtContext returnStmt() {
			return getRuleContext(ReturnStmtContext.class,0);
		}
		public TerminalNode SEMI() { return getToken(GolampiParser.SEMI, 0); }
		public StmtReturnContext(StmtContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class StmtContinueContext extends StmtContext {
		public TerminalNode CONTINUE() { return getToken(GolampiParser.CONTINUE, 0); }
		public TerminalNode SEMI() { return getToken(GolampiParser.SEMI, 0); }
		public StmtContinueContext(StmtContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class StmtBlockContext extends StmtContext {
		public BlockContext block() {
			return getRuleContext(BlockContext.class,0);
		}
		public StmtBlockContext(StmtContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class StmtExprContext extends StmtContext {
		public ExprStmtContext exprStmt() {
			return getRuleContext(ExprStmtContext.class,0);
		}
		public TerminalNode SEMI() { return getToken(GolampiParser.SEMI, 0); }
		public StmtExprContext(StmtContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class StmtForContext extends StmtContext {
		public ForStmtContext forStmt() {
			return getRuleContext(ForStmtContext.class,0);
		}
		public StmtForContext(StmtContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class StmtAssignContext extends StmtContext {
		public AssignStmtContext assignStmt() {
			return getRuleContext(AssignStmtContext.class,0);
		}
		public TerminalNode SEMI() { return getToken(GolampiParser.SEMI, 0); }
		public StmtAssignContext(StmtContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class StmtVarDeclContext extends StmtContext {
		public VarDeclContext varDecl() {
			return getRuleContext(VarDeclContext.class,0);
		}
		public TerminalNode SEMI() { return getToken(GolampiParser.SEMI, 0); }
		public StmtVarDeclContext(StmtContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class StmtAugAssignContext extends StmtContext {
		public AugAssignStmtContext augAssignStmt() {
			return getRuleContext(AugAssignStmtContext.class,0);
		}
		public TerminalNode SEMI() { return getToken(GolampiParser.SEMI, 0); }
		public StmtAugAssignContext(StmtContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class StmtShortVarDeclContext extends StmtContext {
		public ShortVarDeclContext shortVarDecl() {
			return getRuleContext(ShortVarDeclContext.class,0);
		}
		public TerminalNode SEMI() { return getToken(GolampiParser.SEMI, 0); }
		public StmtShortVarDeclContext(StmtContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class StmtSwitchContext extends StmtContext {
		public SwitchStmtContext switchStmt() {
			return getRuleContext(SwitchStmtContext.class,0);
		}
		public StmtSwitchContext(StmtContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class StmtIfContext extends StmtContext {
		public IfStmtContext ifStmt() {
			return getRuleContext(IfStmtContext.class,0);
		}
		public StmtIfContext(StmtContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class StmtIncDecContext extends StmtContext {
		public IncDecStmtContext incDecStmt() {
			return getRuleContext(IncDecStmtContext.class,0);
		}
		public TerminalNode SEMI() { return getToken(GolampiParser.SEMI, 0); }
		public StmtIncDecContext(StmtContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class StmtBreakContext extends StmtContext {
		public TerminalNode BREAK() { return getToken(GolampiParser.BREAK, 0); }
		public TerminalNode SEMI() { return getToken(GolampiParser.SEMI, 0); }
		public StmtBreakContext(StmtContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class StmtConstDeclContext extends StmtContext {
		public ConstDeclContext constDecl() {
			return getRuleContext(ConstDeclContext.class,0);
		}
		public TerminalNode SEMI() { return getToken(GolampiParser.SEMI, 0); }
		public StmtConstDeclContext(StmtContext ctx) { copyFrom(ctx); }
	}

	public final StmtContext stmt() throws RecognitionException {
		StmtContext _localctx = new StmtContext(_ctx, getState());
		enterRule(_localctx, 16, RULE_stmt);
		int _la;
		try {
			setState(188);
			_errHandler.sync(this);
			switch ( getInterpreter().adaptivePredict(_input,20,_ctx) ) {
			case 1:
				_localctx = new StmtVarDeclContext(_localctx);
				enterOuterAlt(_localctx, 1);
				{
				setState(144);
				varDecl();
				setState(146);
				_errHandler.sync(this);
				_la = _input.LA(1);
				if (_la==SEMI) {
					{
					setState(145);
					match(SEMI);
					}
				}

				}
				break;
			case 2:
				_localctx = new StmtConstDeclContext(_localctx);
				enterOuterAlt(_localctx, 2);
				{
				setState(148);
				constDecl();
				setState(150);
				_errHandler.sync(this);
				_la = _input.LA(1);
				if (_la==SEMI) {
					{
					setState(149);
					match(SEMI);
					}
				}

				}
				break;
			case 3:
				_localctx = new StmtShortVarDeclContext(_localctx);
				enterOuterAlt(_localctx, 3);
				{
				setState(152);
				shortVarDecl();
				setState(154);
				_errHandler.sync(this);
				_la = _input.LA(1);
				if (_la==SEMI) {
					{
					setState(153);
					match(SEMI);
					}
				}

				}
				break;
			case 4:
				_localctx = new StmtAssignContext(_localctx);
				enterOuterAlt(_localctx, 4);
				{
				setState(156);
				assignStmt();
				setState(158);
				_errHandler.sync(this);
				_la = _input.LA(1);
				if (_la==SEMI) {
					{
					setState(157);
					match(SEMI);
					}
				}

				}
				break;
			case 5:
				_localctx = new StmtAugAssignContext(_localctx);
				enterOuterAlt(_localctx, 5);
				{
				setState(160);
				augAssignStmt();
				setState(162);
				_errHandler.sync(this);
				_la = _input.LA(1);
				if (_la==SEMI) {
					{
					setState(161);
					match(SEMI);
					}
				}

				}
				break;
			case 6:
				_localctx = new StmtIncDecContext(_localctx);
				enterOuterAlt(_localctx, 6);
				{
				setState(164);
				incDecStmt();
				setState(166);
				_errHandler.sync(this);
				_la = _input.LA(1);
				if (_la==SEMI) {
					{
					setState(165);
					match(SEMI);
					}
				}

				}
				break;
			case 7:
				_localctx = new StmtIfContext(_localctx);
				enterOuterAlt(_localctx, 7);
				{
				setState(168);
				ifStmt();
				}
				break;
			case 8:
				_localctx = new StmtForContext(_localctx);
				enterOuterAlt(_localctx, 8);
				{
				setState(169);
				forStmt();
				}
				break;
			case 9:
				_localctx = new StmtSwitchContext(_localctx);
				enterOuterAlt(_localctx, 9);
				{
				setState(170);
				switchStmt();
				}
				break;
			case 10:
				_localctx = new StmtReturnContext(_localctx);
				enterOuterAlt(_localctx, 10);
				{
				setState(171);
				returnStmt();
				setState(173);
				_errHandler.sync(this);
				_la = _input.LA(1);
				if (_la==SEMI) {
					{
					setState(172);
					match(SEMI);
					}
				}

				}
				break;
			case 11:
				_localctx = new StmtBreakContext(_localctx);
				enterOuterAlt(_localctx, 11);
				{
				setState(175);
				match(BREAK);
				setState(177);
				_errHandler.sync(this);
				_la = _input.LA(1);
				if (_la==SEMI) {
					{
					setState(176);
					match(SEMI);
					}
				}

				}
				break;
			case 12:
				_localctx = new StmtContinueContext(_localctx);
				enterOuterAlt(_localctx, 12);
				{
				setState(179);
				match(CONTINUE);
				setState(181);
				_errHandler.sync(this);
				_la = _input.LA(1);
				if (_la==SEMI) {
					{
					setState(180);
					match(SEMI);
					}
				}

				}
				break;
			case 13:
				_localctx = new StmtExprContext(_localctx);
				enterOuterAlt(_localctx, 13);
				{
				setState(183);
				exprStmt();
				setState(185);
				_errHandler.sync(this);
				_la = _input.LA(1);
				if (_la==SEMI) {
					{
					setState(184);
					match(SEMI);
					}
				}

				}
				break;
			case 14:
				_localctx = new StmtBlockContext(_localctx);
				enterOuterAlt(_localctx, 14);
				{
				setState(187);
				block();
				}
				break;
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class VarDeclContext extends ParserRuleContext {
		public TerminalNode VAR() { return getToken(GolampiParser.VAR, 0); }
		public IdListContext idList() {
			return getRuleContext(IdListContext.class,0);
		}
		public Type_Context type_() {
			return getRuleContext(Type_Context.class,0);
		}
		public TerminalNode ASSIGN() { return getToken(GolampiParser.ASSIGN, 0); }
		public ExprListContext exprList() {
			return getRuleContext(ExprListContext.class,0);
		}
		public VarDeclContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_varDecl; }
	}

	public final VarDeclContext varDecl() throws RecognitionException {
		VarDeclContext _localctx = new VarDeclContext(_ctx, getState());
		enterRule(_localctx, 18, RULE_varDecl);
		int _la;
		try {
			enterOuterAlt(_localctx, 1);
			{
			setState(190);
			match(VAR);
			setState(191);
			idList();
			setState(192);
			type_();
			setState(195);
			_errHandler.sync(this);
			_la = _input.LA(1);
			if (_la==ASSIGN) {
				{
				setState(193);
				match(ASSIGN);
				setState(194);
				exprList();
				}
			}

			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class ConstDeclContext extends ParserRuleContext {
		public TerminalNode CONST() { return getToken(GolampiParser.CONST, 0); }
		public TerminalNode ID() { return getToken(GolampiParser.ID, 0); }
		public Type_Context type_() {
			return getRuleContext(Type_Context.class,0);
		}
		public TerminalNode ASSIGN() { return getToken(GolampiParser.ASSIGN, 0); }
		public ExprContext expr() {
			return getRuleContext(ExprContext.class,0);
		}
		public ConstDeclContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_constDecl; }
	}

	public final ConstDeclContext constDecl() throws RecognitionException {
		ConstDeclContext _localctx = new ConstDeclContext(_ctx, getState());
		enterRule(_localctx, 20, RULE_constDecl);
		try {
			enterOuterAlt(_localctx, 1);
			{
			setState(197);
			match(CONST);
			setState(198);
			match(ID);
			setState(199);
			type_();
			setState(200);
			match(ASSIGN);
			setState(201);
			expr(0);
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class IdListContext extends ParserRuleContext {
		public List<TerminalNode> ID() { return getTokens(GolampiParser.ID); }
		public TerminalNode ID(int i) {
			return getToken(GolampiParser.ID, i);
		}
		public List<TerminalNode> COMMA() { return getTokens(GolampiParser.COMMA); }
		public TerminalNode COMMA(int i) {
			return getToken(GolampiParser.COMMA, i);
		}
		public IdListContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_idList; }
	}

	public final IdListContext idList() throws RecognitionException {
		IdListContext _localctx = new IdListContext(_ctx, getState());
		enterRule(_localctx, 22, RULE_idList);
		int _la;
		try {
			enterOuterAlt(_localctx, 1);
			{
			setState(203);
			match(ID);
			setState(208);
			_errHandler.sync(this);
			_la = _input.LA(1);
			while (_la==COMMA) {
				{
				{
				setState(204);
				match(COMMA);
				setState(205);
				match(ID);
				}
				}
				setState(210);
				_errHandler.sync(this);
				_la = _input.LA(1);
			}
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class ShortVarDeclContext extends ParserRuleContext {
		public IdListContext idList() {
			return getRuleContext(IdListContext.class,0);
		}
		public TerminalNode DEFINE() { return getToken(GolampiParser.DEFINE, 0); }
		public ExprListContext exprList() {
			return getRuleContext(ExprListContext.class,0);
		}
		public ShortVarDeclContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_shortVarDecl; }
	}

	public final ShortVarDeclContext shortVarDecl() throws RecognitionException {
		ShortVarDeclContext _localctx = new ShortVarDeclContext(_ctx, getState());
		enterRule(_localctx, 24, RULE_shortVarDecl);
		try {
			enterOuterAlt(_localctx, 1);
			{
			setState(211);
			idList();
			setState(212);
			match(DEFINE);
			setState(213);
			exprList();
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class AssignStmtContext extends ParserRuleContext {
		public LvalueListContext lvalueList() {
			return getRuleContext(LvalueListContext.class,0);
		}
		public TerminalNode ASSIGN() { return getToken(GolampiParser.ASSIGN, 0); }
		public ExprListContext exprList() {
			return getRuleContext(ExprListContext.class,0);
		}
		public AssignStmtContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_assignStmt; }
	}

	public final AssignStmtContext assignStmt() throws RecognitionException {
		AssignStmtContext _localctx = new AssignStmtContext(_ctx, getState());
		enterRule(_localctx, 26, RULE_assignStmt);
		try {
			enterOuterAlt(_localctx, 1);
			{
			setState(215);
			lvalueList();
			setState(216);
			match(ASSIGN);
			setState(217);
			exprList();
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class LvalueListContext extends ParserRuleContext {
		public List<LvalueContext> lvalue() {
			return getRuleContexts(LvalueContext.class);
		}
		public LvalueContext lvalue(int i) {
			return getRuleContext(LvalueContext.class,i);
		}
		public List<TerminalNode> COMMA() { return getTokens(GolampiParser.COMMA); }
		public TerminalNode COMMA(int i) {
			return getToken(GolampiParser.COMMA, i);
		}
		public LvalueListContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_lvalueList; }
	}

	public final LvalueListContext lvalueList() throws RecognitionException {
		LvalueListContext _localctx = new LvalueListContext(_ctx, getState());
		enterRule(_localctx, 28, RULE_lvalueList);
		int _la;
		try {
			enterOuterAlt(_localctx, 1);
			{
			setState(219);
			lvalue(0);
			setState(224);
			_errHandler.sync(this);
			_la = _input.LA(1);
			while (_la==COMMA) {
				{
				{
				setState(220);
				match(COMMA);
				setState(221);
				lvalue(0);
				}
				}
				setState(226);
				_errHandler.sync(this);
				_la = _input.LA(1);
			}
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class LvalueContext extends ParserRuleContext {
		public LvalueContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_lvalue; }
	 
		public LvalueContext() { }
		public void copyFrom(LvalueContext ctx) {
			super.copyFrom(ctx);
		}
	}
	@SuppressWarnings("CheckReturnValue")
	public static class DerefLvalueContext extends LvalueContext {
		public TerminalNode STAR() { return getToken(GolampiParser.STAR, 0); }
		public LvalueContext lvalue() {
			return getRuleContext(LvalueContext.class,0);
		}
		public DerefLvalueContext(LvalueContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class IndexLvalueContext extends LvalueContext {
		public LvalueContext lvalue() {
			return getRuleContext(LvalueContext.class,0);
		}
		public TerminalNode LBRACK() { return getToken(GolampiParser.LBRACK, 0); }
		public ExprContext expr() {
			return getRuleContext(ExprContext.class,0);
		}
		public TerminalNode RBRACK() { return getToken(GolampiParser.RBRACK, 0); }
		public IndexLvalueContext(LvalueContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class SimpleLvalueContext extends LvalueContext {
		public TerminalNode ID() { return getToken(GolampiParser.ID, 0); }
		public SimpleLvalueContext(LvalueContext ctx) { copyFrom(ctx); }
	}

	public final LvalueContext lvalue() throws RecognitionException {
		return lvalue(0);
	}

	private LvalueContext lvalue(int _p) throws RecognitionException {
		ParserRuleContext _parentctx = _ctx;
		int _parentState = getState();
		LvalueContext _localctx = new LvalueContext(_ctx, _parentState);
		LvalueContext _prevctx = _localctx;
		int _startState = 30;
		enterRecursionRule(_localctx, 30, RULE_lvalue, _p);
		try {
			int _alt;
			enterOuterAlt(_localctx, 1);
			{
			setState(231);
			_errHandler.sync(this);
			switch (_input.LA(1)) {
			case ID:
				{
				_localctx = new SimpleLvalueContext(_localctx);
				_ctx = _localctx;
				_prevctx = _localctx;

				setState(228);
				match(ID);
				}
				break;
			case STAR:
				{
				_localctx = new DerefLvalueContext(_localctx);
				_ctx = _localctx;
				_prevctx = _localctx;
				setState(229);
				match(STAR);
				setState(230);
				lvalue(1);
				}
				break;
			default:
				throw new NoViableAltException(this);
			}
			_ctx.stop = _input.LT(-1);
			setState(240);
			_errHandler.sync(this);
			_alt = getInterpreter().adaptivePredict(_input,25,_ctx);
			while ( _alt!=2 && _alt!=org.antlr.v4.runtime.atn.ATN.INVALID_ALT_NUMBER ) {
				if ( _alt==1 ) {
					if ( _parseListeners!=null ) triggerExitRuleEvent();
					_prevctx = _localctx;
					{
					{
					_localctx = new IndexLvalueContext(new LvalueContext(_parentctx, _parentState));
					pushNewRecursionContext(_localctx, _startState, RULE_lvalue);
					setState(233);
					if (!(precpred(_ctx, 2))) throw new FailedPredicateException(this, "precpred(_ctx, 2)");
					setState(234);
					match(LBRACK);
					setState(235);
					expr(0);
					setState(236);
					match(RBRACK);
					}
					} 
				}
				setState(242);
				_errHandler.sync(this);
				_alt = getInterpreter().adaptivePredict(_input,25,_ctx);
			}
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			unrollRecursionContexts(_parentctx);
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class AugAssignStmtContext extends ParserRuleContext {
		public Token op;
		public LvalueContext lvalue() {
			return getRuleContext(LvalueContext.class,0);
		}
		public ExprContext expr() {
			return getRuleContext(ExprContext.class,0);
		}
		public TerminalNode PLUS_ASSIGN() { return getToken(GolampiParser.PLUS_ASSIGN, 0); }
		public TerminalNode MINUS_ASSIGN() { return getToken(GolampiParser.MINUS_ASSIGN, 0); }
		public TerminalNode STAR_ASSIGN() { return getToken(GolampiParser.STAR_ASSIGN, 0); }
		public TerminalNode DIV_ASSIGN() { return getToken(GolampiParser.DIV_ASSIGN, 0); }
		public AugAssignStmtContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_augAssignStmt; }
	}

	public final AugAssignStmtContext augAssignStmt() throws RecognitionException {
		AugAssignStmtContext _localctx = new AugAssignStmtContext(_ctx, getState());
		enterRule(_localctx, 32, RULE_augAssignStmt);
		int _la;
		try {
			enterOuterAlt(_localctx, 1);
			{
			setState(243);
			lvalue(0);
			setState(244);
			((AugAssignStmtContext)_localctx).op = _input.LT(1);
			_la = _input.LA(1);
			if ( !((((_la) & ~0x3f) == 0 && ((1L << _la) & 62914560L) != 0)) ) {
				((AugAssignStmtContext)_localctx).op = (Token)_errHandler.recoverInline(this);
			}
			else {
				if ( _input.LA(1)==Token.EOF ) matchedEOF = true;
				_errHandler.reportMatch(this);
				consume();
			}
			setState(245);
			expr(0);
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class IncDecStmtContext extends ParserRuleContext {
		public Token op;
		public LvalueContext lvalue() {
			return getRuleContext(LvalueContext.class,0);
		}
		public TerminalNode INC() { return getToken(GolampiParser.INC, 0); }
		public TerminalNode DEC() { return getToken(GolampiParser.DEC, 0); }
		public IncDecStmtContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_incDecStmt; }
	}

	public final IncDecStmtContext incDecStmt() throws RecognitionException {
		IncDecStmtContext _localctx = new IncDecStmtContext(_ctx, getState());
		enterRule(_localctx, 34, RULE_incDecStmt);
		int _la;
		try {
			enterOuterAlt(_localctx, 1);
			{
			setState(247);
			lvalue(0);
			setState(248);
			((IncDecStmtContext)_localctx).op = _input.LT(1);
			_la = _input.LA(1);
			if ( !(_la==INC || _la==DEC) ) {
				((IncDecStmtContext)_localctx).op = (Token)_errHandler.recoverInline(this);
			}
			else {
				if ( _input.LA(1)==Token.EOF ) matchedEOF = true;
				_errHandler.reportMatch(this);
				consume();
			}
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class IfStmtContext extends ParserRuleContext {
		public TerminalNode IF() { return getToken(GolampiParser.IF, 0); }
		public IfInitContext ifInit() {
			return getRuleContext(IfInitContext.class,0);
		}
		public TerminalNode SEMI() { return getToken(GolampiParser.SEMI, 0); }
		public ExprContext expr() {
			return getRuleContext(ExprContext.class,0);
		}
		public List<BlockContext> block() {
			return getRuleContexts(BlockContext.class);
		}
		public BlockContext block(int i) {
			return getRuleContext(BlockContext.class,i);
		}
		public TerminalNode ELSE() { return getToken(GolampiParser.ELSE, 0); }
		public IfStmtContext ifStmt() {
			return getRuleContext(IfStmtContext.class,0);
		}
		public IfStmtContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_ifStmt; }
	}

	public final IfStmtContext ifStmt() throws RecognitionException {
		IfStmtContext _localctx = new IfStmtContext(_ctx, getState());
		enterRule(_localctx, 36, RULE_ifStmt);
		int _la;
		try {
			setState(272);
			_errHandler.sync(this);
			switch ( getInterpreter().adaptivePredict(_input,30,_ctx) ) {
			case 1:
				enterOuterAlt(_localctx, 1);
				{
				setState(250);
				match(IF);
				setState(251);
				ifInit();
				setState(252);
				match(SEMI);
				setState(253);
				expr(0);
				setState(254);
				block();
				setState(260);
				_errHandler.sync(this);
				_la = _input.LA(1);
				if (_la==ELSE) {
					{
					setState(255);
					match(ELSE);
					setState(258);
					_errHandler.sync(this);
					switch (_input.LA(1)) {
					case IF:
						{
						setState(256);
						ifStmt();
						}
						break;
					case LBRACE:
						{
						setState(257);
						block();
						}
						break;
					default:
						throw new NoViableAltException(this);
					}
					}
				}

				}
				break;
			case 2:
				enterOuterAlt(_localctx, 2);
				{
				setState(262);
				match(IF);
				setState(263);
				expr(0);
				setState(264);
				block();
				setState(270);
				_errHandler.sync(this);
				_la = _input.LA(1);
				if (_la==ELSE) {
					{
					setState(265);
					match(ELSE);
					setState(268);
					_errHandler.sync(this);
					switch (_input.LA(1)) {
					case IF:
						{
						setState(266);
						ifStmt();
						}
						break;
					case LBRACE:
						{
						setState(267);
						block();
						}
						break;
					default:
						throw new NoViableAltException(this);
					}
					}
				}

				}
				break;
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class IfInitContext extends ParserRuleContext {
		public IfInitContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_ifInit; }
	 
		public IfInitContext() { }
		public void copyFrom(IfInitContext ctx) {
			super.copyFrom(ctx);
		}
	}
	@SuppressWarnings("CheckReturnValue")
	public static class IfInitAssignContext extends IfInitContext {
		public AssignStmtContext assignStmt() {
			return getRuleContext(AssignStmtContext.class,0);
		}
		public IfInitAssignContext(IfInitContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class IfInitShortContext extends IfInitContext {
		public ShortVarDeclContext shortVarDecl() {
			return getRuleContext(ShortVarDeclContext.class,0);
		}
		public IfInitShortContext(IfInitContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class IfInitVarContext extends IfInitContext {
		public VarDeclContext varDecl() {
			return getRuleContext(VarDeclContext.class,0);
		}
		public IfInitVarContext(IfInitContext ctx) { copyFrom(ctx); }
	}

	public final IfInitContext ifInit() throws RecognitionException {
		IfInitContext _localctx = new IfInitContext(_ctx, getState());
		enterRule(_localctx, 38, RULE_ifInit);
		try {
			setState(277);
			_errHandler.sync(this);
			switch ( getInterpreter().adaptivePredict(_input,31,_ctx) ) {
			case 1:
				_localctx = new IfInitVarContext(_localctx);
				enterOuterAlt(_localctx, 1);
				{
				setState(274);
				varDecl();
				}
				break;
			case 2:
				_localctx = new IfInitShortContext(_localctx);
				enterOuterAlt(_localctx, 2);
				{
				setState(275);
				shortVarDecl();
				}
				break;
			case 3:
				_localctx = new IfInitAssignContext(_localctx);
				enterOuterAlt(_localctx, 3);
				{
				setState(276);
				assignStmt();
				}
				break;
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class ForStmtContext extends ParserRuleContext {
		public ForStmtContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_forStmt; }
	 
		public ForStmtContext() { }
		public void copyFrom(ForStmtContext ctx) {
			super.copyFrom(ctx);
		}
	}
	@SuppressWarnings("CheckReturnValue")
	public static class ForWhileContext extends ForStmtContext {
		public TerminalNode FOR() { return getToken(GolampiParser.FOR, 0); }
		public ExprContext expr() {
			return getRuleContext(ExprContext.class,0);
		}
		public BlockContext block() {
			return getRuleContext(BlockContext.class,0);
		}
		public ForWhileContext(ForStmtContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class ForClassicContext extends ForStmtContext {
		public TerminalNode FOR() { return getToken(GolampiParser.FOR, 0); }
		public ForClauseContext forClause() {
			return getRuleContext(ForClauseContext.class,0);
		}
		public BlockContext block() {
			return getRuleContext(BlockContext.class,0);
		}
		public ForClassicContext(ForStmtContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class ForInfiniteContext extends ForStmtContext {
		public TerminalNode FOR() { return getToken(GolampiParser.FOR, 0); }
		public BlockContext block() {
			return getRuleContext(BlockContext.class,0);
		}
		public ForInfiniteContext(ForStmtContext ctx) { copyFrom(ctx); }
	}

	public final ForStmtContext forStmt() throws RecognitionException {
		ForStmtContext _localctx = new ForStmtContext(_ctx, getState());
		enterRule(_localctx, 40, RULE_forStmt);
		try {
			setState(289);
			_errHandler.sync(this);
			switch ( getInterpreter().adaptivePredict(_input,32,_ctx) ) {
			case 1:
				_localctx = new ForInfiniteContext(_localctx);
				enterOuterAlt(_localctx, 1);
				{
				setState(279);
				match(FOR);
				setState(280);
				block();
				}
				break;
			case 2:
				_localctx = new ForClassicContext(_localctx);
				enterOuterAlt(_localctx, 2);
				{
				setState(281);
				match(FOR);
				setState(282);
				forClause();
				setState(283);
				block();
				}
				break;
			case 3:
				_localctx = new ForWhileContext(_localctx);
				enterOuterAlt(_localctx, 3);
				{
				setState(285);
				match(FOR);
				setState(286);
				expr(0);
				setState(287);
				block();
				}
				break;
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class ForClauseContext extends ParserRuleContext {
		public ForInitContext forInit() {
			return getRuleContext(ForInitContext.class,0);
		}
		public List<TerminalNode> SEMI() { return getTokens(GolampiParser.SEMI); }
		public TerminalNode SEMI(int i) {
			return getToken(GolampiParser.SEMI, i);
		}
		public ForPostContext forPost() {
			return getRuleContext(ForPostContext.class,0);
		}
		public ExprContext expr() {
			return getRuleContext(ExprContext.class,0);
		}
		public ForClauseContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_forClause; }
	}

	public final ForClauseContext forClause() throws RecognitionException {
		ForClauseContext _localctx = new ForClauseContext(_ctx, getState());
		enterRule(_localctx, 42, RULE_forClause);
		int _la;
		try {
			enterOuterAlt(_localctx, 1);
			{
			setState(291);
			forInit();
			setState(292);
			match(SEMI);
			setState(294);
			_errHandler.sync(this);
			_la = _input.LA(1);
			if ((((_la) & ~0x3f) == 0 && ((1L << _la) & 4470044181761359872L) != 0)) {
				{
				setState(293);
				expr(0);
				}
			}

			setState(296);
			match(SEMI);
			setState(297);
			forPost();
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class ForInitContext extends ParserRuleContext {
		public ForInitContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_forInit; }
	 
		public ForInitContext() { }
		public void copyFrom(ForInitContext ctx) {
			super.copyFrom(ctx);
		}
	}
	@SuppressWarnings("CheckReturnValue")
	public static class ForInitEmptyContext extends ForInitContext {
		public ForInitEmptyContext(ForInitContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class ForInitAssignContext extends ForInitContext {
		public AssignStmtContext assignStmt() {
			return getRuleContext(AssignStmtContext.class,0);
		}
		public ForInitAssignContext(ForInitContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class ForInitShortContext extends ForInitContext {
		public ShortVarDeclContext shortVarDecl() {
			return getRuleContext(ShortVarDeclContext.class,0);
		}
		public ForInitShortContext(ForInitContext ctx) { copyFrom(ctx); }
	}

	public final ForInitContext forInit() throws RecognitionException {
		ForInitContext _localctx = new ForInitContext(_ctx, getState());
		enterRule(_localctx, 44, RULE_forInit);
		try {
			setState(302);
			_errHandler.sync(this);
			switch ( getInterpreter().adaptivePredict(_input,34,_ctx) ) {
			case 1:
				_localctx = new ForInitShortContext(_localctx);
				enterOuterAlt(_localctx, 1);
				{
				setState(299);
				shortVarDecl();
				}
				break;
			case 2:
				_localctx = new ForInitAssignContext(_localctx);
				enterOuterAlt(_localctx, 2);
				{
				setState(300);
				assignStmt();
				}
				break;
			case 3:
				_localctx = new ForInitEmptyContext(_localctx);
				enterOuterAlt(_localctx, 3);
				{
				}
				break;
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class ForPostContext extends ParserRuleContext {
		public ForPostContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_forPost; }
	 
		public ForPostContext() { }
		public void copyFrom(ForPostContext ctx) {
			super.copyFrom(ctx);
		}
	}
	@SuppressWarnings("CheckReturnValue")
	public static class ForPostEmptyContext extends ForPostContext {
		public ForPostEmptyContext(ForPostContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class ForPostIncDecContext extends ForPostContext {
		public IncDecStmtContext incDecStmt() {
			return getRuleContext(IncDecStmtContext.class,0);
		}
		public ForPostIncDecContext(ForPostContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class ForPostAssignContext extends ForPostContext {
		public AssignStmtContext assignStmt() {
			return getRuleContext(AssignStmtContext.class,0);
		}
		public ForPostAssignContext(ForPostContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class ForPostAugAssignContext extends ForPostContext {
		public AugAssignStmtContext augAssignStmt() {
			return getRuleContext(AugAssignStmtContext.class,0);
		}
		public ForPostAugAssignContext(ForPostContext ctx) { copyFrom(ctx); }
	}

	public final ForPostContext forPost() throws RecognitionException {
		ForPostContext _localctx = new ForPostContext(_ctx, getState());
		enterRule(_localctx, 46, RULE_forPost);
		try {
			setState(308);
			_errHandler.sync(this);
			switch ( getInterpreter().adaptivePredict(_input,35,_ctx) ) {
			case 1:
				_localctx = new ForPostIncDecContext(_localctx);
				enterOuterAlt(_localctx, 1);
				{
				setState(304);
				incDecStmt();
				}
				break;
			case 2:
				_localctx = new ForPostAugAssignContext(_localctx);
				enterOuterAlt(_localctx, 2);
				{
				setState(305);
				augAssignStmt();
				}
				break;
			case 3:
				_localctx = new ForPostAssignContext(_localctx);
				enterOuterAlt(_localctx, 3);
				{
				setState(306);
				assignStmt();
				}
				break;
			case 4:
				_localctx = new ForPostEmptyContext(_localctx);
				enterOuterAlt(_localctx, 4);
				{
				}
				break;
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class SwitchStmtContext extends ParserRuleContext {
		public TerminalNode SWITCH() { return getToken(GolampiParser.SWITCH, 0); }
		public TerminalNode LBRACE() { return getToken(GolampiParser.LBRACE, 0); }
		public TerminalNode RBRACE() { return getToken(GolampiParser.RBRACE, 0); }
		public ExprContext expr() {
			return getRuleContext(ExprContext.class,0);
		}
		public List<CaseClauseContext> caseClause() {
			return getRuleContexts(CaseClauseContext.class);
		}
		public CaseClauseContext caseClause(int i) {
			return getRuleContext(CaseClauseContext.class,i);
		}
		public SwitchStmtContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_switchStmt; }
	}

	public final SwitchStmtContext switchStmt() throws RecognitionException {
		SwitchStmtContext _localctx = new SwitchStmtContext(_ctx, getState());
		enterRule(_localctx, 48, RULE_switchStmt);
		int _la;
		try {
			enterOuterAlt(_localctx, 1);
			{
			setState(310);
			match(SWITCH);
			setState(312);
			_errHandler.sync(this);
			_la = _input.LA(1);
			if ((((_la) & ~0x3f) == 0 && ((1L << _la) & 4470044181761359872L) != 0)) {
				{
				setState(311);
				expr(0);
				}
			}

			setState(314);
			match(LBRACE);
			setState(318);
			_errHandler.sync(this);
			_la = _input.LA(1);
			while (_la==CASE || _la==DEFAULT) {
				{
				{
				setState(315);
				caseClause();
				}
				}
				setState(320);
				_errHandler.sync(this);
				_la = _input.LA(1);
			}
			setState(321);
			match(RBRACE);
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class CaseClauseContext extends ParserRuleContext {
		public CaseClauseContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_caseClause; }
	 
		public CaseClauseContext() { }
		public void copyFrom(CaseClauseContext ctx) {
			super.copyFrom(ctx);
		}
	}
	@SuppressWarnings("CheckReturnValue")
	public static class SwitchCaseContext extends CaseClauseContext {
		public TerminalNode CASE() { return getToken(GolampiParser.CASE, 0); }
		public ExprListContext exprList() {
			return getRuleContext(ExprListContext.class,0);
		}
		public TerminalNode COLON() { return getToken(GolampiParser.COLON, 0); }
		public List<StmtContext> stmt() {
			return getRuleContexts(StmtContext.class);
		}
		public StmtContext stmt(int i) {
			return getRuleContext(StmtContext.class,i);
		}
		public SwitchCaseContext(CaseClauseContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class SwitchDefaultContext extends CaseClauseContext {
		public TerminalNode DEFAULT() { return getToken(GolampiParser.DEFAULT, 0); }
		public TerminalNode COLON() { return getToken(GolampiParser.COLON, 0); }
		public List<StmtContext> stmt() {
			return getRuleContexts(StmtContext.class);
		}
		public StmtContext stmt(int i) {
			return getRuleContext(StmtContext.class,i);
		}
		public SwitchDefaultContext(CaseClauseContext ctx) { copyFrom(ctx); }
	}

	public final CaseClauseContext caseClause() throws RecognitionException {
		CaseClauseContext _localctx = new CaseClauseContext(_ctx, getState());
		enterRule(_localctx, 50, RULE_caseClause);
		int _la;
		try {
			setState(340);
			_errHandler.sync(this);
			switch (_input.LA(1)) {
			case CASE:
				_localctx = new SwitchCaseContext(_localctx);
				enterOuterAlt(_localctx, 1);
				{
				setState(323);
				match(CASE);
				setState(324);
				exprList();
				setState(325);
				match(COLON);
				setState(329);
				_errHandler.sync(this);
				_la = _input.LA(1);
				while ((((_la) & ~0x3f) == 0 && ((1L << _la) & 4470607131714787766L) != 0)) {
					{
					{
					setState(326);
					stmt();
					}
					}
					setState(331);
					_errHandler.sync(this);
					_la = _input.LA(1);
				}
				}
				break;
			case DEFAULT:
				_localctx = new SwitchDefaultContext(_localctx);
				enterOuterAlt(_localctx, 2);
				{
				setState(332);
				match(DEFAULT);
				setState(333);
				match(COLON);
				setState(337);
				_errHandler.sync(this);
				_la = _input.LA(1);
				while ((((_la) & ~0x3f) == 0 && ((1L << _la) & 4470607131714787766L) != 0)) {
					{
					{
					setState(334);
					stmt();
					}
					}
					setState(339);
					_errHandler.sync(this);
					_la = _input.LA(1);
				}
				}
				break;
			default:
				throw new NoViableAltException(this);
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class ReturnStmtContext extends ParserRuleContext {
		public ReturnStmtContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_returnStmt; }
	 
		public ReturnStmtContext() { }
		public void copyFrom(ReturnStmtContext ctx) {
			super.copyFrom(ctx);
		}
	}
	@SuppressWarnings("CheckReturnValue")
	public static class ReturnVoidContext extends ReturnStmtContext {
		public TerminalNode RETURN() { return getToken(GolampiParser.RETURN, 0); }
		public ReturnVoidContext(ReturnStmtContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class ReturnWithValueContext extends ReturnStmtContext {
		public TerminalNode RETURN() { return getToken(GolampiParser.RETURN, 0); }
		public ExprListContext exprList() {
			return getRuleContext(ExprListContext.class,0);
		}
		public ReturnWithValueContext(ReturnStmtContext ctx) { copyFrom(ctx); }
	}

	public final ReturnStmtContext returnStmt() throws RecognitionException {
		ReturnStmtContext _localctx = new ReturnStmtContext(_ctx, getState());
		enterRule(_localctx, 52, RULE_returnStmt);
		try {
			setState(345);
			_errHandler.sync(this);
			switch ( getInterpreter().adaptivePredict(_input,41,_ctx) ) {
			case 1:
				_localctx = new ReturnWithValueContext(_localctx);
				enterOuterAlt(_localctx, 1);
				{
				setState(342);
				match(RETURN);
				setState(343);
				exprList();
				}
				break;
			case 2:
				_localctx = new ReturnVoidContext(_localctx);
				enterOuterAlt(_localctx, 2);
				{
				setState(344);
				match(RETURN);
				}
				break;
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class ExprStmtContext extends ParserRuleContext {
		public ExprContext expr() {
			return getRuleContext(ExprContext.class,0);
		}
		public ExprStmtContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_exprStmt; }
	}

	public final ExprStmtContext exprStmt() throws RecognitionException {
		ExprStmtContext _localctx = new ExprStmtContext(_ctx, getState());
		enterRule(_localctx, 54, RULE_exprStmt);
		try {
			enterOuterAlt(_localctx, 1);
			{
			setState(347);
			expr(0);
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class ExprListContext extends ParserRuleContext {
		public List<ExprContext> expr() {
			return getRuleContexts(ExprContext.class);
		}
		public ExprContext expr(int i) {
			return getRuleContext(ExprContext.class,i);
		}
		public List<TerminalNode> COMMA() { return getTokens(GolampiParser.COMMA); }
		public TerminalNode COMMA(int i) {
			return getToken(GolampiParser.COMMA, i);
		}
		public ExprListContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_exprList; }
	}

	public final ExprListContext exprList() throws RecognitionException {
		ExprListContext _localctx = new ExprListContext(_ctx, getState());
		enterRule(_localctx, 56, RULE_exprList);
		int _la;
		try {
			enterOuterAlt(_localctx, 1);
			{
			setState(349);
			expr(0);
			setState(354);
			_errHandler.sync(this);
			_la = _input.LA(1);
			while (_la==COMMA) {
				{
				{
				setState(350);
				match(COMMA);
				setState(351);
				expr(0);
				}
				}
				setState(356);
				_errHandler.sync(this);
				_la = _input.LA(1);
			}
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class ExprContext extends ParserRuleContext {
		public ExprContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_expr; }
	 
		public ExprContext() { }
		public void copyFrom(ExprContext ctx) {
			super.copyFrom(ctx);
		}
	}
	@SuppressWarnings("CheckReturnValue")
	public static class PrimaryExprRuleContext extends ExprContext {
		public PrimaryExprContext primaryExpr() {
			return getRuleContext(PrimaryExprContext.class,0);
		}
		public PrimaryExprRuleContext(ExprContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class AndExprContext extends ExprContext {
		public List<ExprContext> expr() {
			return getRuleContexts(ExprContext.class);
		}
		public ExprContext expr(int i) {
			return getRuleContext(ExprContext.class,i);
		}
		public TerminalNode AND() { return getToken(GolampiParser.AND, 0); }
		public AndExprContext(ExprContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class RangeNotInExprContext extends ExprContext {
		public List<ExprContext> expr() {
			return getRuleContexts(ExprContext.class);
		}
		public ExprContext expr(int i) {
			return getRuleContext(ExprContext.class,i);
		}
		public TerminalNode NOT() { return getToken(GolampiParser.NOT, 0); }
		public TerminalNode IN() { return getToken(GolampiParser.IN, 0); }
		public TerminalNode LBRACK() { return getToken(GolampiParser.LBRACK, 0); }
		public TerminalNode RANGE() { return getToken(GolampiParser.RANGE, 0); }
		public TerminalNode RBRACK() { return getToken(GolampiParser.RBRACK, 0); }
		public RangeNotInExprContext(ExprContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class UnaryMinusContext extends ExprContext {
		public TerminalNode MINUS() { return getToken(GolampiParser.MINUS, 0); }
		public ExprContext expr() {
			return getRuleContext(ExprContext.class,0);
		}
		public UnaryMinusContext(ExprContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class RelationalExprContext extends ExprContext {
		public Token op;
		public List<ExprContext> expr() {
			return getRuleContexts(ExprContext.class);
		}
		public ExprContext expr(int i) {
			return getRuleContext(ExprContext.class,i);
		}
		public TerminalNode EQ() { return getToken(GolampiParser.EQ, 0); }
		public TerminalNode NEQ() { return getToken(GolampiParser.NEQ, 0); }
		public TerminalNode LT() { return getToken(GolampiParser.LT, 0); }
		public TerminalNode LE() { return getToken(GolampiParser.LE, 0); }
		public TerminalNode GT() { return getToken(GolampiParser.GT, 0); }
		public TerminalNode GE() { return getToken(GolampiParser.GE, 0); }
		public RelationalExprContext(ExprContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class OrExprContext extends ExprContext {
		public List<ExprContext> expr() {
			return getRuleContexts(ExprContext.class);
		}
		public ExprContext expr(int i) {
			return getRuleContext(ExprContext.class,i);
		}
		public TerminalNode OR() { return getToken(GolampiParser.OR, 0); }
		public OrExprContext(ExprContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class MultiplicativeExprContext extends ExprContext {
		public Token op;
		public List<ExprContext> expr() {
			return getRuleContexts(ExprContext.class);
		}
		public ExprContext expr(int i) {
			return getRuleContext(ExprContext.class,i);
		}
		public TerminalNode STAR() { return getToken(GolampiParser.STAR, 0); }
		public TerminalNode SLASH() { return getToken(GolampiParser.SLASH, 0); }
		public TerminalNode PERCENT() { return getToken(GolampiParser.PERCENT, 0); }
		public MultiplicativeExprContext(ExprContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class UnaryNotContext extends ExprContext {
		public TerminalNode BANG() { return getToken(GolampiParser.BANG, 0); }
		public ExprContext expr() {
			return getRuleContext(ExprContext.class,0);
		}
		public UnaryNotContext(ExprContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class AdditiveExprContext extends ExprContext {
		public Token op;
		public List<ExprContext> expr() {
			return getRuleContexts(ExprContext.class);
		}
		public ExprContext expr(int i) {
			return getRuleContext(ExprContext.class,i);
		}
		public TerminalNode PLUS() { return getToken(GolampiParser.PLUS, 0); }
		public TerminalNode MINUS() { return getToken(GolampiParser.MINUS, 0); }
		public AdditiveExprContext(ExprContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class PipeExprContext extends ExprContext {
		public List<ExprContext> expr() {
			return getRuleContexts(ExprContext.class);
		}
		public ExprContext expr(int i) {
			return getRuleContext(ExprContext.class,i);
		}
		public TerminalNode PIPE() { return getToken(GolampiParser.PIPE, 0); }
		public PipeExprContext(ExprContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class AddressOfContext extends ExprContext {
		public TerminalNode AMP() { return getToken(GolampiParser.AMP, 0); }
		public ExprContext expr() {
			return getRuleContext(ExprContext.class,0);
		}
		public AddressOfContext(ExprContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class RangeInExprContext extends ExprContext {
		public List<ExprContext> expr() {
			return getRuleContexts(ExprContext.class);
		}
		public ExprContext expr(int i) {
			return getRuleContext(ExprContext.class,i);
		}
		public TerminalNode IN() { return getToken(GolampiParser.IN, 0); }
		public TerminalNode LBRACK() { return getToken(GolampiParser.LBRACK, 0); }
		public TerminalNode RANGE() { return getToken(GolampiParser.RANGE, 0); }
		public TerminalNode RBRACK() { return getToken(GolampiParser.RBRACK, 0); }
		public RangeInExprContext(ExprContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class DerefContext extends ExprContext {
		public TerminalNode STAR() { return getToken(GolampiParser.STAR, 0); }
		public ExprContext expr() {
			return getRuleContext(ExprContext.class,0);
		}
		public DerefContext(ExprContext ctx) { copyFrom(ctx); }
	}

	public final ExprContext expr() throws RecognitionException {
		return expr(0);
	}

	private ExprContext expr(int _p) throws RecognitionException {
		ParserRuleContext _parentctx = _ctx;
		int _parentState = getState();
		ExprContext _localctx = new ExprContext(_ctx, _parentState);
		ExprContext _prevctx = _localctx;
		int _startState = 58;
		enterRecursionRule(_localctx, 58, RULE_expr, _p);
		int _la;
		try {
			int _alt;
			enterOuterAlt(_localctx, 1);
			{
			setState(367);
			_errHandler.sync(this);
			switch (_input.LA(1)) {
			case MINUS:
				{
				_localctx = new UnaryMinusContext(_localctx);
				_ctx = _localctx;
				_prevctx = _localctx;

				setState(358);
				match(MINUS);
				setState(359);
				expr(13);
				}
				break;
			case BANG:
				{
				_localctx = new UnaryNotContext(_localctx);
				_ctx = _localctx;
				_prevctx = _localctx;
				setState(360);
				match(BANG);
				setState(361);
				expr(12);
				}
				break;
			case AMP:
				{
				_localctx = new AddressOfContext(_localctx);
				_ctx = _localctx;
				_prevctx = _localctx;
				setState(362);
				match(AMP);
				setState(363);
				expr(11);
				}
				break;
			case STAR:
				{
				_localctx = new DerefContext(_localctx);
				_ctx = _localctx;
				_prevctx = _localctx;
				setState(364);
				match(STAR);
				setState(365);
				expr(10);
				}
				break;
			case BOOL_LIT:
			case NIL:
			case LPAREN:
			case LBRACK:
			case FLOAT_LIT:
			case INT_LIT:
			case RUNE_LIT:
			case STRING_LIT:
			case ID:
				{
				_localctx = new PrimaryExprRuleContext(_localctx);
				_ctx = _localctx;
				_prevctx = _localctx;
				setState(366);
				primaryExpr(0);
				}
				break;
			default:
				throw new NoViableAltException(this);
			}
			_ctx.stop = _input.LT(-1);
			setState(406);
			_errHandler.sync(this);
			_alt = getInterpreter().adaptivePredict(_input,45,_ctx);
			while ( _alt!=2 && _alt!=org.antlr.v4.runtime.atn.ATN.INVALID_ALT_NUMBER ) {
				if ( _alt==1 ) {
					if ( _parseListeners!=null ) triggerExitRuleEvent();
					_prevctx = _localctx;
					{
					setState(404);
					_errHandler.sync(this);
					switch ( getInterpreter().adaptivePredict(_input,44,_ctx) ) {
					case 1:
						{
						_localctx = new MultiplicativeExprContext(new ExprContext(_parentctx, _parentState));
						pushNewRecursionContext(_localctx, _startState, RULE_expr);
						setState(369);
						if (!(precpred(_ctx, 9))) throw new FailedPredicateException(this, "precpred(_ctx, 9)");
						setState(370);
						((MultiplicativeExprContext)_localctx).op = _input.LT(1);
						_la = _input.LA(1);
						if ( !((((_la) & ~0x3f) == 0 && ((1L << _la) & 7696581394432L) != 0)) ) {
							((MultiplicativeExprContext)_localctx).op = (Token)_errHandler.recoverInline(this);
						}
						else {
							if ( _input.LA(1)==Token.EOF ) matchedEOF = true;
							_errHandler.reportMatch(this);
							consume();
						}
						setState(371);
						expr(10);
						}
						break;
					case 2:
						{
						_localctx = new AdditiveExprContext(new ExprContext(_parentctx, _parentState));
						pushNewRecursionContext(_localctx, _startState, RULE_expr);
						setState(372);
						if (!(precpred(_ctx, 8))) throw new FailedPredicateException(this, "precpred(_ctx, 8)");
						setState(373);
						((AdditiveExprContext)_localctx).op = _input.LT(1);
						_la = _input.LA(1);
						if ( !(_la==PLUS || _la==MINUS) ) {
							((AdditiveExprContext)_localctx).op = (Token)_errHandler.recoverInline(this);
						}
						else {
							if ( _input.LA(1)==Token.EOF ) matchedEOF = true;
							_errHandler.reportMatch(this);
							consume();
						}
						setState(374);
						expr(9);
						}
						break;
					case 3:
						{
						_localctx = new RelationalExprContext(new ExprContext(_parentctx, _parentState));
						pushNewRecursionContext(_localctx, _startState, RULE_expr);
						setState(375);
						if (!(precpred(_ctx, 7))) throw new FailedPredicateException(this, "precpred(_ctx, 7)");
						setState(376);
						((RelationalExprContext)_localctx).op = _input.LT(1);
						_la = _input.LA(1);
						if ( !((((_la) & ~0x3f) == 0 && ((1L << _la) & 52808770387968L) != 0)) ) {
							((RelationalExprContext)_localctx).op = (Token)_errHandler.recoverInline(this);
						}
						else {
							if ( _input.LA(1)==Token.EOF ) matchedEOF = true;
							_errHandler.reportMatch(this);
							consume();
						}
						setState(377);
						expr(8);
						}
						break;
					case 4:
						{
						_localctx = new AndExprContext(new ExprContext(_parentctx, _parentState));
						pushNewRecursionContext(_localctx, _startState, RULE_expr);
						setState(378);
						if (!(precpred(_ctx, 4))) throw new FailedPredicateException(this, "precpred(_ctx, 4)");
						setState(379);
						match(AND);
						setState(380);
						expr(5);
						}
						break;
					case 5:
						{
						_localctx = new OrExprContext(new ExprContext(_parentctx, _parentState));
						pushNewRecursionContext(_localctx, _startState, RULE_expr);
						setState(381);
						if (!(precpred(_ctx, 3))) throw new FailedPredicateException(this, "precpred(_ctx, 3)");
						setState(382);
						match(OR);
						setState(383);
						expr(4);
						}
						break;
					case 6:
						{
						_localctx = new PipeExprContext(new ExprContext(_parentctx, _parentState));
						pushNewRecursionContext(_localctx, _startState, RULE_expr);
						setState(384);
						if (!(precpred(_ctx, 2))) throw new FailedPredicateException(this, "precpred(_ctx, 2)");
						setState(385);
						match(PIPE);
						setState(386);
						expr(3);
						}
						break;
					case 7:
						{
						_localctx = new RangeInExprContext(new ExprContext(_parentctx, _parentState));
						pushNewRecursionContext(_localctx, _startState, RULE_expr);
						setState(387);
						if (!(precpred(_ctx, 6))) throw new FailedPredicateException(this, "precpred(_ctx, 6)");
						setState(388);
						match(IN);
						setState(389);
						match(LBRACK);
						setState(390);
						expr(0);
						setState(391);
						match(RANGE);
						setState(392);
						expr(0);
						setState(393);
						match(RBRACK);
						}
						break;
					case 8:
						{
						_localctx = new RangeNotInExprContext(new ExprContext(_parentctx, _parentState));
						pushNewRecursionContext(_localctx, _startState, RULE_expr);
						setState(395);
						if (!(precpred(_ctx, 5))) throw new FailedPredicateException(this, "precpred(_ctx, 5)");
						setState(396);
						match(NOT);
						setState(397);
						match(IN);
						setState(398);
						match(LBRACK);
						setState(399);
						expr(0);
						setState(400);
						match(RANGE);
						setState(401);
						expr(0);
						setState(402);
						match(RBRACK);
						}
						break;
					}
					} 
				}
				setState(408);
				_errHandler.sync(this);
				_alt = getInterpreter().adaptivePredict(_input,45,_ctx);
			}
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			unrollRecursionContexts(_parentctx);
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class PrimaryExprContext extends ParserRuleContext {
		public PrimaryExprContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_primaryExpr; }
	 
		public PrimaryExprContext() { }
		public void copyFrom(PrimaryExprContext ctx) {
			super.copyFrom(ctx);
		}
	}
	@SuppressWarnings("CheckReturnValue")
	public static class OperandExprContext extends PrimaryExprContext {
		public OperandContext operand() {
			return getRuleContext(OperandContext.class,0);
		}
		public OperandExprContext(PrimaryExprContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class CallExprContext extends PrimaryExprContext {
		public PrimaryExprContext primaryExpr() {
			return getRuleContext(PrimaryExprContext.class,0);
		}
		public TerminalNode LPAREN() { return getToken(GolampiParser.LPAREN, 0); }
		public TerminalNode RPAREN() { return getToken(GolampiParser.RPAREN, 0); }
		public ExprListContext exprList() {
			return getRuleContext(ExprListContext.class,0);
		}
		public CallExprContext(PrimaryExprContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class IndexExprContext extends PrimaryExprContext {
		public PrimaryExprContext primaryExpr() {
			return getRuleContext(PrimaryExprContext.class,0);
		}
		public TerminalNode LBRACK() { return getToken(GolampiParser.LBRACK, 0); }
		public ExprContext expr() {
			return getRuleContext(ExprContext.class,0);
		}
		public TerminalNode RBRACK() { return getToken(GolampiParser.RBRACK, 0); }
		public IndexExprContext(PrimaryExprContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class MethodCallExprContext extends PrimaryExprContext {
		public PrimaryExprContext primaryExpr() {
			return getRuleContext(PrimaryExprContext.class,0);
		}
		public TerminalNode DOT() { return getToken(GolampiParser.DOT, 0); }
		public TerminalNode ID() { return getToken(GolampiParser.ID, 0); }
		public TerminalNode LPAREN() { return getToken(GolampiParser.LPAREN, 0); }
		public TerminalNode RPAREN() { return getToken(GolampiParser.RPAREN, 0); }
		public ExprListContext exprList() {
			return getRuleContext(ExprListContext.class,0);
		}
		public MethodCallExprContext(PrimaryExprContext ctx) { copyFrom(ctx); }
	}

	public final PrimaryExprContext primaryExpr() throws RecognitionException {
		return primaryExpr(0);
	}

	private PrimaryExprContext primaryExpr(int _p) throws RecognitionException {
		ParserRuleContext _parentctx = _ctx;
		int _parentState = getState();
		PrimaryExprContext _localctx = new PrimaryExprContext(_ctx, _parentState);
		PrimaryExprContext _prevctx = _localctx;
		int _startState = 60;
		enterRecursionRule(_localctx, 60, RULE_primaryExpr, _p);
		int _la;
		try {
			int _alt;
			enterOuterAlt(_localctx, 1);
			{
			{
			_localctx = new OperandExprContext(_localctx);
			_ctx = _localctx;
			_prevctx = _localctx;

			setState(410);
			operand();
			}
			_ctx.stop = _input.LT(-1);
			setState(433);
			_errHandler.sync(this);
			_alt = getInterpreter().adaptivePredict(_input,49,_ctx);
			while ( _alt!=2 && _alt!=org.antlr.v4.runtime.atn.ATN.INVALID_ALT_NUMBER ) {
				if ( _alt==1 ) {
					if ( _parseListeners!=null ) triggerExitRuleEvent();
					_prevctx = _localctx;
					{
					setState(431);
					_errHandler.sync(this);
					switch ( getInterpreter().adaptivePredict(_input,48,_ctx) ) {
					case 1:
						{
						_localctx = new MethodCallExprContext(new PrimaryExprContext(_parentctx, _parentState));
						pushNewRecursionContext(_localctx, _startState, RULE_primaryExpr);
						setState(412);
						if (!(precpred(_ctx, 4))) throw new FailedPredicateException(this, "precpred(_ctx, 4)");
						setState(413);
						match(DOT);
						setState(414);
						match(ID);
						setState(415);
						match(LPAREN);
						setState(417);
						_errHandler.sync(this);
						_la = _input.LA(1);
						if ((((_la) & ~0x3f) == 0 && ((1L << _la) & 4470044181761359872L) != 0)) {
							{
							setState(416);
							exprList();
							}
						}

						setState(419);
						match(RPAREN);
						}
						break;
					case 2:
						{
						_localctx = new CallExprContext(new PrimaryExprContext(_parentctx, _parentState));
						pushNewRecursionContext(_localctx, _startState, RULE_primaryExpr);
						setState(420);
						if (!(precpred(_ctx, 3))) throw new FailedPredicateException(this, "precpred(_ctx, 3)");
						setState(421);
						match(LPAREN);
						setState(423);
						_errHandler.sync(this);
						_la = _input.LA(1);
						if ((((_la) & ~0x3f) == 0 && ((1L << _la) & 4470044181761359872L) != 0)) {
							{
							setState(422);
							exprList();
							}
						}

						setState(425);
						match(RPAREN);
						}
						break;
					case 3:
						{
						_localctx = new IndexExprContext(new PrimaryExprContext(_parentctx, _parentState));
						pushNewRecursionContext(_localctx, _startState, RULE_primaryExpr);
						setState(426);
						if (!(precpred(_ctx, 2))) throw new FailedPredicateException(this, "precpred(_ctx, 2)");
						setState(427);
						match(LBRACK);
						setState(428);
						expr(0);
						setState(429);
						match(RBRACK);
						}
						break;
					}
					} 
				}
				setState(435);
				_errHandler.sync(this);
				_alt = getInterpreter().adaptivePredict(_input,49,_ctx);
			}
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			unrollRecursionContexts(_parentctx);
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class OperandContext extends ParserRuleContext {
		public OperandContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_operand; }
	 
		public OperandContext() { }
		public void copyFrom(OperandContext ctx) {
			super.copyFrom(ctx);
		}
	}
	@SuppressWarnings("CheckReturnValue")
	public static class LiteralOperandContext extends OperandContext {
		public LiteralContext literal() {
			return getRuleContext(LiteralContext.class,0);
		}
		public LiteralOperandContext(OperandContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class ParenExprContext extends OperandContext {
		public TerminalNode LPAREN() { return getToken(GolampiParser.LPAREN, 0); }
		public ExprContext expr() {
			return getRuleContext(ExprContext.class,0);
		}
		public TerminalNode RPAREN() { return getToken(GolampiParser.RPAREN, 0); }
		public ParenExprContext(OperandContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class IdentOperandContext extends OperandContext {
		public TerminalNode ID() { return getToken(GolampiParser.ID, 0); }
		public IdentOperandContext(OperandContext ctx) { copyFrom(ctx); }
	}

	public final OperandContext operand() throws RecognitionException {
		OperandContext _localctx = new OperandContext(_ctx, getState());
		enterRule(_localctx, 62, RULE_operand);
		try {
			setState(442);
			_errHandler.sync(this);
			switch (_input.LA(1)) {
			case BOOL_LIT:
			case NIL:
			case LBRACK:
			case FLOAT_LIT:
			case INT_LIT:
			case RUNE_LIT:
			case STRING_LIT:
				_localctx = new LiteralOperandContext(_localctx);
				enterOuterAlt(_localctx, 1);
				{
				setState(436);
				literal();
				}
				break;
			case ID:
				_localctx = new IdentOperandContext(_localctx);
				enterOuterAlt(_localctx, 2);
				{
				setState(437);
				match(ID);
				}
				break;
			case LPAREN:
				_localctx = new ParenExprContext(_localctx);
				enterOuterAlt(_localctx, 3);
				{
				setState(438);
				match(LPAREN);
				setState(439);
				expr(0);
				setState(440);
				match(RPAREN);
				}
				break;
			default:
				throw new NoViableAltException(this);
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class LiteralContext extends ParserRuleContext {
		public LiteralContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_literal; }
	 
		public LiteralContext() { }
		public void copyFrom(LiteralContext ctx) {
			super.copyFrom(ctx);
		}
	}
	@SuppressWarnings("CheckReturnValue")
	public static class FloatLitContext extends LiteralContext {
		public TerminalNode FLOAT_LIT() { return getToken(GolampiParser.FLOAT_LIT, 0); }
		public FloatLitContext(LiteralContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class NilLitContext extends LiteralContext {
		public TerminalNode NIL() { return getToken(GolampiParser.NIL, 0); }
		public NilLitContext(LiteralContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class IntLitContext extends LiteralContext {
		public TerminalNode INT_LIT() { return getToken(GolampiParser.INT_LIT, 0); }
		public IntLitContext(LiteralContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class ArrayLiteralContext extends LiteralContext {
		public ArrayLitContext arrayLit() {
			return getRuleContext(ArrayLitContext.class,0);
		}
		public ArrayLiteralContext(LiteralContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class BoolLitContext extends LiteralContext {
		public TerminalNode BOOL_LIT() { return getToken(GolampiParser.BOOL_LIT, 0); }
		public BoolLitContext(LiteralContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class RuneLitContext extends LiteralContext {
		public TerminalNode RUNE_LIT() { return getToken(GolampiParser.RUNE_LIT, 0); }
		public RuneLitContext(LiteralContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class StringLitContext extends LiteralContext {
		public TerminalNode STRING_LIT() { return getToken(GolampiParser.STRING_LIT, 0); }
		public StringLitContext(LiteralContext ctx) { copyFrom(ctx); }
	}

	public final LiteralContext literal() throws RecognitionException {
		LiteralContext _localctx = new LiteralContext(_ctx, getState());
		enterRule(_localctx, 64, RULE_literal);
		try {
			setState(451);
			_errHandler.sync(this);
			switch (_input.LA(1)) {
			case INT_LIT:
				_localctx = new IntLitContext(_localctx);
				enterOuterAlt(_localctx, 1);
				{
				setState(444);
				match(INT_LIT);
				}
				break;
			case FLOAT_LIT:
				_localctx = new FloatLitContext(_localctx);
				enterOuterAlt(_localctx, 2);
				{
				setState(445);
				match(FLOAT_LIT);
				}
				break;
			case BOOL_LIT:
				_localctx = new BoolLitContext(_localctx);
				enterOuterAlt(_localctx, 3);
				{
				setState(446);
				match(BOOL_LIT);
				}
				break;
			case RUNE_LIT:
				_localctx = new RuneLitContext(_localctx);
				enterOuterAlt(_localctx, 4);
				{
				setState(447);
				match(RUNE_LIT);
				}
				break;
			case STRING_LIT:
				_localctx = new StringLitContext(_localctx);
				enterOuterAlt(_localctx, 5);
				{
				setState(448);
				match(STRING_LIT);
				}
				break;
			case NIL:
				_localctx = new NilLitContext(_localctx);
				enterOuterAlt(_localctx, 6);
				{
				setState(449);
				match(NIL);
				}
				break;
			case LBRACK:
				_localctx = new ArrayLiteralContext(_localctx);
				enterOuterAlt(_localctx, 7);
				{
				setState(450);
				arrayLit();
				}
				break;
			default:
				throw new NoViableAltException(this);
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class ArrayLitContext extends ParserRuleContext {
		public ArrayTypeContext arrayType() {
			return getRuleContext(ArrayTypeContext.class,0);
		}
		public TerminalNode LBRACE() { return getToken(GolampiParser.LBRACE, 0); }
		public TerminalNode RBRACE() { return getToken(GolampiParser.RBRACE, 0); }
		public ArrayElementsContext arrayElements() {
			return getRuleContext(ArrayElementsContext.class,0);
		}
		public ArrayLitContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_arrayLit; }
	}

	public final ArrayLitContext arrayLit() throws RecognitionException {
		ArrayLitContext _localctx = new ArrayLitContext(_ctx, getState());
		enterRule(_localctx, 66, RULE_arrayLit);
		int _la;
		try {
			enterOuterAlt(_localctx, 1);
			{
			setState(453);
			arrayType();
			setState(454);
			match(LBRACE);
			setState(456);
			_errHandler.sync(this);
			_la = _input.LA(1);
			if ((((_la) & ~0x3f) == 0 && ((1L << _la) & 4470607131714781184L) != 0)) {
				{
				setState(455);
				arrayElements();
				}
			}

			setState(458);
			match(RBRACE);
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class ArrayElementsContext extends ParserRuleContext {
		public List<ArrayElementContext> arrayElement() {
			return getRuleContexts(ArrayElementContext.class);
		}
		public ArrayElementContext arrayElement(int i) {
			return getRuleContext(ArrayElementContext.class,i);
		}
		public List<TerminalNode> COMMA() { return getTokens(GolampiParser.COMMA); }
		public TerminalNode COMMA(int i) {
			return getToken(GolampiParser.COMMA, i);
		}
		public ArrayElementsContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_arrayElements; }
	}

	public final ArrayElementsContext arrayElements() throws RecognitionException {
		ArrayElementsContext _localctx = new ArrayElementsContext(_ctx, getState());
		enterRule(_localctx, 68, RULE_arrayElements);
		int _la;
		try {
			int _alt;
			enterOuterAlt(_localctx, 1);
			{
			setState(460);
			arrayElement();
			setState(465);
			_errHandler.sync(this);
			_alt = getInterpreter().adaptivePredict(_input,53,_ctx);
			while ( _alt!=2 && _alt!=org.antlr.v4.runtime.atn.ATN.INVALID_ALT_NUMBER ) {
				if ( _alt==1 ) {
					{
					{
					setState(461);
					match(COMMA);
					setState(462);
					arrayElement();
					}
					} 
				}
				setState(467);
				_errHandler.sync(this);
				_alt = getInterpreter().adaptivePredict(_input,53,_ctx);
			}
			setState(469);
			_errHandler.sync(this);
			_la = _input.LA(1);
			if (_la==COMMA) {
				{
				setState(468);
				match(COMMA);
				}
			}

			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class ArrayElementContext extends ParserRuleContext {
		public ArrayElementContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_arrayElement; }
	 
		public ArrayElementContext() { }
		public void copyFrom(ArrayElementContext ctx) {
			super.copyFrom(ctx);
		}
	}
	@SuppressWarnings("CheckReturnValue")
	public static class ExprArrayElementContext extends ArrayElementContext {
		public ExprContext expr() {
			return getRuleContext(ExprContext.class,0);
		}
		public ExprArrayElementContext(ArrayElementContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class ImplicitArrayElementContext extends ArrayElementContext {
		public TerminalNode LBRACE() { return getToken(GolampiParser.LBRACE, 0); }
		public TerminalNode RBRACE() { return getToken(GolampiParser.RBRACE, 0); }
		public ArrayElementsContext arrayElements() {
			return getRuleContext(ArrayElementsContext.class,0);
		}
		public ImplicitArrayElementContext(ArrayElementContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class ExplicitArrayElementContext extends ArrayElementContext {
		public ArrayLitContext arrayLit() {
			return getRuleContext(ArrayLitContext.class,0);
		}
		public ExplicitArrayElementContext(ArrayElementContext ctx) { copyFrom(ctx); }
	}

	public final ArrayElementContext arrayElement() throws RecognitionException {
		ArrayElementContext _localctx = new ArrayElementContext(_ctx, getState());
		enterRule(_localctx, 70, RULE_arrayElement);
		int _la;
		try {
			setState(478);
			_errHandler.sync(this);
			switch ( getInterpreter().adaptivePredict(_input,56,_ctx) ) {
			case 1:
				_localctx = new ExplicitArrayElementContext(_localctx);
				enterOuterAlt(_localctx, 1);
				{
				setState(471);
				arrayLit();
				}
				break;
			case 2:
				_localctx = new ImplicitArrayElementContext(_localctx);
				enterOuterAlt(_localctx, 2);
				{
				setState(472);
				match(LBRACE);
				setState(474);
				_errHandler.sync(this);
				_la = _input.LA(1);
				if ((((_la) & ~0x3f) == 0 && ((1L << _la) & 4470607131714781184L) != 0)) {
					{
					setState(473);
					arrayElements();
					}
				}

				setState(476);
				match(RBRACE);
				}
				break;
			case 3:
				_localctx = new ExprArrayElementContext(_localctx);
				enterOuterAlt(_localctx, 3);
				{
				setState(477);
				expr(0);
				}
				break;
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class Type_Context extends ParserRuleContext {
		public Type_Context(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_type_; }
	 
		public Type_Context() { }
		public void copyFrom(Type_Context ctx) {
			super.copyFrom(ctx);
		}
	}
	@SuppressWarnings("CheckReturnValue")
	public static class TypeArrayContext extends Type_Context {
		public TerminalNode LBRACK() { return getToken(GolampiParser.LBRACK, 0); }
		public ExprContext expr() {
			return getRuleContext(ExprContext.class,0);
		}
		public TerminalNode RBRACK() { return getToken(GolampiParser.RBRACK, 0); }
		public Type_Context type_() {
			return getRuleContext(Type_Context.class,0);
		}
		public TypeArrayContext(Type_Context ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class TypeSliceContext extends Type_Context {
		public TerminalNode LBRACK() { return getToken(GolampiParser.LBRACK, 0); }
		public TerminalNode RBRACK() { return getToken(GolampiParser.RBRACK, 0); }
		public Type_Context type_() {
			return getRuleContext(Type_Context.class,0);
		}
		public TypeSliceContext(Type_Context ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class TypePointerContext extends Type_Context {
		public TerminalNode STAR() { return getToken(GolampiParser.STAR, 0); }
		public Type_Context type_() {
			return getRuleContext(Type_Context.class,0);
		}
		public TypePointerContext(Type_Context ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class TypePrimitiveContext extends Type_Context {
		public PrimitiveTypeContext primitiveType() {
			return getRuleContext(PrimitiveTypeContext.class,0);
		}
		public TypePrimitiveContext(Type_Context ctx) { copyFrom(ctx); }
	}

	public final Type_Context type_() throws RecognitionException {
		Type_Context _localctx = new Type_Context(_ctx, getState());
		enterRule(_localctx, 72, RULE_type_);
		try {
			setState(491);
			_errHandler.sync(this);
			switch ( getInterpreter().adaptivePredict(_input,57,_ctx) ) {
			case 1:
				_localctx = new TypePrimitiveContext(_localctx);
				enterOuterAlt(_localctx, 1);
				{
				setState(480);
				primitiveType();
				}
				break;
			case 2:
				_localctx = new TypePointerContext(_localctx);
				enterOuterAlt(_localctx, 2);
				{
				setState(481);
				match(STAR);
				setState(482);
				type_();
				}
				break;
			case 3:
				_localctx = new TypeSliceContext(_localctx);
				enterOuterAlt(_localctx, 3);
				{
				setState(483);
				match(LBRACK);
				setState(484);
				match(RBRACK);
				setState(485);
				type_();
				}
				break;
			case 4:
				_localctx = new TypeArrayContext(_localctx);
				enterOuterAlt(_localctx, 4);
				{
				setState(486);
				match(LBRACK);
				setState(487);
				expr(0);
				setState(488);
				match(RBRACK);
				setState(489);
				type_();
				}
				break;
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class ArrayTypeContext extends ParserRuleContext {
		public ArrayTypeContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_arrayType; }
	 
		public ArrayTypeContext() { }
		public void copyFrom(ArrayTypeContext ctx) {
			super.copyFrom(ctx);
		}
	}
	@SuppressWarnings("CheckReturnValue")
	public static class MultiDimArrayTypeContext extends ArrayTypeContext {
		public TerminalNode LBRACK() { return getToken(GolampiParser.LBRACK, 0); }
		public ExprContext expr() {
			return getRuleContext(ExprContext.class,0);
		}
		public TerminalNode RBRACK() { return getToken(GolampiParser.RBRACK, 0); }
		public ArrayTypeContext arrayType() {
			return getRuleContext(ArrayTypeContext.class,0);
		}
		public MultiDimArrayTypeContext(ArrayTypeContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class SliceBaseTypeContext extends ArrayTypeContext {
		public TerminalNode LBRACK() { return getToken(GolampiParser.LBRACK, 0); }
		public TerminalNode RBRACK() { return getToken(GolampiParser.RBRACK, 0); }
		public PrimitiveTypeContext primitiveType() {
			return getRuleContext(PrimitiveTypeContext.class,0);
		}
		public SliceBaseTypeContext(ArrayTypeContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class SliceMultiDimTypeContext extends ArrayTypeContext {
		public TerminalNode LBRACK() { return getToken(GolampiParser.LBRACK, 0); }
		public TerminalNode RBRACK() { return getToken(GolampiParser.RBRACK, 0); }
		public ArrayTypeContext arrayType() {
			return getRuleContext(ArrayTypeContext.class,0);
		}
		public SliceMultiDimTypeContext(ArrayTypeContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class BaseDimArrayTypeContext extends ArrayTypeContext {
		public TerminalNode LBRACK() { return getToken(GolampiParser.LBRACK, 0); }
		public ExprContext expr() {
			return getRuleContext(ExprContext.class,0);
		}
		public TerminalNode RBRACK() { return getToken(GolampiParser.RBRACK, 0); }
		public PrimitiveTypeContext primitiveType() {
			return getRuleContext(PrimitiveTypeContext.class,0);
		}
		public BaseDimArrayTypeContext(ArrayTypeContext ctx) { copyFrom(ctx); }
	}

	public final ArrayTypeContext arrayType() throws RecognitionException {
		ArrayTypeContext _localctx = new ArrayTypeContext(_ctx, getState());
		enterRule(_localctx, 74, RULE_arrayType);
		try {
			setState(509);
			_errHandler.sync(this);
			switch ( getInterpreter().adaptivePredict(_input,58,_ctx) ) {
			case 1:
				_localctx = new MultiDimArrayTypeContext(_localctx);
				enterOuterAlt(_localctx, 1);
				{
				setState(493);
				match(LBRACK);
				setState(494);
				expr(0);
				setState(495);
				match(RBRACK);
				setState(496);
				arrayType();
				}
				break;
			case 2:
				_localctx = new BaseDimArrayTypeContext(_localctx);
				enterOuterAlt(_localctx, 2);
				{
				setState(498);
				match(LBRACK);
				setState(499);
				expr(0);
				setState(500);
				match(RBRACK);
				setState(501);
				primitiveType();
				}
				break;
			case 3:
				_localctx = new SliceMultiDimTypeContext(_localctx);
				enterOuterAlt(_localctx, 3);
				{
				setState(503);
				match(LBRACK);
				setState(504);
				match(RBRACK);
				setState(505);
				arrayType();
				}
				break;
			case 4:
				_localctx = new SliceBaseTypeContext(_localctx);
				enterOuterAlt(_localctx, 4);
				{
				setState(506);
				match(LBRACK);
				setState(507);
				match(RBRACK);
				setState(508);
				primitiveType();
				}
				break;
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	@SuppressWarnings("CheckReturnValue")
	public static class PrimitiveTypeContext extends ParserRuleContext {
		public PrimitiveTypeContext(ParserRuleContext parent, int invokingState) {
			super(parent, invokingState);
		}
		@Override public int getRuleIndex() { return RULE_primitiveType; }
	 
		public PrimitiveTypeContext() { }
		public void copyFrom(PrimitiveTypeContext ctx) {
			super.copyFrom(ctx);
		}
	}
	@SuppressWarnings("CheckReturnValue")
	public static class Float32TypeContext extends PrimitiveTypeContext {
		public TerminalNode FLOAT32() { return getToken(GolampiParser.FLOAT32, 0); }
		public Float32TypeContext(PrimitiveTypeContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class BoolTypeContext extends PrimitiveTypeContext {
		public TerminalNode BOOL_TYPE() { return getToken(GolampiParser.BOOL_TYPE, 0); }
		public BoolTypeContext(PrimitiveTypeContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class RuneTypeContext extends PrimitiveTypeContext {
		public TerminalNode RUNE_TYPE() { return getToken(GolampiParser.RUNE_TYPE, 0); }
		public RuneTypeContext(PrimitiveTypeContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class StringTypeContext extends PrimitiveTypeContext {
		public TerminalNode STRING_TYPE() { return getToken(GolampiParser.STRING_TYPE, 0); }
		public StringTypeContext(PrimitiveTypeContext ctx) { copyFrom(ctx); }
	}
	@SuppressWarnings("CheckReturnValue")
	public static class Int32TypeContext extends PrimitiveTypeContext {
		public TerminalNode INT32() { return getToken(GolampiParser.INT32, 0); }
		public Int32TypeContext(PrimitiveTypeContext ctx) { copyFrom(ctx); }
	}

	public final PrimitiveTypeContext primitiveType() throws RecognitionException {
		PrimitiveTypeContext _localctx = new PrimitiveTypeContext(_ctx, getState());
		enterRule(_localctx, 76, RULE_primitiveType);
		try {
			setState(516);
			_errHandler.sync(this);
			switch (_input.LA(1)) {
			case INT32:
				_localctx = new Int32TypeContext(_localctx);
				enterOuterAlt(_localctx, 1);
				{
				setState(511);
				match(INT32);
				}
				break;
			case FLOAT32:
				_localctx = new Float32TypeContext(_localctx);
				enterOuterAlt(_localctx, 2);
				{
				setState(512);
				match(FLOAT32);
				}
				break;
			case BOOL_TYPE:
				_localctx = new BoolTypeContext(_localctx);
				enterOuterAlt(_localctx, 3);
				{
				setState(513);
				match(BOOL_TYPE);
				}
				break;
			case RUNE_TYPE:
				_localctx = new RuneTypeContext(_localctx);
				enterOuterAlt(_localctx, 4);
				{
				setState(514);
				match(RUNE_TYPE);
				}
				break;
			case STRING_TYPE:
				_localctx = new StringTypeContext(_localctx);
				enterOuterAlt(_localctx, 5);
				{
				setState(515);
				match(STRING_TYPE);
				}
				break;
			default:
				throw new NoViableAltException(this);
			}
		}
		catch (RecognitionException re) {
			_localctx.exception = re;
			_errHandler.reportError(this, re);
			_errHandler.recover(this, re);
		}
		finally {
			exitRule();
		}
		return _localctx;
	}

	public boolean sempred(RuleContext _localctx, int ruleIndex, int predIndex) {
		switch (ruleIndex) {
		case 15:
			return lvalue_sempred((LvalueContext)_localctx, predIndex);
		case 29:
			return expr_sempred((ExprContext)_localctx, predIndex);
		case 30:
			return primaryExpr_sempred((PrimaryExprContext)_localctx, predIndex);
		}
		return true;
	}
	private boolean lvalue_sempred(LvalueContext _localctx, int predIndex) {
		switch (predIndex) {
		case 0:
			return precpred(_ctx, 2);
		}
		return true;
	}
	private boolean expr_sempred(ExprContext _localctx, int predIndex) {
		switch (predIndex) {
		case 1:
			return precpred(_ctx, 9);
		case 2:
			return precpred(_ctx, 8);
		case 3:
			return precpred(_ctx, 7);
		case 4:
			return precpred(_ctx, 4);
		case 5:
			return precpred(_ctx, 3);
		case 6:
			return precpred(_ctx, 2);
		case 7:
			return precpred(_ctx, 6);
		case 8:
			return precpred(_ctx, 5);
		}
		return true;
	}
	private boolean primaryExpr_sempred(PrimaryExprContext _localctx, int predIndex) {
		switch (predIndex) {
		case 9:
			return precpred(_ctx, 4);
		case 10:
			return precpred(_ctx, 3);
		case 11:
			return precpred(_ctx, 2);
		}
		return true;
	}

	public static final String _serializedATN =
		"\u0004\u0001A\u0207\u0002\u0000\u0007\u0000\u0002\u0001\u0007\u0001\u0002"+
		"\u0002\u0007\u0002\u0002\u0003\u0007\u0003\u0002\u0004\u0007\u0004\u0002"+
		"\u0005\u0007\u0005\u0002\u0006\u0007\u0006\u0002\u0007\u0007\u0007\u0002"+
		"\b\u0007\b\u0002\t\u0007\t\u0002\n\u0007\n\u0002\u000b\u0007\u000b\u0002"+
		"\f\u0007\f\u0002\r\u0007\r\u0002\u000e\u0007\u000e\u0002\u000f\u0007\u000f"+
		"\u0002\u0010\u0007\u0010\u0002\u0011\u0007\u0011\u0002\u0012\u0007\u0012"+
		"\u0002\u0013\u0007\u0013\u0002\u0014\u0007\u0014\u0002\u0015\u0007\u0015"+
		"\u0002\u0016\u0007\u0016\u0002\u0017\u0007\u0017\u0002\u0018\u0007\u0018"+
		"\u0002\u0019\u0007\u0019\u0002\u001a\u0007\u001a\u0002\u001b\u0007\u001b"+
		"\u0002\u001c\u0007\u001c\u0002\u001d\u0007\u001d\u0002\u001e\u0007\u001e"+
		"\u0002\u001f\u0007\u001f\u0002 \u0007 \u0002!\u0007!\u0002\"\u0007\"\u0002"+
		"#\u0007#\u0002$\u0007$\u0002%\u0007%\u0002&\u0007&\u0001\u0000\u0005\u0000"+
		"P\b\u0000\n\u0000\f\u0000S\t\u0000\u0001\u0000\u0001\u0000\u0001\u0001"+
		"\u0001\u0001\u0001\u0001\u0003\u0001Z\b\u0001\u0001\u0001\u0001\u0001"+
		"\u0003\u0001^\b\u0001\u0003\u0001`\b\u0001\u0001\u0002\u0001\u0002\u0001"+
		"\u0002\u0001\u0002\u0003\u0002f\b\u0002\u0001\u0002\u0001\u0002\u0003"+
		"\u0002j\b\u0002\u0001\u0002\u0001\u0002\u0001\u0003\u0001\u0003\u0001"+
		"\u0003\u0001\u0003\u0001\u0003\u0003\u0003s\b\u0003\u0001\u0004\u0001"+
		"\u0004\u0001\u0004\u0005\u0004x\b\u0004\n\u0004\f\u0004{\t\u0004\u0001"+
		"\u0005\u0001\u0005\u0001\u0005\u0005\u0005\u0080\b\u0005\n\u0005\f\u0005"+
		"\u0083\t\u0005\u0001\u0006\u0001\u0006\u0001\u0006\u0001\u0007\u0001\u0007"+
		"\u0005\u0007\u008a\b\u0007\n\u0007\f\u0007\u008d\t\u0007\u0001\u0007\u0001"+
		"\u0007\u0001\b\u0001\b\u0003\b\u0093\b\b\u0001\b\u0001\b\u0003\b\u0097"+
		"\b\b\u0001\b\u0001\b\u0003\b\u009b\b\b\u0001\b\u0001\b\u0003\b\u009f\b"+
		"\b\u0001\b\u0001\b\u0003\b\u00a3\b\b\u0001\b\u0001\b\u0003\b\u00a7\b\b"+
		"\u0001\b\u0001\b\u0001\b\u0001\b\u0001\b\u0003\b\u00ae\b\b\u0001\b\u0001"+
		"\b\u0003\b\u00b2\b\b\u0001\b\u0001\b\u0003\b\u00b6\b\b\u0001\b\u0001\b"+
		"\u0003\b\u00ba\b\b\u0001\b\u0003\b\u00bd\b\b\u0001\t\u0001\t\u0001\t\u0001"+
		"\t\u0001\t\u0003\t\u00c4\b\t\u0001\n\u0001\n\u0001\n\u0001\n\u0001\n\u0001"+
		"\n\u0001\u000b\u0001\u000b\u0001\u000b\u0005\u000b\u00cf\b\u000b\n\u000b"+
		"\f\u000b\u00d2\t\u000b\u0001\f\u0001\f\u0001\f\u0001\f\u0001\r\u0001\r"+
		"\u0001\r\u0001\r\u0001\u000e\u0001\u000e\u0001\u000e\u0005\u000e\u00df"+
		"\b\u000e\n\u000e\f\u000e\u00e2\t\u000e\u0001\u000f\u0001\u000f\u0001\u000f"+
		"\u0001\u000f\u0003\u000f\u00e8\b\u000f\u0001\u000f\u0001\u000f\u0001\u000f"+
		"\u0001\u000f\u0001\u000f\u0005\u000f\u00ef\b\u000f\n\u000f\f\u000f\u00f2"+
		"\t\u000f\u0001\u0010\u0001\u0010\u0001\u0010\u0001\u0010\u0001\u0011\u0001"+
		"\u0011\u0001\u0011\u0001\u0012\u0001\u0012\u0001\u0012\u0001\u0012\u0001"+
		"\u0012\u0001\u0012\u0001\u0012\u0001\u0012\u0003\u0012\u0103\b\u0012\u0003"+
		"\u0012\u0105\b\u0012\u0001\u0012\u0001\u0012\u0001\u0012\u0001\u0012\u0001"+
		"\u0012\u0001\u0012\u0003\u0012\u010d\b\u0012\u0003\u0012\u010f\b\u0012"+
		"\u0003\u0012\u0111\b\u0012\u0001\u0013\u0001\u0013\u0001\u0013\u0003\u0013"+
		"\u0116\b\u0013\u0001\u0014\u0001\u0014\u0001\u0014\u0001\u0014\u0001\u0014"+
		"\u0001\u0014\u0001\u0014\u0001\u0014\u0001\u0014\u0001\u0014\u0003\u0014"+
		"\u0122\b\u0014\u0001\u0015\u0001\u0015\u0001\u0015\u0003\u0015\u0127\b"+
		"\u0015\u0001\u0015\u0001\u0015\u0001\u0015\u0001\u0016\u0001\u0016\u0001"+
		"\u0016\u0003\u0016\u012f\b\u0016\u0001\u0017\u0001\u0017\u0001\u0017\u0001"+
		"\u0017\u0003\u0017\u0135\b\u0017\u0001\u0018\u0001\u0018\u0003\u0018\u0139"+
		"\b\u0018\u0001\u0018\u0001\u0018\u0005\u0018\u013d\b\u0018\n\u0018\f\u0018"+
		"\u0140\t\u0018\u0001\u0018\u0001\u0018\u0001\u0019\u0001\u0019\u0001\u0019"+
		"\u0001\u0019\u0005\u0019\u0148\b\u0019\n\u0019\f\u0019\u014b\t\u0019\u0001"+
		"\u0019\u0001\u0019\u0001\u0019\u0005\u0019\u0150\b\u0019\n\u0019\f\u0019"+
		"\u0153\t\u0019\u0003\u0019\u0155\b\u0019\u0001\u001a\u0001\u001a\u0001"+
		"\u001a\u0003\u001a\u015a\b\u001a\u0001\u001b\u0001\u001b\u0001\u001c\u0001"+
		"\u001c\u0001\u001c\u0005\u001c\u0161\b\u001c\n\u001c\f\u001c\u0164\t\u001c"+
		"\u0001\u001d\u0001\u001d\u0001\u001d\u0001\u001d\u0001\u001d\u0001\u001d"+
		"\u0001\u001d\u0001\u001d\u0001\u001d\u0001\u001d\u0003\u001d\u0170\b\u001d"+
		"\u0001\u001d\u0001\u001d\u0001\u001d\u0001\u001d\u0001\u001d\u0001\u001d"+
		"\u0001\u001d\u0001\u001d\u0001\u001d\u0001\u001d\u0001\u001d\u0001\u001d"+
		"\u0001\u001d\u0001\u001d\u0001\u001d\u0001\u001d\u0001\u001d\u0001\u001d"+
		"\u0001\u001d\u0001\u001d\u0001\u001d\u0001\u001d\u0001\u001d\u0001\u001d"+
		"\u0001\u001d\u0001\u001d\u0001\u001d\u0001\u001d\u0001\u001d\u0001\u001d"+
		"\u0001\u001d\u0001\u001d\u0001\u001d\u0001\u001d\u0001\u001d\u0005\u001d"+
		"\u0195\b\u001d\n\u001d\f\u001d\u0198\t\u001d\u0001\u001e\u0001\u001e\u0001"+
		"\u001e\u0001\u001e\u0001\u001e\u0001\u001e\u0001\u001e\u0001\u001e\u0003"+
		"\u001e\u01a2\b\u001e\u0001\u001e\u0001\u001e\u0001\u001e\u0001\u001e\u0003"+
		"\u001e\u01a8\b\u001e\u0001\u001e\u0001\u001e\u0001\u001e\u0001\u001e\u0001"+
		"\u001e\u0001\u001e\u0005\u001e\u01b0\b\u001e\n\u001e\f\u001e\u01b3\t\u001e"+
		"\u0001\u001f\u0001\u001f\u0001\u001f\u0001\u001f\u0001\u001f\u0001\u001f"+
		"\u0003\u001f\u01bb\b\u001f\u0001 \u0001 \u0001 \u0001 \u0001 \u0001 \u0001"+
		" \u0003 \u01c4\b \u0001!\u0001!\u0001!\u0003!\u01c9\b!\u0001!\u0001!\u0001"+
		"\"\u0001\"\u0001\"\u0005\"\u01d0\b\"\n\"\f\"\u01d3\t\"\u0001\"\u0003\""+
		"\u01d6\b\"\u0001#\u0001#\u0001#\u0003#\u01db\b#\u0001#\u0001#\u0003#\u01df"+
		"\b#\u0001$\u0001$\u0001$\u0001$\u0001$\u0001$\u0001$\u0001$\u0001$\u0001"+
		"$\u0001$\u0003$\u01ec\b$\u0001%\u0001%\u0001%\u0001%\u0001%\u0001%\u0001"+
		"%\u0001%\u0001%\u0001%\u0001%\u0001%\u0001%\u0001%\u0001%\u0001%\u0003"+
		"%\u01fe\b%\u0001&\u0001&\u0001&\u0001&\u0001&\u0003&\u0205\b&\u0001&\u0000"+
		"\u0003\u001e:<\'\u0000\u0002\u0004\u0006\b\n\f\u000e\u0010\u0012\u0014"+
		"\u0016\u0018\u001a\u001c\u001e \"$&(*,.02468:<>@BDFHJL\u0000\u0005\u0001"+
		"\u0000\u0016\u0019\u0001\u0000\u001b\u001c\u0001\u0000(*\u0001\u0000&"+
		"\'\u0002\u0000\u001f\",-\u0245\u0000Q\u0001\u0000\u0000\u0000\u0002_\u0001"+
		"\u0000\u0000\u0000\u0004a\u0001\u0000\u0000\u0000\u0006r\u0001\u0000\u0000"+
		"\u0000\bt\u0001\u0000\u0000\u0000\n|\u0001\u0000\u0000\u0000\f\u0084\u0001"+
		"\u0000\u0000\u0000\u000e\u0087\u0001\u0000\u0000\u0000\u0010\u00bc\u0001"+
		"\u0000\u0000\u0000\u0012\u00be\u0001\u0000\u0000\u0000\u0014\u00c5\u0001"+
		"\u0000\u0000\u0000\u0016\u00cb\u0001\u0000\u0000\u0000\u0018\u00d3\u0001"+
		"\u0000\u0000\u0000\u001a\u00d7\u0001\u0000\u0000\u0000\u001c\u00db\u0001"+
		"\u0000\u0000\u0000\u001e\u00e7\u0001\u0000\u0000\u0000 \u00f3\u0001\u0000"+
		"\u0000\u0000\"\u00f7\u0001\u0000\u0000\u0000$\u0110\u0001\u0000\u0000"+
		"\u0000&\u0115\u0001\u0000\u0000\u0000(\u0121\u0001\u0000\u0000\u0000*"+
		"\u0123\u0001\u0000\u0000\u0000,\u012e\u0001\u0000\u0000\u0000.\u0134\u0001"+
		"\u0000\u0000\u00000\u0136\u0001\u0000\u0000\u00002\u0154\u0001\u0000\u0000"+
		"\u00004\u0159\u0001\u0000\u0000\u00006\u015b\u0001\u0000\u0000\u00008"+
		"\u015d\u0001\u0000\u0000\u0000:\u016f\u0001\u0000\u0000\u0000<\u0199\u0001"+
		"\u0000\u0000\u0000>\u01ba\u0001\u0000\u0000\u0000@\u01c3\u0001\u0000\u0000"+
		"\u0000B\u01c5\u0001\u0000\u0000\u0000D\u01cc\u0001\u0000\u0000\u0000F"+
		"\u01de\u0001\u0000\u0000\u0000H\u01eb\u0001\u0000\u0000\u0000J\u01fd\u0001"+
		"\u0000\u0000\u0000L\u0204\u0001\u0000\u0000\u0000NP\u0003\u0002\u0001"+
		"\u0000ON\u0001\u0000\u0000\u0000PS\u0001\u0000\u0000\u0000QO\u0001\u0000"+
		"\u0000\u0000QR\u0001\u0000\u0000\u0000RT\u0001\u0000\u0000\u0000SQ\u0001"+
		"\u0000\u0000\u0000TU\u0005\u0000\u0000\u0001U\u0001\u0001\u0000\u0000"+
		"\u0000V`\u0003\u0004\u0002\u0000WY\u0003\u0012\t\u0000XZ\u00056\u0000"+
		"\u0000YX\u0001\u0000\u0000\u0000YZ\u0001\u0000\u0000\u0000Z`\u0001\u0000"+
		"\u0000\u0000[]\u0003\u0014\n\u0000\\^\u00056\u0000\u0000]\\\u0001\u0000"+
		"\u0000\u0000]^\u0001\u0000\u0000\u0000^`\u0001\u0000\u0000\u0000_V\u0001"+
		"\u0000\u0000\u0000_W\u0001\u0000\u0000\u0000_[\u0001\u0000\u0000\u0000"+
		"`\u0003\u0001\u0000\u0000\u0000ab\u0005\u0003\u0000\u0000bc\u0005=\u0000"+
		"\u0000ce\u0005/\u0000\u0000df\u0003\n\u0005\u0000ed\u0001\u0000\u0000"+
		"\u0000ef\u0001\u0000\u0000\u0000fg\u0001\u0000\u0000\u0000gi\u00050\u0000"+
		"\u0000hj\u0003\u0006\u0003\u0000ih\u0001\u0000\u0000\u0000ij\u0001\u0000"+
		"\u0000\u0000jk\u0001\u0000\u0000\u0000kl\u0003\u000e\u0007\u0000l\u0005"+
		"\u0001\u0000\u0000\u0000ms\u0003H$\u0000no\u0005/\u0000\u0000op\u0003"+
		"\b\u0004\u0000pq\u00050\u0000\u0000qs\u0001\u0000\u0000\u0000rm\u0001"+
		"\u0000\u0000\u0000rn\u0001\u0000\u0000\u0000s\u0007\u0001\u0000\u0000"+
		"\u0000ty\u0003H$\u0000uv\u00055\u0000\u0000vx\u0003H$\u0000wu\u0001\u0000"+
		"\u0000\u0000x{\u0001\u0000\u0000\u0000yw\u0001\u0000\u0000\u0000yz\u0001"+
		"\u0000\u0000\u0000z\t\u0001\u0000\u0000\u0000{y\u0001\u0000\u0000\u0000"+
		"|\u0081\u0003\f\u0006\u0000}~\u00055\u0000\u0000~\u0080\u0003\f\u0006"+
		"\u0000\u007f}\u0001\u0000\u0000\u0000\u0080\u0083\u0001\u0000\u0000\u0000"+
		"\u0081\u007f\u0001\u0000\u0000\u0000\u0081\u0082\u0001\u0000\u0000\u0000"+
		"\u0082\u000b\u0001\u0000\u0000\u0000\u0083\u0081\u0001\u0000\u0000\u0000"+
		"\u0084\u0085\u0005=\u0000\u0000\u0085\u0086\u0003H$\u0000\u0086\r\u0001"+
		"\u0000\u0000\u0000\u0087\u008b\u00051\u0000\u0000\u0088\u008a\u0003\u0010"+
		"\b\u0000\u0089\u0088\u0001\u0000\u0000\u0000\u008a\u008d\u0001\u0000\u0000"+
		"\u0000\u008b\u0089\u0001\u0000\u0000\u0000\u008b\u008c\u0001\u0000\u0000"+
		"\u0000\u008c\u008e\u0001\u0000\u0000\u0000\u008d\u008b\u0001\u0000\u0000"+
		"\u0000\u008e\u008f\u00052\u0000\u0000\u008f\u000f\u0001\u0000\u0000\u0000"+
		"\u0090\u0092\u0003\u0012\t\u0000\u0091\u0093\u00056\u0000\u0000\u0092"+
		"\u0091\u0001\u0000\u0000\u0000\u0092\u0093\u0001\u0000\u0000\u0000\u0093"+
		"\u00bd\u0001\u0000\u0000\u0000\u0094\u0096\u0003\u0014\n\u0000\u0095\u0097"+
		"\u00056\u0000\u0000\u0096\u0095\u0001\u0000\u0000\u0000\u0096\u0097\u0001"+
		"\u0000\u0000\u0000\u0097\u00bd\u0001\u0000\u0000\u0000\u0098\u009a\u0003"+
		"\u0018\f\u0000\u0099\u009b\u00056\u0000\u0000\u009a\u0099\u0001\u0000"+
		"\u0000\u0000\u009a\u009b\u0001\u0000\u0000\u0000\u009b\u00bd\u0001\u0000"+
		"\u0000\u0000\u009c\u009e\u0003\u001a\r\u0000\u009d\u009f\u00056\u0000"+
		"\u0000\u009e\u009d\u0001\u0000\u0000\u0000\u009e\u009f\u0001\u0000\u0000"+
		"\u0000\u009f\u00bd\u0001\u0000\u0000\u0000\u00a0\u00a2\u0003 \u0010\u0000"+
		"\u00a1\u00a3\u00056\u0000\u0000\u00a2\u00a1\u0001\u0000\u0000\u0000\u00a2"+
		"\u00a3\u0001\u0000\u0000\u0000\u00a3\u00bd\u0001\u0000\u0000\u0000\u00a4"+
		"\u00a6\u0003\"\u0011\u0000\u00a5\u00a7\u00056\u0000\u0000\u00a6\u00a5"+
		"\u0001\u0000\u0000\u0000\u00a6\u00a7\u0001\u0000\u0000\u0000\u00a7\u00bd"+
		"\u0001\u0000\u0000\u0000\u00a8\u00bd\u0003$\u0012\u0000\u00a9\u00bd\u0003"+
		"(\u0014\u0000\u00aa\u00bd\u00030\u0018\u0000\u00ab\u00ad\u00034\u001a"+
		"\u0000\u00ac\u00ae\u00056\u0000\u0000\u00ad\u00ac\u0001\u0000\u0000\u0000"+
		"\u00ad\u00ae\u0001\u0000\u0000\u0000\u00ae\u00bd\u0001\u0000\u0000\u0000"+
		"\u00af\u00b1\u0005\u000b\u0000\u0000\u00b0\u00b2\u00056\u0000\u0000\u00b1"+
		"\u00b0\u0001\u0000\u0000\u0000\u00b1\u00b2\u0001\u0000\u0000\u0000\u00b2"+
		"\u00bd\u0001\u0000\u0000\u0000\u00b3\u00b5\u0005\f\u0000\u0000\u00b4\u00b6"+
		"\u00056\u0000\u0000\u00b5\u00b4\u0001\u0000\u0000\u0000\u00b5\u00b6\u0001"+
		"\u0000\u0000\u0000\u00b6\u00bd\u0001\u0000\u0000\u0000\u00b7\u00b9\u0003"+
		"6\u001b\u0000\u00b8\u00ba\u00056\u0000\u0000\u00b9\u00b8\u0001\u0000\u0000"+
		"\u0000\u00b9\u00ba\u0001\u0000\u0000\u0000\u00ba\u00bd\u0001\u0000\u0000"+
		"\u0000\u00bb\u00bd\u0003\u000e\u0007\u0000\u00bc\u0090\u0001\u0000\u0000"+
		"\u0000\u00bc\u0094\u0001\u0000\u0000\u0000\u00bc\u0098\u0001\u0000\u0000"+
		"\u0000\u00bc\u009c\u0001\u0000\u0000\u0000\u00bc\u00a0\u0001\u0000\u0000"+
		"\u0000\u00bc\u00a4\u0001\u0000\u0000\u0000\u00bc\u00a8\u0001\u0000\u0000"+
		"\u0000\u00bc\u00a9\u0001\u0000\u0000\u0000\u00bc\u00aa\u0001\u0000\u0000"+
		"\u0000\u00bc\u00ab\u0001\u0000\u0000\u0000\u00bc\u00af\u0001\u0000\u0000"+
		"\u0000\u00bc\u00b3\u0001\u0000\u0000\u0000\u00bc\u00b7\u0001\u0000\u0000"+
		"\u0000\u00bc\u00bb\u0001\u0000\u0000\u0000\u00bd\u0011\u0001\u0000\u0000"+
		"\u0000\u00be\u00bf\u0005\u0001\u0000\u0000\u00bf\u00c0\u0003\u0016\u000b"+
		"\u0000\u00c0\u00c3\u0003H$\u0000\u00c1\u00c2\u0005%\u0000\u0000\u00c2"+
		"\u00c4\u00038\u001c\u0000\u00c3\u00c1\u0001\u0000\u0000\u0000\u00c3\u00c4"+
		"\u0001\u0000\u0000\u0000\u00c4\u0013\u0001\u0000\u0000\u0000\u00c5\u00c6"+
		"\u0005\u0002\u0000\u0000\u00c6\u00c7\u0005=\u0000\u0000\u00c7\u00c8\u0003"+
		"H$\u0000\u00c8\u00c9\u0005%\u0000\u0000\u00c9\u00ca\u0003:\u001d\u0000"+
		"\u00ca\u0015\u0001\u0000\u0000\u0000\u00cb\u00d0\u0005=\u0000\u0000\u00cc"+
		"\u00cd\u00055\u0000\u0000\u00cd\u00cf\u0005=\u0000\u0000\u00ce\u00cc\u0001"+
		"\u0000\u0000\u0000\u00cf\u00d2\u0001\u0000\u0000\u0000\u00d0\u00ce\u0001"+
		"\u0000\u0000\u0000\u00d0\u00d1\u0001\u0000\u0000\u0000\u00d1\u0017\u0001"+
		"\u0000\u0000\u0000\u00d2\u00d0\u0001\u0000\u0000\u0000\u00d3\u00d4\u0003"+
		"\u0016\u000b\u0000\u00d4\u00d5\u0005\u001a\u0000\u0000\u00d5\u00d6\u0003"+
		"8\u001c\u0000\u00d6\u0019\u0001\u0000\u0000\u0000\u00d7\u00d8\u0003\u001c"+
		"\u000e\u0000\u00d8\u00d9\u0005%\u0000\u0000\u00d9\u00da\u00038\u001c\u0000"+
		"\u00da\u001b\u0001\u0000\u0000\u0000\u00db\u00e0\u0003\u001e\u000f\u0000"+
		"\u00dc\u00dd\u00055\u0000\u0000\u00dd\u00df\u0003\u001e\u000f\u0000\u00de"+
		"\u00dc\u0001\u0000\u0000\u0000\u00df\u00e2\u0001\u0000\u0000\u0000\u00e0"+
		"\u00de\u0001\u0000\u0000\u0000\u00e0\u00e1\u0001\u0000\u0000\u0000\u00e1"+
		"\u001d\u0001\u0000\u0000\u0000\u00e2\u00e0\u0001\u0000\u0000\u0000\u00e3"+
		"\u00e4\u0006\u000f\uffff\uffff\u0000\u00e4\u00e8\u0005=\u0000\u0000\u00e5"+
		"\u00e6\u0005(\u0000\u0000\u00e6\u00e8\u0003\u001e\u000f\u0001\u00e7\u00e3"+
		"\u0001\u0000\u0000\u0000\u00e7\u00e5\u0001\u0000\u0000\u0000\u00e8\u00f0"+
		"\u0001\u0000\u0000\u0000\u00e9\u00ea\n\u0002\u0000\u0000\u00ea\u00eb\u0005"+
		"3\u0000\u0000\u00eb\u00ec\u0003:\u001d\u0000\u00ec\u00ed\u00054\u0000"+
		"\u0000\u00ed\u00ef\u0001\u0000\u0000\u0000\u00ee\u00e9\u0001\u0000\u0000"+
		"\u0000\u00ef\u00f2\u0001\u0000\u0000\u0000\u00f0\u00ee\u0001\u0000\u0000"+
		"\u0000\u00f0\u00f1\u0001\u0000\u0000\u0000\u00f1\u001f\u0001\u0000\u0000"+
		"\u0000\u00f2\u00f0\u0001\u0000\u0000\u0000\u00f3\u00f4\u0003\u001e\u000f"+
		"\u0000\u00f4\u00f5\u0007\u0000\u0000\u0000\u00f5\u00f6\u0003:\u001d\u0000"+
		"\u00f6!\u0001\u0000\u0000\u0000\u00f7\u00f8\u0003\u001e\u000f\u0000\u00f8"+
		"\u00f9\u0007\u0001\u0000\u0000\u00f9#\u0001\u0000\u0000\u0000\u00fa\u00fb"+
		"\u0005\u0005\u0000\u0000\u00fb\u00fc\u0003&\u0013\u0000\u00fc\u00fd\u0005"+
		"6\u0000\u0000\u00fd\u00fe\u0003:\u001d\u0000\u00fe\u0104\u0003\u000e\u0007"+
		"\u0000\u00ff\u0102\u0005\u0006\u0000\u0000\u0100\u0103\u0003$\u0012\u0000"+
		"\u0101\u0103\u0003\u000e\u0007\u0000\u0102\u0100\u0001\u0000\u0000\u0000"+
		"\u0102\u0101\u0001\u0000\u0000\u0000\u0103\u0105\u0001\u0000\u0000\u0000"+
		"\u0104\u00ff\u0001\u0000\u0000\u0000\u0104\u0105\u0001\u0000\u0000\u0000"+
		"\u0105\u0111\u0001\u0000\u0000\u0000\u0106\u0107\u0005\u0005\u0000\u0000"+
		"\u0107\u0108\u0003:\u001d\u0000\u0108\u010e\u0003\u000e\u0007\u0000\u0109"+
		"\u010c\u0005\u0006\u0000\u0000\u010a\u010d\u0003$\u0012\u0000\u010b\u010d"+
		"\u0003\u000e\u0007\u0000\u010c\u010a\u0001\u0000\u0000\u0000\u010c\u010b"+
		"\u0001\u0000\u0000\u0000\u010d\u010f\u0001\u0000\u0000\u0000\u010e\u0109"+
		"\u0001\u0000\u0000\u0000\u010e\u010f\u0001\u0000\u0000\u0000\u010f\u0111"+
		"\u0001\u0000\u0000\u0000\u0110\u00fa\u0001\u0000\u0000\u0000\u0110\u0106"+
		"\u0001\u0000\u0000\u0000\u0111%\u0001\u0000\u0000\u0000\u0112\u0116\u0003"+
		"\u0012\t\u0000\u0113\u0116\u0003\u0018\f\u0000\u0114\u0116\u0003\u001a"+
		"\r\u0000\u0115\u0112\u0001\u0000\u0000\u0000\u0115\u0113\u0001\u0000\u0000"+
		"\u0000\u0115\u0114\u0001\u0000\u0000\u0000\u0116\'\u0001\u0000\u0000\u0000"+
		"\u0117\u0118\u0005\u0007\u0000\u0000\u0118\u0122\u0003\u000e\u0007\u0000"+
		"\u0119\u011a\u0005\u0007\u0000\u0000\u011a\u011b\u0003*\u0015\u0000\u011b"+
		"\u011c\u0003\u000e\u0007\u0000\u011c\u0122\u0001\u0000\u0000\u0000\u011d"+
		"\u011e\u0005\u0007\u0000\u0000\u011e\u011f\u0003:\u001d\u0000\u011f\u0120"+
		"\u0003\u000e\u0007\u0000\u0120\u0122\u0001\u0000\u0000\u0000\u0121\u0117"+
		"\u0001\u0000\u0000\u0000\u0121\u0119\u0001\u0000\u0000\u0000\u0121\u011d"+
		"\u0001\u0000\u0000\u0000\u0122)\u0001\u0000\u0000\u0000\u0123\u0124\u0003"+
		",\u0016\u0000\u0124\u0126\u00056\u0000\u0000\u0125\u0127\u0003:\u001d"+
		"\u0000\u0126\u0125\u0001\u0000\u0000\u0000\u0126\u0127\u0001\u0000\u0000"+
		"\u0000\u0127\u0128\u0001\u0000\u0000\u0000\u0128\u0129\u00056\u0000\u0000"+
		"\u0129\u012a\u0003.\u0017\u0000\u012a+\u0001\u0000\u0000\u0000\u012b\u012f"+
		"\u0003\u0018\f\u0000\u012c\u012f\u0003\u001a\r\u0000\u012d\u012f\u0001"+
		"\u0000\u0000\u0000\u012e\u012b\u0001\u0000\u0000\u0000\u012e\u012c\u0001"+
		"\u0000\u0000\u0000\u012e\u012d\u0001\u0000\u0000\u0000\u012f-\u0001\u0000"+
		"\u0000\u0000\u0130\u0135\u0003\"\u0011\u0000\u0131\u0135\u0003 \u0010"+
		"\u0000\u0132\u0135\u0003\u001a\r\u0000\u0133\u0135\u0001\u0000\u0000\u0000"+
		"\u0134\u0130\u0001\u0000\u0000\u0000\u0134\u0131\u0001\u0000\u0000\u0000"+
		"\u0134\u0132\u0001\u0000\u0000\u0000\u0134\u0133\u0001\u0000\u0000\u0000"+
		"\u0135/\u0001\u0000\u0000\u0000\u0136\u0138\u0005\b\u0000\u0000\u0137"+
		"\u0139\u0003:\u001d\u0000\u0138\u0137\u0001\u0000\u0000\u0000\u0138\u0139"+
		"\u0001\u0000\u0000\u0000\u0139\u013a\u0001\u0000\u0000\u0000\u013a\u013e"+
		"\u00051\u0000\u0000\u013b\u013d\u00032\u0019\u0000\u013c\u013b\u0001\u0000"+
		"\u0000\u0000\u013d\u0140\u0001\u0000\u0000\u0000\u013e\u013c\u0001\u0000"+
		"\u0000\u0000\u013e\u013f\u0001\u0000\u0000\u0000\u013f\u0141\u0001\u0000"+
		"\u0000\u0000\u0140\u013e\u0001\u0000\u0000\u0000\u0141\u0142\u00052\u0000"+
		"\u0000\u01421\u0001\u0000\u0000\u0000\u0143\u0144\u0005\t\u0000\u0000"+
		"\u0144\u0145\u00038\u001c\u0000\u0145\u0149\u00057\u0000\u0000\u0146\u0148"+
		"\u0003\u0010\b\u0000\u0147\u0146\u0001\u0000\u0000\u0000\u0148\u014b\u0001"+
		"\u0000\u0000\u0000\u0149\u0147\u0001\u0000\u0000\u0000\u0149\u014a\u0001"+
		"\u0000\u0000\u0000\u014a\u0155\u0001\u0000\u0000\u0000\u014b\u0149\u0001"+
		"\u0000\u0000\u0000\u014c\u014d\u0005\n\u0000\u0000\u014d\u0151\u00057"+
		"\u0000\u0000\u014e\u0150\u0003\u0010\b\u0000\u014f\u014e\u0001\u0000\u0000"+
		"\u0000\u0150\u0153\u0001\u0000\u0000\u0000\u0151\u014f\u0001\u0000\u0000"+
		"\u0000\u0151\u0152\u0001\u0000\u0000\u0000\u0152\u0155\u0001\u0000\u0000"+
		"\u0000\u0153\u0151\u0001\u0000\u0000\u0000\u0154\u0143\u0001\u0000\u0000"+
		"\u0000\u0154\u014c\u0001\u0000\u0000\u0000\u01553\u0001\u0000\u0000\u0000"+
		"\u0156\u0157\u0005\u0004\u0000\u0000\u0157\u015a\u00038\u001c\u0000\u0158"+
		"\u015a\u0005\u0004\u0000\u0000\u0159\u0156\u0001\u0000\u0000\u0000\u0159"+
		"\u0158\u0001\u0000\u0000\u0000\u015a5\u0001\u0000\u0000\u0000\u015b\u015c"+
		"\u0003:\u001d\u0000\u015c7\u0001\u0000\u0000\u0000\u015d\u0162\u0003:"+
		"\u001d\u0000\u015e\u015f\u00055\u0000\u0000\u015f\u0161\u0003:\u001d\u0000"+
		"\u0160\u015e\u0001\u0000\u0000\u0000\u0161\u0164\u0001\u0000\u0000\u0000"+
		"\u0162\u0160\u0001\u0000\u0000\u0000\u0162\u0163\u0001\u0000\u0000\u0000"+
		"\u01639\u0001\u0000\u0000\u0000\u0164\u0162\u0001\u0000\u0000\u0000\u0165"+
		"\u0166\u0006\u001d\uffff\uffff\u0000\u0166\u0167\u0005\'\u0000\u0000\u0167"+
		"\u0170\u0003:\u001d\r\u0168\u0169\u0005+\u0000\u0000\u0169\u0170\u0003"+
		":\u001d\f\u016a\u016b\u0005.\u0000\u0000\u016b\u0170\u0003:\u001d\u000b"+
		"\u016c\u016d\u0005(\u0000\u0000\u016d\u0170\u0003:\u001d\n\u016e\u0170"+
		"\u0003<\u001e\u0000\u016f\u0165\u0001\u0000\u0000\u0000\u016f\u0168\u0001"+
		"\u0000\u0000\u0000\u016f\u016a\u0001\u0000\u0000\u0000\u016f\u016c\u0001"+
		"\u0000\u0000\u0000\u016f\u016e\u0001\u0000\u0000\u0000\u0170\u0196\u0001"+
		"\u0000\u0000\u0000\u0171\u0172\n\t\u0000\u0000\u0172\u0173\u0007\u0002"+
		"\u0000\u0000\u0173\u0195\u0003:\u001d\n\u0174\u0175\n\b\u0000\u0000\u0175"+
		"\u0176\u0007\u0003\u0000\u0000\u0176\u0195\u0003:\u001d\t\u0177\u0178"+
		"\n\u0007\u0000\u0000\u0178\u0179\u0007\u0004\u0000\u0000\u0179\u0195\u0003"+
		":\u001d\b\u017a\u017b\n\u0004\u0000\u0000\u017b\u017c\u0005\u001d\u0000"+
		"\u0000\u017c\u0195\u0003:\u001d\u0005\u017d\u017e\n\u0003\u0000\u0000"+
		"\u017e\u017f\u0005\u001e\u0000\u0000\u017f\u0195\u0003:\u001d\u0004\u0180"+
		"\u0181\n\u0002\u0000\u0000\u0181\u0182\u0005#\u0000\u0000\u0182\u0195"+
		"\u0003:\u001d\u0003\u0183\u0184\n\u0006\u0000\u0000\u0184\u0185\u0005"+
		"\r\u0000\u0000\u0185\u0186\u00053\u0000\u0000\u0186\u0187\u0003:\u001d"+
		"\u0000\u0187\u0188\u0005$\u0000\u0000\u0188\u0189\u0003:\u001d\u0000\u0189"+
		"\u018a\u00054\u0000\u0000\u018a\u0195\u0001\u0000\u0000\u0000\u018b\u018c"+
		"\n\u0005\u0000\u0000\u018c\u018d\u0005\u000e\u0000\u0000\u018d\u018e\u0005"+
		"\r\u0000\u0000\u018e\u018f\u00053\u0000\u0000\u018f\u0190\u0003:\u001d"+
		"\u0000\u0190\u0191\u0005$\u0000\u0000\u0191\u0192\u0003:\u001d\u0000\u0192"+
		"\u0193\u00054\u0000\u0000\u0193\u0195\u0001\u0000\u0000\u0000\u0194\u0171"+
		"\u0001\u0000\u0000\u0000\u0194\u0174\u0001\u0000\u0000\u0000\u0194\u0177"+
		"\u0001\u0000\u0000\u0000\u0194\u017a\u0001\u0000\u0000\u0000\u0194\u017d"+
		"\u0001\u0000\u0000\u0000\u0194\u0180\u0001\u0000\u0000\u0000\u0194\u0183"+
		"\u0001\u0000\u0000\u0000\u0194\u018b\u0001\u0000\u0000\u0000\u0195\u0198"+
		"\u0001\u0000\u0000\u0000\u0196\u0194\u0001\u0000\u0000\u0000\u0196\u0197"+
		"\u0001\u0000\u0000\u0000\u0197;\u0001\u0000\u0000\u0000\u0198\u0196\u0001"+
		"\u0000\u0000\u0000\u0199\u019a\u0006\u001e\uffff\uffff\u0000\u019a\u019b"+
		"\u0003>\u001f\u0000\u019b\u01b1\u0001\u0000\u0000\u0000\u019c\u019d\n"+
		"\u0004\u0000\u0000\u019d\u019e\u00058\u0000\u0000\u019e\u019f\u0005=\u0000"+
		"\u0000\u019f\u01a1\u0005/\u0000\u0000\u01a0\u01a2\u00038\u001c\u0000\u01a1"+
		"\u01a0\u0001\u0000\u0000\u0000\u01a1\u01a2\u0001\u0000\u0000\u0000\u01a2"+
		"\u01a3\u0001\u0000\u0000\u0000\u01a3\u01b0\u00050\u0000\u0000\u01a4\u01a5"+
		"\n\u0003\u0000\u0000\u01a5\u01a7\u0005/\u0000\u0000\u01a6\u01a8\u0003"+
		"8\u001c\u0000\u01a7\u01a6\u0001\u0000\u0000\u0000\u01a7\u01a8\u0001\u0000"+
		"\u0000\u0000\u01a8\u01a9\u0001\u0000\u0000\u0000\u01a9\u01b0\u00050\u0000"+
		"\u0000\u01aa\u01ab\n\u0002\u0000\u0000\u01ab\u01ac\u00053\u0000\u0000"+
		"\u01ac\u01ad\u0003:\u001d\u0000\u01ad\u01ae\u00054\u0000\u0000\u01ae\u01b0"+
		"\u0001\u0000\u0000\u0000\u01af\u019c\u0001\u0000\u0000\u0000\u01af\u01a4"+
		"\u0001\u0000\u0000\u0000\u01af\u01aa\u0001\u0000\u0000\u0000\u01b0\u01b3"+
		"\u0001\u0000\u0000\u0000\u01b1\u01af\u0001\u0000\u0000\u0000\u01b1\u01b2"+
		"\u0001\u0000\u0000\u0000\u01b2=\u0001\u0000\u0000\u0000\u01b3\u01b1\u0001"+
		"\u0000\u0000\u0000\u01b4\u01bb\u0003@ \u0000\u01b5\u01bb\u0005=\u0000"+
		"\u0000\u01b6\u01b7\u0005/\u0000\u0000\u01b7\u01b8\u0003:\u001d\u0000\u01b8"+
		"\u01b9\u00050\u0000\u0000\u01b9\u01bb\u0001\u0000\u0000\u0000\u01ba\u01b4"+
		"\u0001\u0000\u0000\u0000\u01ba\u01b5\u0001\u0000\u0000\u0000\u01ba\u01b6"+
		"\u0001\u0000\u0000\u0000\u01bb?\u0001\u0000\u0000\u0000\u01bc\u01c4\u0005"+
		":\u0000\u0000\u01bd\u01c4\u00059\u0000\u0000\u01be\u01c4\u0005\u0014\u0000"+
		"\u0000\u01bf\u01c4\u0005;\u0000\u0000\u01c0\u01c4\u0005<\u0000\u0000\u01c1"+
		"\u01c4\u0005\u0015\u0000\u0000\u01c2\u01c4\u0003B!\u0000\u01c3\u01bc\u0001"+
		"\u0000\u0000\u0000\u01c3\u01bd\u0001\u0000\u0000\u0000\u01c3\u01be\u0001"+
		"\u0000\u0000\u0000\u01c3\u01bf\u0001\u0000\u0000\u0000\u01c3\u01c0\u0001"+
		"\u0000\u0000\u0000\u01c3\u01c1\u0001\u0000\u0000\u0000\u01c3\u01c2\u0001"+
		"\u0000\u0000\u0000\u01c4A\u0001\u0000\u0000\u0000\u01c5\u01c6\u0003J%"+
		"\u0000\u01c6\u01c8\u00051\u0000\u0000\u01c7\u01c9\u0003D\"\u0000\u01c8"+
		"\u01c7\u0001\u0000\u0000\u0000\u01c8\u01c9\u0001\u0000\u0000\u0000\u01c9"+
		"\u01ca\u0001\u0000\u0000\u0000\u01ca\u01cb\u00052\u0000\u0000\u01cbC\u0001"+
		"\u0000\u0000\u0000\u01cc\u01d1\u0003F#\u0000\u01cd\u01ce\u00055\u0000"+
		"\u0000\u01ce\u01d0\u0003F#\u0000\u01cf\u01cd\u0001\u0000\u0000\u0000\u01d0"+
		"\u01d3\u0001\u0000\u0000\u0000\u01d1\u01cf\u0001\u0000\u0000\u0000\u01d1"+
		"\u01d2\u0001\u0000\u0000\u0000\u01d2\u01d5\u0001\u0000\u0000\u0000\u01d3"+
		"\u01d1\u0001\u0000\u0000\u0000\u01d4\u01d6\u00055\u0000\u0000\u01d5\u01d4"+
		"\u0001\u0000\u0000\u0000\u01d5\u01d6\u0001\u0000\u0000\u0000\u01d6E\u0001"+
		"\u0000\u0000\u0000\u01d7\u01df\u0003B!\u0000\u01d8\u01da\u00051\u0000"+
		"\u0000\u01d9\u01db\u0003D\"\u0000\u01da\u01d9\u0001\u0000\u0000\u0000"+
		"\u01da\u01db\u0001\u0000\u0000\u0000\u01db\u01dc\u0001\u0000\u0000\u0000"+
		"\u01dc\u01df\u00052\u0000\u0000\u01dd\u01df\u0003:\u001d\u0000\u01de\u01d7"+
		"\u0001\u0000\u0000\u0000\u01de\u01d8\u0001\u0000\u0000\u0000\u01de\u01dd"+
		"\u0001\u0000\u0000\u0000\u01dfG\u0001\u0000\u0000\u0000\u01e0\u01ec\u0003"+
		"L&\u0000\u01e1\u01e2\u0005(\u0000\u0000\u01e2\u01ec\u0003H$\u0000\u01e3"+
		"\u01e4\u00053\u0000\u0000\u01e4\u01e5\u00054\u0000\u0000\u01e5\u01ec\u0003"+
		"H$\u0000\u01e6\u01e7\u00053\u0000\u0000\u01e7\u01e8\u0003:\u001d\u0000"+
		"\u01e8\u01e9\u00054\u0000\u0000\u01e9\u01ea\u0003H$\u0000\u01ea\u01ec"+
		"\u0001\u0000\u0000\u0000\u01eb\u01e0\u0001\u0000\u0000\u0000\u01eb\u01e1"+
		"\u0001\u0000\u0000\u0000\u01eb\u01e3\u0001\u0000\u0000\u0000\u01eb\u01e6"+
		"\u0001\u0000\u0000\u0000\u01ecI\u0001\u0000\u0000\u0000\u01ed\u01ee\u0005"+
		"3\u0000\u0000\u01ee\u01ef\u0003:\u001d\u0000\u01ef\u01f0\u00054\u0000"+
		"\u0000\u01f0\u01f1\u0003J%\u0000\u01f1\u01fe\u0001\u0000\u0000\u0000\u01f2"+
		"\u01f3\u00053\u0000\u0000\u01f3\u01f4\u0003:\u001d\u0000\u01f4\u01f5\u0005"+
		"4\u0000\u0000\u01f5\u01f6\u0003L&\u0000\u01f6\u01fe\u0001\u0000\u0000"+
		"\u0000\u01f7\u01f8\u00053\u0000\u0000\u01f8\u01f9\u00054\u0000\u0000\u01f9"+
		"\u01fe\u0003J%\u0000\u01fa\u01fb\u00053\u0000\u0000\u01fb\u01fc\u0005"+
		"4\u0000\u0000\u01fc\u01fe\u0003L&\u0000\u01fd\u01ed\u0001\u0000\u0000"+
		"\u0000\u01fd\u01f2\u0001\u0000\u0000\u0000\u01fd\u01f7\u0001\u0000\u0000"+
		"\u0000\u01fd\u01fa\u0001\u0000\u0000\u0000\u01feK\u0001\u0000\u0000\u0000"+
		"\u01ff\u0205\u0005\u000f\u0000\u0000\u0200\u0205\u0005\u0010\u0000\u0000"+
		"\u0201\u0205\u0005\u0011\u0000\u0000\u0202\u0205\u0005\u0012\u0000\u0000"+
		"\u0203\u0205\u0005\u0013\u0000\u0000\u0204\u01ff\u0001\u0000\u0000\u0000"+
		"\u0204\u0200\u0001\u0000\u0000\u0000\u0204\u0201\u0001\u0000\u0000\u0000"+
		"\u0204\u0202\u0001\u0000\u0000\u0000\u0204\u0203\u0001\u0000\u0000\u0000"+
		"\u0205M\u0001\u0000\u0000\u0000<QY]_eiry\u0081\u008b\u0092\u0096\u009a"+
		"\u009e\u00a2\u00a6\u00ad\u00b1\u00b5\u00b9\u00bc\u00c3\u00d0\u00e0\u00e7"+
		"\u00f0\u0102\u0104\u010c\u010e\u0110\u0115\u0121\u0126\u012e\u0134\u0138"+
		"\u013e\u0149\u0151\u0154\u0159\u0162\u016f\u0194\u0196\u01a1\u01a7\u01af"+
		"\u01b1\u01ba\u01c3\u01c8\u01d1\u01d5\u01da\u01de\u01eb\u01fd\u0204";
	public static final ATN _ATN =
		new ATNDeserializer().deserialize(_serializedATN.toCharArray());
	static {
		_decisionToDFA = new DFA[_ATN.getNumberOfDecisions()];
		for (int i = 0; i < _ATN.getNumberOfDecisions(); i++) {
			_decisionToDFA[i] = new DFA(_ATN.getDecisionState(i), i);
		}
	}
}