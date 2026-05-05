<?php

/*
 * Generated from src/Golampi.g4 by ANTLR 4.13.2
 */

namespace {
	use Antlr\Antlr4\Runtime\Atn\ATN;
	use Antlr\Antlr4\Runtime\Atn\ATNDeserializer;
	use Antlr\Antlr4\Runtime\Atn\ParserATNSimulator;
	use Antlr\Antlr4\Runtime\Dfa\DFA;
	use Antlr\Antlr4\Runtime\Error\Exceptions\FailedPredicateException;
	use Antlr\Antlr4\Runtime\Error\Exceptions\NoViableAltException;
	use Antlr\Antlr4\Runtime\PredictionContexts\PredictionContextCache;
	use Antlr\Antlr4\Runtime\Error\Exceptions\RecognitionException;
	use Antlr\Antlr4\Runtime\RuleContext;
	use Antlr\Antlr4\Runtime\Token;
	use Antlr\Antlr4\Runtime\TokenStream;
	use Antlr\Antlr4\Runtime\Vocabulary;
	use Antlr\Antlr4\Runtime\VocabularyImpl;
	use Antlr\Antlr4\Runtime\RuntimeMetaData;
	use Antlr\Antlr4\Runtime\Parser;

	final class GolampiParser extends Parser
	{
		public const VAR = 1, CONST = 2, FUNC = 3, RETURN = 4, IF = 5, ELSE = 6, 
               FOR = 7, SWITCH = 8, CASE = 9, DEFAULT = 10, BREAK = 11, 
               CONTINUE = 12, IN = 13, NOT = 14, INT32 = 15, FLOAT32 = 16, 
               BOOL_TYPE = 17, RUNE_TYPE = 18, STRING_TYPE = 19, BOOL_LIT = 20, 
               NIL = 21, PLUS_ASSIGN = 22, MINUS_ASSIGN = 23, STAR_ASSIGN = 24, 
               DIV_ASSIGN = 25, DEFINE = 26, INC = 27, DEC = 28, AND = 29, 
               OR = 30, EQ = 31, NEQ = 32, LE = 33, GE = 34, PIPE = 35, 
               RANGE = 36, ASSIGN = 37, PLUS = 38, MINUS = 39, STAR = 40, 
               SLASH = 41, PERCENT = 42, BANG = 43, LT = 44, GT = 45, AMP = 46, 
               LPAREN = 47, RPAREN = 48, LBRACE = 49, RBRACE = 50, LBRACK = 51, 
               RBRACK = 52, COMMA = 53, SEMI = 54, COLON = 55, DOT = 56, 
               FLOAT_LIT = 57, INT_LIT = 58, RUNE_LIT = 59, STRING_LIT = 60, 
               ID = 61, WS = 62, NEWLINE = 63, LINE_COMMENT = 64, BLOCK_COMMENT = 65;

		public const RULE_program = 0, RULE_topDecl = 1, RULE_funcDecl = 2, RULE_returnType = 3, 
               RULE_typeList = 4, RULE_paramList = 5, RULE_param = 6, RULE_block = 7, 
               RULE_stmt = 8, RULE_varDecl = 9, RULE_constDecl = 10, RULE_idList = 11, 
               RULE_shortVarDecl = 12, RULE_assignStmt = 13, RULE_lvalueList = 14, 
               RULE_lvalue = 15, RULE_augAssignStmt = 16, RULE_incDecStmt = 17, 
               RULE_ifStmt = 18, RULE_ifInit = 19, RULE_forStmt = 20, RULE_forClause = 21, 
               RULE_forInit = 22, RULE_forPost = 23, RULE_switchStmt = 24, 
               RULE_caseClause = 25, RULE_returnStmt = 26, RULE_exprStmt = 27, 
               RULE_exprList = 28, RULE_expr = 29, RULE_primaryExpr = 30, 
               RULE_operand = 31, RULE_literal = 32, RULE_arrayLit = 33, 
               RULE_arrayElements = 34, RULE_arrayElement = 35, RULE_type_ = 36, 
               RULE_arrayType = 37, RULE_primitiveType = 38;

		/**
		 * @var array<string>
		 */
		public const RULE_NAMES = [
			'program', 'topDecl', 'funcDecl', 'returnType', 'typeList', 'paramList', 
			'param', 'block', 'stmt', 'varDecl', 'constDecl', 'idList', 'shortVarDecl', 
			'assignStmt', 'lvalueList', 'lvalue', 'augAssignStmt', 'incDecStmt', 
			'ifStmt', 'ifInit', 'forStmt', 'forClause', 'forInit', 'forPost', 'switchStmt', 
			'caseClause', 'returnStmt', 'exprStmt', 'exprList', 'expr', 'primaryExpr', 
			'operand', 'literal', 'arrayLit', 'arrayElements', 'arrayElement', 'type_', 
			'arrayType', 'primitiveType'
		];

		/**
		 * @var array<string|null>
		 */
		private const LITERAL_NAMES = [
		    null, "'var'", "'const'", "'func'", "'return'", "'if'", "'else'", 
		    "'for'", "'switch'", "'case'", "'default'", "'break'", "'continue'", 
		    "'in'", "'not'", null, null, "'bool'", "'rune'", "'string'", null, 
		    "'nil'", "'+='", "'-='", "'*='", "'/='", "':='", "'++'", "'--'", "'&&'", 
		    "'||'", "'=='", "'!='", "'<='", "'>='", "'|>'", "'..'", "'='", "'+'", 
		    "'-'", "'*'", "'/'", "'%'", "'!'", "'<'", "'>'", "'&'", "'('", "')'", 
		    "'{'", "'}'", "'['", "']'", "','", "';'", "':'", "'.'"
		];

		/**
		 * @var array<string>
		 */
		private const SYMBOLIC_NAMES = [
		    null, "VAR", "CONST", "FUNC", "RETURN", "IF", "ELSE", "FOR", "SWITCH", 
		    "CASE", "DEFAULT", "BREAK", "CONTINUE", "IN", "NOT", "INT32", "FLOAT32", 
		    "BOOL_TYPE", "RUNE_TYPE", "STRING_TYPE", "BOOL_LIT", "NIL", "PLUS_ASSIGN", 
		    "MINUS_ASSIGN", "STAR_ASSIGN", "DIV_ASSIGN", "DEFINE", "INC", "DEC", 
		    "AND", "OR", "EQ", "NEQ", "LE", "GE", "PIPE", "RANGE", "ASSIGN", "PLUS", 
		    "MINUS", "STAR", "SLASH", "PERCENT", "BANG", "LT", "GT", "AMP", "LPAREN", 
		    "RPAREN", "LBRACE", "RBRACE", "LBRACK", "RBRACK", "COMMA", "SEMI", 
		    "COLON", "DOT", "FLOAT_LIT", "INT_LIT", "RUNE_LIT", "STRING_LIT", 
		    "ID", "WS", "NEWLINE", "LINE_COMMENT", "BLOCK_COMMENT"
		];

		private const SERIALIZED_ATN =
			[4, 1, 65, 519, 2, 0, 7, 0, 2, 1, 7, 1, 2, 2, 7, 2, 2, 3, 7, 3, 2, 4, 
		    7, 4, 2, 5, 7, 5, 2, 6, 7, 6, 2, 7, 7, 7, 2, 8, 7, 8, 2, 9, 7, 9, 
		    2, 10, 7, 10, 2, 11, 7, 11, 2, 12, 7, 12, 2, 13, 7, 13, 2, 14, 7, 
		    14, 2, 15, 7, 15, 2, 16, 7, 16, 2, 17, 7, 17, 2, 18, 7, 18, 2, 19, 
		    7, 19, 2, 20, 7, 20, 2, 21, 7, 21, 2, 22, 7, 22, 2, 23, 7, 23, 2, 
		    24, 7, 24, 2, 25, 7, 25, 2, 26, 7, 26, 2, 27, 7, 27, 2, 28, 7, 28, 
		    2, 29, 7, 29, 2, 30, 7, 30, 2, 31, 7, 31, 2, 32, 7, 32, 2, 33, 7, 
		    33, 2, 34, 7, 34, 2, 35, 7, 35, 2, 36, 7, 36, 2, 37, 7, 37, 2, 38, 
		    7, 38, 1, 0, 5, 0, 80, 8, 0, 10, 0, 12, 0, 83, 9, 0, 1, 0, 1, 0, 1, 
		    1, 1, 1, 1, 1, 3, 1, 90, 8, 1, 1, 1, 1, 1, 3, 1, 94, 8, 1, 3, 1, 96, 
		    8, 1, 1, 2, 1, 2, 1, 2, 1, 2, 3, 2, 102, 8, 2, 1, 2, 1, 2, 3, 2, 106, 
		    8, 2, 1, 2, 1, 2, 1, 3, 1, 3, 1, 3, 1, 3, 1, 3, 3, 3, 115, 8, 3, 1, 
		    4, 1, 4, 1, 4, 5, 4, 120, 8, 4, 10, 4, 12, 4, 123, 9, 4, 1, 5, 1, 
		    5, 1, 5, 5, 5, 128, 8, 5, 10, 5, 12, 5, 131, 9, 5, 1, 6, 1, 6, 1, 
		    6, 1, 7, 1, 7, 5, 7, 138, 8, 7, 10, 7, 12, 7, 141, 9, 7, 1, 7, 1, 
		    7, 1, 8, 1, 8, 3, 8, 147, 8, 8, 1, 8, 1, 8, 3, 8, 151, 8, 8, 1, 8, 
		    1, 8, 3, 8, 155, 8, 8, 1, 8, 1, 8, 3, 8, 159, 8, 8, 1, 8, 1, 8, 3, 
		    8, 163, 8, 8, 1, 8, 1, 8, 3, 8, 167, 8, 8, 1, 8, 1, 8, 1, 8, 1, 8, 
		    1, 8, 3, 8, 174, 8, 8, 1, 8, 1, 8, 3, 8, 178, 8, 8, 1, 8, 1, 8, 3, 
		    8, 182, 8, 8, 1, 8, 1, 8, 3, 8, 186, 8, 8, 1, 8, 3, 8, 189, 8, 8, 
		    1, 9, 1, 9, 1, 9, 1, 9, 1, 9, 3, 9, 196, 8, 9, 1, 10, 1, 10, 1, 10, 
		    1, 10, 1, 10, 1, 10, 1, 11, 1, 11, 1, 11, 5, 11, 207, 8, 11, 10, 11, 
		    12, 11, 210, 9, 11, 1, 12, 1, 12, 1, 12, 1, 12, 1, 13, 1, 13, 1, 13, 
		    1, 13, 1, 14, 1, 14, 1, 14, 5, 14, 223, 8, 14, 10, 14, 12, 14, 226, 
		    9, 14, 1, 15, 1, 15, 1, 15, 1, 15, 3, 15, 232, 8, 15, 1, 15, 1, 15, 
		    1, 15, 1, 15, 1, 15, 5, 15, 239, 8, 15, 10, 15, 12, 15, 242, 9, 15, 
		    1, 16, 1, 16, 1, 16, 1, 16, 1, 17, 1, 17, 1, 17, 1, 18, 1, 18, 1, 
		    18, 1, 18, 1, 18, 1, 18, 1, 18, 1, 18, 3, 18, 259, 8, 18, 3, 18, 261, 
		    8, 18, 1, 18, 1, 18, 1, 18, 1, 18, 1, 18, 1, 18, 3, 18, 269, 8, 18, 
		    3, 18, 271, 8, 18, 3, 18, 273, 8, 18, 1, 19, 1, 19, 1, 19, 3, 19, 
		    278, 8, 19, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 1, 20, 
		    1, 20, 1, 20, 3, 20, 290, 8, 20, 1, 21, 1, 21, 1, 21, 3, 21, 295, 
		    8, 21, 1, 21, 1, 21, 1, 21, 1, 22, 1, 22, 1, 22, 3, 22, 303, 8, 22, 
		    1, 23, 1, 23, 1, 23, 1, 23, 3, 23, 309, 8, 23, 1, 24, 1, 24, 3, 24, 
		    313, 8, 24, 1, 24, 1, 24, 5, 24, 317, 8, 24, 10, 24, 12, 24, 320, 
		    9, 24, 1, 24, 1, 24, 1, 25, 1, 25, 1, 25, 1, 25, 5, 25, 328, 8, 25, 
		    10, 25, 12, 25, 331, 9, 25, 1, 25, 1, 25, 1, 25, 5, 25, 336, 8, 25, 
		    10, 25, 12, 25, 339, 9, 25, 3, 25, 341, 8, 25, 1, 26, 1, 26, 1, 26, 
		    3, 26, 346, 8, 26, 1, 27, 1, 27, 1, 28, 1, 28, 1, 28, 5, 28, 353, 
		    8, 28, 10, 28, 12, 28, 356, 9, 28, 1, 29, 1, 29, 1, 29, 1, 29, 1, 
		    29, 1, 29, 1, 29, 1, 29, 1, 29, 1, 29, 3, 29, 368, 8, 29, 1, 29, 1, 
		    29, 1, 29, 1, 29, 1, 29, 1, 29, 1, 29, 1, 29, 1, 29, 1, 29, 1, 29, 
		    1, 29, 1, 29, 1, 29, 1, 29, 1, 29, 1, 29, 1, 29, 1, 29, 1, 29, 1, 
		    29, 1, 29, 1, 29, 1, 29, 1, 29, 1, 29, 1, 29, 1, 29, 1, 29, 1, 29, 
		    1, 29, 1, 29, 1, 29, 1, 29, 1, 29, 5, 29, 405, 8, 29, 10, 29, 12, 
		    29, 408, 9, 29, 1, 30, 1, 30, 1, 30, 1, 30, 1, 30, 1, 30, 1, 30, 1, 
		    30, 3, 30, 418, 8, 30, 1, 30, 1, 30, 1, 30, 1, 30, 3, 30, 424, 8, 
		    30, 1, 30, 1, 30, 1, 30, 1, 30, 1, 30, 1, 30, 5, 30, 432, 8, 30, 10, 
		    30, 12, 30, 435, 9, 30, 1, 31, 1, 31, 1, 31, 1, 31, 1, 31, 1, 31, 
		    3, 31, 443, 8, 31, 1, 32, 1, 32, 1, 32, 1, 32, 1, 32, 1, 32, 1, 32, 
		    3, 32, 452, 8, 32, 1, 33, 1, 33, 1, 33, 3, 33, 457, 8, 33, 1, 33, 
		    1, 33, 1, 34, 1, 34, 1, 34, 5, 34, 464, 8, 34, 10, 34, 12, 34, 467, 
		    9, 34, 1, 34, 3, 34, 470, 8, 34, 1, 35, 1, 35, 1, 35, 3, 35, 475, 
		    8, 35, 1, 35, 1, 35, 3, 35, 479, 8, 35, 1, 36, 1, 36, 1, 36, 1, 36, 
		    1, 36, 1, 36, 1, 36, 1, 36, 1, 36, 1, 36, 1, 36, 3, 36, 492, 8, 36, 
		    1, 37, 1, 37, 1, 37, 1, 37, 1, 37, 1, 37, 1, 37, 1, 37, 1, 37, 1, 
		    37, 1, 37, 1, 37, 1, 37, 1, 37, 1, 37, 1, 37, 3, 37, 510, 8, 37, 1, 
		    38, 1, 38, 1, 38, 1, 38, 1, 38, 3, 38, 517, 8, 38, 1, 38, 0, 3, 30, 
		    58, 60, 39, 0, 2, 4, 6, 8, 10, 12, 14, 16, 18, 20, 22, 24, 26, 28, 
		    30, 32, 34, 36, 38, 40, 42, 44, 46, 48, 50, 52, 54, 56, 58, 60, 62, 
		    64, 66, 68, 70, 72, 74, 76, 0, 5, 1, 0, 22, 25, 1, 0, 27, 28, 1, 0, 
		    40, 42, 1, 0, 38, 39, 2, 0, 31, 34, 44, 45, 581, 0, 81, 1, 0, 0, 0, 
		    2, 95, 1, 0, 0, 0, 4, 97, 1, 0, 0, 0, 6, 114, 1, 0, 0, 0, 8, 116, 
		    1, 0, 0, 0, 10, 124, 1, 0, 0, 0, 12, 132, 1, 0, 0, 0, 14, 135, 1, 
		    0, 0, 0, 16, 188, 1, 0, 0, 0, 18, 190, 1, 0, 0, 0, 20, 197, 1, 0, 
		    0, 0, 22, 203, 1, 0, 0, 0, 24, 211, 1, 0, 0, 0, 26, 215, 1, 0, 0, 
		    0, 28, 219, 1, 0, 0, 0, 30, 231, 1, 0, 0, 0, 32, 243, 1, 0, 0, 0, 
		    34, 247, 1, 0, 0, 0, 36, 272, 1, 0, 0, 0, 38, 277, 1, 0, 0, 0, 40, 
		    289, 1, 0, 0, 0, 42, 291, 1, 0, 0, 0, 44, 302, 1, 0, 0, 0, 46, 308, 
		    1, 0, 0, 0, 48, 310, 1, 0, 0, 0, 50, 340, 1, 0, 0, 0, 52, 345, 1, 
		    0, 0, 0, 54, 347, 1, 0, 0, 0, 56, 349, 1, 0, 0, 0, 58, 367, 1, 0, 
		    0, 0, 60, 409, 1, 0, 0, 0, 62, 442, 1, 0, 0, 0, 64, 451, 1, 0, 0, 
		    0, 66, 453, 1, 0, 0, 0, 68, 460, 1, 0, 0, 0, 70, 478, 1, 0, 0, 0, 
		    72, 491, 1, 0, 0, 0, 74, 509, 1, 0, 0, 0, 76, 516, 1, 0, 0, 0, 78, 
		    80, 3, 2, 1, 0, 79, 78, 1, 0, 0, 0, 80, 83, 1, 0, 0, 0, 81, 79, 1, 
		    0, 0, 0, 81, 82, 1, 0, 0, 0, 82, 84, 1, 0, 0, 0, 83, 81, 1, 0, 0, 
		    0, 84, 85, 5, 0, 0, 1, 85, 1, 1, 0, 0, 0, 86, 96, 3, 4, 2, 0, 87, 
		    89, 3, 18, 9, 0, 88, 90, 5, 54, 0, 0, 89, 88, 1, 0, 0, 0, 89, 90, 
		    1, 0, 0, 0, 90, 96, 1, 0, 0, 0, 91, 93, 3, 20, 10, 0, 92, 94, 5, 54, 
		    0, 0, 93, 92, 1, 0, 0, 0, 93, 94, 1, 0, 0, 0, 94, 96, 1, 0, 0, 0, 
		    95, 86, 1, 0, 0, 0, 95, 87, 1, 0, 0, 0, 95, 91, 1, 0, 0, 0, 96, 3, 
		    1, 0, 0, 0, 97, 98, 5, 3, 0, 0, 98, 99, 5, 61, 0, 0, 99, 101, 5, 47, 
		    0, 0, 100, 102, 3, 10, 5, 0, 101, 100, 1, 0, 0, 0, 101, 102, 1, 0, 
		    0, 0, 102, 103, 1, 0, 0, 0, 103, 105, 5, 48, 0, 0, 104, 106, 3, 6, 
		    3, 0, 105, 104, 1, 0, 0, 0, 105, 106, 1, 0, 0, 0, 106, 107, 1, 0, 
		    0, 0, 107, 108, 3, 14, 7, 0, 108, 5, 1, 0, 0, 0, 109, 115, 3, 72, 
		    36, 0, 110, 111, 5, 47, 0, 0, 111, 112, 3, 8, 4, 0, 112, 113, 5, 48, 
		    0, 0, 113, 115, 1, 0, 0, 0, 114, 109, 1, 0, 0, 0, 114, 110, 1, 0, 
		    0, 0, 115, 7, 1, 0, 0, 0, 116, 121, 3, 72, 36, 0, 117, 118, 5, 53, 
		    0, 0, 118, 120, 3, 72, 36, 0, 119, 117, 1, 0, 0, 0, 120, 123, 1, 0, 
		    0, 0, 121, 119, 1, 0, 0, 0, 121, 122, 1, 0, 0, 0, 122, 9, 1, 0, 0, 
		    0, 123, 121, 1, 0, 0, 0, 124, 129, 3, 12, 6, 0, 125, 126, 5, 53, 0, 
		    0, 126, 128, 3, 12, 6, 0, 127, 125, 1, 0, 0, 0, 128, 131, 1, 0, 0, 
		    0, 129, 127, 1, 0, 0, 0, 129, 130, 1, 0, 0, 0, 130, 11, 1, 0, 0, 0, 
		    131, 129, 1, 0, 0, 0, 132, 133, 5, 61, 0, 0, 133, 134, 3, 72, 36, 
		    0, 134, 13, 1, 0, 0, 0, 135, 139, 5, 49, 0, 0, 136, 138, 3, 16, 8, 
		    0, 137, 136, 1, 0, 0, 0, 138, 141, 1, 0, 0, 0, 139, 137, 1, 0, 0, 
		    0, 139, 140, 1, 0, 0, 0, 140, 142, 1, 0, 0, 0, 141, 139, 1, 0, 0, 
		    0, 142, 143, 5, 50, 0, 0, 143, 15, 1, 0, 0, 0, 144, 146, 3, 18, 9, 
		    0, 145, 147, 5, 54, 0, 0, 146, 145, 1, 0, 0, 0, 146, 147, 1, 0, 0, 
		    0, 147, 189, 1, 0, 0, 0, 148, 150, 3, 20, 10, 0, 149, 151, 5, 54, 
		    0, 0, 150, 149, 1, 0, 0, 0, 150, 151, 1, 0, 0, 0, 151, 189, 1, 0, 
		    0, 0, 152, 154, 3, 24, 12, 0, 153, 155, 5, 54, 0, 0, 154, 153, 1, 
		    0, 0, 0, 154, 155, 1, 0, 0, 0, 155, 189, 1, 0, 0, 0, 156, 158, 3, 
		    26, 13, 0, 157, 159, 5, 54, 0, 0, 158, 157, 1, 0, 0, 0, 158, 159, 
		    1, 0, 0, 0, 159, 189, 1, 0, 0, 0, 160, 162, 3, 32, 16, 0, 161, 163, 
		    5, 54, 0, 0, 162, 161, 1, 0, 0, 0, 162, 163, 1, 0, 0, 0, 163, 189, 
		    1, 0, 0, 0, 164, 166, 3, 34, 17, 0, 165, 167, 5, 54, 0, 0, 166, 165, 
		    1, 0, 0, 0, 166, 167, 1, 0, 0, 0, 167, 189, 1, 0, 0, 0, 168, 189, 
		    3, 36, 18, 0, 169, 189, 3, 40, 20, 0, 170, 189, 3, 48, 24, 0, 171, 
		    173, 3, 52, 26, 0, 172, 174, 5, 54, 0, 0, 173, 172, 1, 0, 0, 0, 173, 
		    174, 1, 0, 0, 0, 174, 189, 1, 0, 0, 0, 175, 177, 5, 11, 0, 0, 176, 
		    178, 5, 54, 0, 0, 177, 176, 1, 0, 0, 0, 177, 178, 1, 0, 0, 0, 178, 
		    189, 1, 0, 0, 0, 179, 181, 5, 12, 0, 0, 180, 182, 5, 54, 0, 0, 181, 
		    180, 1, 0, 0, 0, 181, 182, 1, 0, 0, 0, 182, 189, 1, 0, 0, 0, 183, 
		    185, 3, 54, 27, 0, 184, 186, 5, 54, 0, 0, 185, 184, 1, 0, 0, 0, 185, 
		    186, 1, 0, 0, 0, 186, 189, 1, 0, 0, 0, 187, 189, 3, 14, 7, 0, 188, 
		    144, 1, 0, 0, 0, 188, 148, 1, 0, 0, 0, 188, 152, 1, 0, 0, 0, 188, 
		    156, 1, 0, 0, 0, 188, 160, 1, 0, 0, 0, 188, 164, 1, 0, 0, 0, 188, 
		    168, 1, 0, 0, 0, 188, 169, 1, 0, 0, 0, 188, 170, 1, 0, 0, 0, 188, 
		    171, 1, 0, 0, 0, 188, 175, 1, 0, 0, 0, 188, 179, 1, 0, 0, 0, 188, 
		    183, 1, 0, 0, 0, 188, 187, 1, 0, 0, 0, 189, 17, 1, 0, 0, 0, 190, 191, 
		    5, 1, 0, 0, 191, 192, 3, 22, 11, 0, 192, 195, 3, 72, 36, 0, 193, 194, 
		    5, 37, 0, 0, 194, 196, 3, 56, 28, 0, 195, 193, 1, 0, 0, 0, 195, 196, 
		    1, 0, 0, 0, 196, 19, 1, 0, 0, 0, 197, 198, 5, 2, 0, 0, 198, 199, 5, 
		    61, 0, 0, 199, 200, 3, 72, 36, 0, 200, 201, 5, 37, 0, 0, 201, 202, 
		    3, 58, 29, 0, 202, 21, 1, 0, 0, 0, 203, 208, 5, 61, 0, 0, 204, 205, 
		    5, 53, 0, 0, 205, 207, 5, 61, 0, 0, 206, 204, 1, 0, 0, 0, 207, 210, 
		    1, 0, 0, 0, 208, 206, 1, 0, 0, 0, 208, 209, 1, 0, 0, 0, 209, 23, 1, 
		    0, 0, 0, 210, 208, 1, 0, 0, 0, 211, 212, 3, 22, 11, 0, 212, 213, 5, 
		    26, 0, 0, 213, 214, 3, 56, 28, 0, 214, 25, 1, 0, 0, 0, 215, 216, 3, 
		    28, 14, 0, 216, 217, 5, 37, 0, 0, 217, 218, 3, 56, 28, 0, 218, 27, 
		    1, 0, 0, 0, 219, 224, 3, 30, 15, 0, 220, 221, 5, 53, 0, 0, 221, 223, 
		    3, 30, 15, 0, 222, 220, 1, 0, 0, 0, 223, 226, 1, 0, 0, 0, 224, 222, 
		    1, 0, 0, 0, 224, 225, 1, 0, 0, 0, 225, 29, 1, 0, 0, 0, 226, 224, 1, 
		    0, 0, 0, 227, 228, 6, 15, -1, 0, 228, 232, 5, 61, 0, 0, 229, 230, 
		    5, 40, 0, 0, 230, 232, 3, 30, 15, 1, 231, 227, 1, 0, 0, 0, 231, 229, 
		    1, 0, 0, 0, 232, 240, 1, 0, 0, 0, 233, 234, 10, 2, 0, 0, 234, 235, 
		    5, 51, 0, 0, 235, 236, 3, 58, 29, 0, 236, 237, 5, 52, 0, 0, 237, 239, 
		    1, 0, 0, 0, 238, 233, 1, 0, 0, 0, 239, 242, 1, 0, 0, 0, 240, 238, 
		    1, 0, 0, 0, 240, 241, 1, 0, 0, 0, 241, 31, 1, 0, 0, 0, 242, 240, 1, 
		    0, 0, 0, 243, 244, 3, 30, 15, 0, 244, 245, 7, 0, 0, 0, 245, 246, 3, 
		    58, 29, 0, 246, 33, 1, 0, 0, 0, 247, 248, 3, 30, 15, 0, 248, 249, 
		    7, 1, 0, 0, 249, 35, 1, 0, 0, 0, 250, 251, 5, 5, 0, 0, 251, 252, 3, 
		    38, 19, 0, 252, 253, 5, 54, 0, 0, 253, 254, 3, 58, 29, 0, 254, 260, 
		    3, 14, 7, 0, 255, 258, 5, 6, 0, 0, 256, 259, 3, 36, 18, 0, 257, 259, 
		    3, 14, 7, 0, 258, 256, 1, 0, 0, 0, 258, 257, 1, 0, 0, 0, 259, 261, 
		    1, 0, 0, 0, 260, 255, 1, 0, 0, 0, 260, 261, 1, 0, 0, 0, 261, 273, 
		    1, 0, 0, 0, 262, 263, 5, 5, 0, 0, 263, 264, 3, 58, 29, 0, 264, 270, 
		    3, 14, 7, 0, 265, 268, 5, 6, 0, 0, 266, 269, 3, 36, 18, 0, 267, 269, 
		    3, 14, 7, 0, 268, 266, 1, 0, 0, 0, 268, 267, 1, 0, 0, 0, 269, 271, 
		    1, 0, 0, 0, 270, 265, 1, 0, 0, 0, 270, 271, 1, 0, 0, 0, 271, 273, 
		    1, 0, 0, 0, 272, 250, 1, 0, 0, 0, 272, 262, 1, 0, 0, 0, 273, 37, 1, 
		    0, 0, 0, 274, 278, 3, 18, 9, 0, 275, 278, 3, 24, 12, 0, 276, 278, 
		    3, 26, 13, 0, 277, 274, 1, 0, 0, 0, 277, 275, 1, 0, 0, 0, 277, 276, 
		    1, 0, 0, 0, 278, 39, 1, 0, 0, 0, 279, 280, 5, 7, 0, 0, 280, 290, 3, 
		    14, 7, 0, 281, 282, 5, 7, 0, 0, 282, 283, 3, 42, 21, 0, 283, 284, 
		    3, 14, 7, 0, 284, 290, 1, 0, 0, 0, 285, 286, 5, 7, 0, 0, 286, 287, 
		    3, 58, 29, 0, 287, 288, 3, 14, 7, 0, 288, 290, 1, 0, 0, 0, 289, 279, 
		    1, 0, 0, 0, 289, 281, 1, 0, 0, 0, 289, 285, 1, 0, 0, 0, 290, 41, 1, 
		    0, 0, 0, 291, 292, 3, 44, 22, 0, 292, 294, 5, 54, 0, 0, 293, 295, 
		    3, 58, 29, 0, 294, 293, 1, 0, 0, 0, 294, 295, 1, 0, 0, 0, 295, 296, 
		    1, 0, 0, 0, 296, 297, 5, 54, 0, 0, 297, 298, 3, 46, 23, 0, 298, 43, 
		    1, 0, 0, 0, 299, 303, 3, 24, 12, 0, 300, 303, 3, 26, 13, 0, 301, 303, 
		    1, 0, 0, 0, 302, 299, 1, 0, 0, 0, 302, 300, 1, 0, 0, 0, 302, 301, 
		    1, 0, 0, 0, 303, 45, 1, 0, 0, 0, 304, 309, 3, 34, 17, 0, 305, 309, 
		    3, 32, 16, 0, 306, 309, 3, 26, 13, 0, 307, 309, 1, 0, 0, 0, 308, 304, 
		    1, 0, 0, 0, 308, 305, 1, 0, 0, 0, 308, 306, 1, 0, 0, 0, 308, 307, 
		    1, 0, 0, 0, 309, 47, 1, 0, 0, 0, 310, 312, 5, 8, 0, 0, 311, 313, 3, 
		    58, 29, 0, 312, 311, 1, 0, 0, 0, 312, 313, 1, 0, 0, 0, 313, 314, 1, 
		    0, 0, 0, 314, 318, 5, 49, 0, 0, 315, 317, 3, 50, 25, 0, 316, 315, 
		    1, 0, 0, 0, 317, 320, 1, 0, 0, 0, 318, 316, 1, 0, 0, 0, 318, 319, 
		    1, 0, 0, 0, 319, 321, 1, 0, 0, 0, 320, 318, 1, 0, 0, 0, 321, 322, 
		    5, 50, 0, 0, 322, 49, 1, 0, 0, 0, 323, 324, 5, 9, 0, 0, 324, 325, 
		    3, 56, 28, 0, 325, 329, 5, 55, 0, 0, 326, 328, 3, 16, 8, 0, 327, 326, 
		    1, 0, 0, 0, 328, 331, 1, 0, 0, 0, 329, 327, 1, 0, 0, 0, 329, 330, 
		    1, 0, 0, 0, 330, 341, 1, 0, 0, 0, 331, 329, 1, 0, 0, 0, 332, 333, 
		    5, 10, 0, 0, 333, 337, 5, 55, 0, 0, 334, 336, 3, 16, 8, 0, 335, 334, 
		    1, 0, 0, 0, 336, 339, 1, 0, 0, 0, 337, 335, 1, 0, 0, 0, 337, 338, 
		    1, 0, 0, 0, 338, 341, 1, 0, 0, 0, 339, 337, 1, 0, 0, 0, 340, 323, 
		    1, 0, 0, 0, 340, 332, 1, 0, 0, 0, 341, 51, 1, 0, 0, 0, 342, 343, 5, 
		    4, 0, 0, 343, 346, 3, 56, 28, 0, 344, 346, 5, 4, 0, 0, 345, 342, 1, 
		    0, 0, 0, 345, 344, 1, 0, 0, 0, 346, 53, 1, 0, 0, 0, 347, 348, 3, 58, 
		    29, 0, 348, 55, 1, 0, 0, 0, 349, 354, 3, 58, 29, 0, 350, 351, 5, 53, 
		    0, 0, 351, 353, 3, 58, 29, 0, 352, 350, 1, 0, 0, 0, 353, 356, 1, 0, 
		    0, 0, 354, 352, 1, 0, 0, 0, 354, 355, 1, 0, 0, 0, 355, 57, 1, 0, 0, 
		    0, 356, 354, 1, 0, 0, 0, 357, 358, 6, 29, -1, 0, 358, 359, 5, 39, 
		    0, 0, 359, 368, 3, 58, 29, 13, 360, 361, 5, 43, 0, 0, 361, 368, 3, 
		    58, 29, 12, 362, 363, 5, 46, 0, 0, 363, 368, 3, 58, 29, 11, 364, 365, 
		    5, 40, 0, 0, 365, 368, 3, 58, 29, 10, 366, 368, 3, 60, 30, 0, 367, 
		    357, 1, 0, 0, 0, 367, 360, 1, 0, 0, 0, 367, 362, 1, 0, 0, 0, 367, 
		    364, 1, 0, 0, 0, 367, 366, 1, 0, 0, 0, 368, 406, 1, 0, 0, 0, 369, 
		    370, 10, 9, 0, 0, 370, 371, 7, 2, 0, 0, 371, 405, 3, 58, 29, 10, 372, 
		    373, 10, 8, 0, 0, 373, 374, 7, 3, 0, 0, 374, 405, 3, 58, 29, 9, 375, 
		    376, 10, 7, 0, 0, 376, 377, 7, 4, 0, 0, 377, 405, 3, 58, 29, 8, 378, 
		    379, 10, 4, 0, 0, 379, 380, 5, 29, 0, 0, 380, 405, 3, 58, 29, 5, 381, 
		    382, 10, 3, 0, 0, 382, 383, 5, 30, 0, 0, 383, 405, 3, 58, 29, 4, 384, 
		    385, 10, 2, 0, 0, 385, 386, 5, 35, 0, 0, 386, 405, 3, 58, 29, 3, 387, 
		    388, 10, 6, 0, 0, 388, 389, 5, 13, 0, 0, 389, 390, 5, 51, 0, 0, 390, 
		    391, 3, 58, 29, 0, 391, 392, 5, 36, 0, 0, 392, 393, 3, 58, 29, 0, 
		    393, 394, 5, 52, 0, 0, 394, 405, 1, 0, 0, 0, 395, 396, 10, 5, 0, 0, 
		    396, 397, 5, 14, 0, 0, 397, 398, 5, 13, 0, 0, 398, 399, 5, 51, 0, 
		    0, 399, 400, 3, 58, 29, 0, 400, 401, 5, 36, 0, 0, 401, 402, 3, 58, 
		    29, 0, 402, 403, 5, 52, 0, 0, 403, 405, 1, 0, 0, 0, 404, 369, 1, 0, 
		    0, 0, 404, 372, 1, 0, 0, 0, 404, 375, 1, 0, 0, 0, 404, 378, 1, 0, 
		    0, 0, 404, 381, 1, 0, 0, 0, 404, 384, 1, 0, 0, 0, 404, 387, 1, 0, 
		    0, 0, 404, 395, 1, 0, 0, 0, 405, 408, 1, 0, 0, 0, 406, 404, 1, 0, 
		    0, 0, 406, 407, 1, 0, 0, 0, 407, 59, 1, 0, 0, 0, 408, 406, 1, 0, 0, 
		    0, 409, 410, 6, 30, -1, 0, 410, 411, 3, 62, 31, 0, 411, 433, 1, 0, 
		    0, 0, 412, 413, 10, 4, 0, 0, 413, 414, 5, 56, 0, 0, 414, 415, 5, 61, 
		    0, 0, 415, 417, 5, 47, 0, 0, 416, 418, 3, 56, 28, 0, 417, 416, 1, 
		    0, 0, 0, 417, 418, 1, 0, 0, 0, 418, 419, 1, 0, 0, 0, 419, 432, 5, 
		    48, 0, 0, 420, 421, 10, 3, 0, 0, 421, 423, 5, 47, 0, 0, 422, 424, 
		    3, 56, 28, 0, 423, 422, 1, 0, 0, 0, 423, 424, 1, 0, 0, 0, 424, 425, 
		    1, 0, 0, 0, 425, 432, 5, 48, 0, 0, 426, 427, 10, 2, 0, 0, 427, 428, 
		    5, 51, 0, 0, 428, 429, 3, 58, 29, 0, 429, 430, 5, 52, 0, 0, 430, 432, 
		    1, 0, 0, 0, 431, 412, 1, 0, 0, 0, 431, 420, 1, 0, 0, 0, 431, 426, 
		    1, 0, 0, 0, 432, 435, 1, 0, 0, 0, 433, 431, 1, 0, 0, 0, 433, 434, 
		    1, 0, 0, 0, 434, 61, 1, 0, 0, 0, 435, 433, 1, 0, 0, 0, 436, 443, 3, 
		    64, 32, 0, 437, 443, 5, 61, 0, 0, 438, 439, 5, 47, 0, 0, 439, 440, 
		    3, 58, 29, 0, 440, 441, 5, 48, 0, 0, 441, 443, 1, 0, 0, 0, 442, 436, 
		    1, 0, 0, 0, 442, 437, 1, 0, 0, 0, 442, 438, 1, 0, 0, 0, 443, 63, 1, 
		    0, 0, 0, 444, 452, 5, 58, 0, 0, 445, 452, 5, 57, 0, 0, 446, 452, 5, 
		    20, 0, 0, 447, 452, 5, 59, 0, 0, 448, 452, 5, 60, 0, 0, 449, 452, 
		    5, 21, 0, 0, 450, 452, 3, 66, 33, 0, 451, 444, 1, 0, 0, 0, 451, 445, 
		    1, 0, 0, 0, 451, 446, 1, 0, 0, 0, 451, 447, 1, 0, 0, 0, 451, 448, 
		    1, 0, 0, 0, 451, 449, 1, 0, 0, 0, 451, 450, 1, 0, 0, 0, 452, 65, 1, 
		    0, 0, 0, 453, 454, 3, 74, 37, 0, 454, 456, 5, 49, 0, 0, 455, 457, 
		    3, 68, 34, 0, 456, 455, 1, 0, 0, 0, 456, 457, 1, 0, 0, 0, 457, 458, 
		    1, 0, 0, 0, 458, 459, 5, 50, 0, 0, 459, 67, 1, 0, 0, 0, 460, 465, 
		    3, 70, 35, 0, 461, 462, 5, 53, 0, 0, 462, 464, 3, 70, 35, 0, 463, 
		    461, 1, 0, 0, 0, 464, 467, 1, 0, 0, 0, 465, 463, 1, 0, 0, 0, 465, 
		    466, 1, 0, 0, 0, 466, 469, 1, 0, 0, 0, 467, 465, 1, 0, 0, 0, 468, 
		    470, 5, 53, 0, 0, 469, 468, 1, 0, 0, 0, 469, 470, 1, 0, 0, 0, 470, 
		    69, 1, 0, 0, 0, 471, 479, 3, 66, 33, 0, 472, 474, 5, 49, 0, 0, 473, 
		    475, 3, 68, 34, 0, 474, 473, 1, 0, 0, 0, 474, 475, 1, 0, 0, 0, 475, 
		    476, 1, 0, 0, 0, 476, 479, 5, 50, 0, 0, 477, 479, 3, 58, 29, 0, 478, 
		    471, 1, 0, 0, 0, 478, 472, 1, 0, 0, 0, 478, 477, 1, 0, 0, 0, 479, 
		    71, 1, 0, 0, 0, 480, 492, 3, 76, 38, 0, 481, 482, 5, 40, 0, 0, 482, 
		    492, 3, 72, 36, 0, 483, 484, 5, 51, 0, 0, 484, 485, 5, 52, 0, 0, 485, 
		    492, 3, 72, 36, 0, 486, 487, 5, 51, 0, 0, 487, 488, 3, 58, 29, 0, 
		    488, 489, 5, 52, 0, 0, 489, 490, 3, 72, 36, 0, 490, 492, 1, 0, 0, 
		    0, 491, 480, 1, 0, 0, 0, 491, 481, 1, 0, 0, 0, 491, 483, 1, 0, 0, 
		    0, 491, 486, 1, 0, 0, 0, 492, 73, 1, 0, 0, 0, 493, 494, 5, 51, 0, 
		    0, 494, 495, 3, 58, 29, 0, 495, 496, 5, 52, 0, 0, 496, 497, 3, 74, 
		    37, 0, 497, 510, 1, 0, 0, 0, 498, 499, 5, 51, 0, 0, 499, 500, 3, 58, 
		    29, 0, 500, 501, 5, 52, 0, 0, 501, 502, 3, 76, 38, 0, 502, 510, 1, 
		    0, 0, 0, 503, 504, 5, 51, 0, 0, 504, 505, 5, 52, 0, 0, 505, 510, 3, 
		    74, 37, 0, 506, 507, 5, 51, 0, 0, 507, 508, 5, 52, 0, 0, 508, 510, 
		    3, 76, 38, 0, 509, 493, 1, 0, 0, 0, 509, 498, 1, 0, 0, 0, 509, 503, 
		    1, 0, 0, 0, 509, 506, 1, 0, 0, 0, 510, 75, 1, 0, 0, 0, 511, 517, 5, 
		    15, 0, 0, 512, 517, 5, 16, 0, 0, 513, 517, 5, 17, 0, 0, 514, 517, 
		    5, 18, 0, 0, 515, 517, 5, 19, 0, 0, 516, 511, 1, 0, 0, 0, 516, 512, 
		    1, 0, 0, 0, 516, 513, 1, 0, 0, 0, 516, 514, 1, 0, 0, 0, 516, 515, 
		    1, 0, 0, 0, 517, 77, 1, 0, 0, 0, 60, 81, 89, 93, 95, 101, 105, 114, 
		    121, 129, 139, 146, 150, 154, 158, 162, 166, 173, 177, 181, 185, 188, 
		    195, 208, 224, 231, 240, 258, 260, 268, 270, 272, 277, 289, 294, 302, 
		    308, 312, 318, 329, 337, 340, 345, 354, 367, 404, 406, 417, 423, 431, 
		    433, 442, 451, 456, 465, 469, 474, 478, 491, 509, 516];
		protected static $atn;
		protected static $decisionToDFA;
		protected static $sharedContextCache;

		public function __construct(TokenStream $input)
		{
			parent::__construct($input);

			self::initialize();

			$this->interp = new ParserATNSimulator($this, self::$atn, self::$decisionToDFA, self::$sharedContextCache);
		}

		private static function initialize(): void
		{
			if (self::$atn !== null) {
				return;
			}

			RuntimeMetaData::checkVersion('4.13.2', RuntimeMetaData::VERSION);

			$atn = (new ATNDeserializer())->deserialize(self::SERIALIZED_ATN);

			$decisionToDFA = [];
			for ($i = 0, $count = $atn->getNumberOfDecisions(); $i < $count; $i++) {
				$decisionToDFA[] = new DFA($atn->getDecisionState($i), $i);
			}

			self::$atn = $atn;
			self::$decisionToDFA = $decisionToDFA;
			self::$sharedContextCache = new PredictionContextCache();
		}

		public function getGrammarFileName(): string
		{
			return "Golampi.g4";
		}

		public function getRuleNames(): array
		{
			return self::RULE_NAMES;
		}

		public function getSerializedATN(): array
		{
			return self::SERIALIZED_ATN;
		}

		public function getATN(): ATN
		{
			return self::$atn;
		}

		public function getVocabulary(): Vocabulary
        {
            static $vocabulary;

			return $vocabulary = $vocabulary ?? new VocabularyImpl(self::LITERAL_NAMES, self::SYMBOLIC_NAMES);
        }

		/**
		 * @throws RecognitionException
		 */
		public function program(): Context\ProgramContext
		{
		    $localContext = new Context\ProgramContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 0, self::RULE_program);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(81);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 14) !== 0)) {
		        	$this->setState(78);
		        	$this->topDecl();
		        	$this->setState(83);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		        $this->setState(84);
		        $this->match(self::EOF);
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function topDecl(): Context\TopDeclContext
		{
		    $localContext = new Context\TopDeclContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 2, self::RULE_topDecl);

		    try {
		        $this->setState(95);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::FUNC:
		            	$this->enterOuterAlt($localContext, 1);
		            	$this->setState(86);
		            	$this->funcDecl();
		            	break;

		            case self::VAR:
		            	$this->enterOuterAlt($localContext, 2);
		            	$this->setState(87);
		            	$this->varDecl();
		            	$this->setState(89);
		            	$this->errorHandler->sync($this);
		            	$_la = $this->input->LA(1);

		            	if ($_la === self::SEMI) {
		            		$this->setState(88);
		            		$this->match(self::SEMI);
		            	}
		            	break;

		            case self::CONST:
		            	$this->enterOuterAlt($localContext, 3);
		            	$this->setState(91);
		            	$this->constDecl();
		            	$this->setState(93);
		            	$this->errorHandler->sync($this);
		            	$_la = $this->input->LA(1);

		            	if ($_la === self::SEMI) {
		            		$this->setState(92);
		            		$this->match(self::SEMI);
		            	}
		            	break;

		        default:
		        	throw new NoViableAltException($this);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function funcDecl(): Context\FuncDeclContext
		{
		    $localContext = new Context\FuncDeclContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 4, self::RULE_funcDecl);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(97);
		        $this->match(self::FUNC);
		        $this->setState(98);
		        $this->match(self::ID);
		        $this->setState(99);
		        $this->match(self::LPAREN);
		        $this->setState(101);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::ID) {
		        	$this->setState(100);
		        	$this->paramList();
		        }
		        $this->setState(103);
		        $this->match(self::RPAREN);
		        $this->setState(105);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 2393636814684160) !== 0)) {
		        	$this->setState(104);
		        	$this->returnType();
		        }
		        $this->setState(107);
		        $this->block();
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function returnType(): Context\ReturnTypeContext
		{
		    $localContext = new Context\ReturnTypeContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 6, self::RULE_returnType);

		    try {
		        $this->setState(114);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::INT32:
		            case self::FLOAT32:
		            case self::BOOL_TYPE:
		            case self::RUNE_TYPE:
		            case self::STRING_TYPE:
		            case self::STAR:
		            case self::LBRACK:
		            	$this->enterOuterAlt($localContext, 1);
		            	$this->setState(109);
		            	$this->type_();
		            	break;

		            case self::LPAREN:
		            	$this->enterOuterAlt($localContext, 2);
		            	$this->setState(110);
		            	$this->match(self::LPAREN);
		            	$this->setState(111);
		            	$this->typeList();
		            	$this->setState(112);
		            	$this->match(self::RPAREN);
		            	break;

		        default:
		        	throw new NoViableAltException($this);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function typeList(): Context\TypeListContext
		{
		    $localContext = new Context\TypeListContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 8, self::RULE_typeList);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(116);
		        $this->type_();
		        $this->setState(121);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::COMMA) {
		        	$this->setState(117);
		        	$this->match(self::COMMA);
		        	$this->setState(118);
		        	$this->type_();
		        	$this->setState(123);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function paramList(): Context\ParamListContext
		{
		    $localContext = new Context\ParamListContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 10, self::RULE_paramList);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(124);
		        $this->param();
		        $this->setState(129);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::COMMA) {
		        	$this->setState(125);
		        	$this->match(self::COMMA);
		        	$this->setState(126);
		        	$this->param();
		        	$this->setState(131);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function param(): Context\ParamContext
		{
		    $localContext = new Context\ParamContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 12, self::RULE_param);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(132);
		        $this->match(self::ID);
		        $this->setState(133);
		        $this->type_();
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function block(): Context\BlockContext
		{
		    $localContext = new Context\BlockContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 14, self::RULE_block);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(135);
		        $this->match(self::LBRACE);
		        $this->setState(139);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 4470607131714787766) !== 0)) {
		        	$this->setState(136);
		        	$this->stmt();
		        	$this->setState(141);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		        $this->setState(142);
		        $this->match(self::RBRACE);
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function stmt(): Context\StmtContext
		{
		    $localContext = new Context\StmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 16, self::RULE_stmt);

		    try {
		        $this->setState(188);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 20, $this->ctx)) {
		        	case 1:
		        	    $localContext = new Context\StmtVarDeclContext($localContext);
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(144);
		        	    $this->varDecl();
		        	    $this->setState(146);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(145);
		        	    	$this->match(self::SEMI);
		        	    }
		        	break;

		        	case 2:
		        	    $localContext = new Context\StmtConstDeclContext($localContext);
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(148);
		        	    $this->constDecl();
		        	    $this->setState(150);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(149);
		        	    	$this->match(self::SEMI);
		        	    }
		        	break;

		        	case 3:
		        	    $localContext = new Context\StmtShortVarDeclContext($localContext);
		        	    $this->enterOuterAlt($localContext, 3);
		        	    $this->setState(152);
		        	    $this->shortVarDecl();
		        	    $this->setState(154);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(153);
		        	    	$this->match(self::SEMI);
		        	    }
		        	break;

		        	case 4:
		        	    $localContext = new Context\StmtAssignContext($localContext);
		        	    $this->enterOuterAlt($localContext, 4);
		        	    $this->setState(156);
		        	    $this->assignStmt();
		        	    $this->setState(158);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(157);
		        	    	$this->match(self::SEMI);
		        	    }
		        	break;

		        	case 5:
		        	    $localContext = new Context\StmtAugAssignContext($localContext);
		        	    $this->enterOuterAlt($localContext, 5);
		        	    $this->setState(160);
		        	    $this->augAssignStmt();
		        	    $this->setState(162);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(161);
		        	    	$this->match(self::SEMI);
		        	    }
		        	break;

		        	case 6:
		        	    $localContext = new Context\StmtIncDecContext($localContext);
		        	    $this->enterOuterAlt($localContext, 6);
		        	    $this->setState(164);
		        	    $this->incDecStmt();
		        	    $this->setState(166);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(165);
		        	    	$this->match(self::SEMI);
		        	    }
		        	break;

		        	case 7:
		        	    $localContext = new Context\StmtIfContext($localContext);
		        	    $this->enterOuterAlt($localContext, 7);
		        	    $this->setState(168);
		        	    $this->ifStmt();
		        	break;

		        	case 8:
		        	    $localContext = new Context\StmtForContext($localContext);
		        	    $this->enterOuterAlt($localContext, 8);
		        	    $this->setState(169);
		        	    $this->forStmt();
		        	break;

		        	case 9:
		        	    $localContext = new Context\StmtSwitchContext($localContext);
		        	    $this->enterOuterAlt($localContext, 9);
		        	    $this->setState(170);
		        	    $this->switchStmt();
		        	break;

		        	case 10:
		        	    $localContext = new Context\StmtReturnContext($localContext);
		        	    $this->enterOuterAlt($localContext, 10);
		        	    $this->setState(171);
		        	    $this->returnStmt();
		        	    $this->setState(173);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(172);
		        	    	$this->match(self::SEMI);
		        	    }
		        	break;

		        	case 11:
		        	    $localContext = new Context\StmtBreakContext($localContext);
		        	    $this->enterOuterAlt($localContext, 11);
		        	    $this->setState(175);
		        	    $this->match(self::BREAK);
		        	    $this->setState(177);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(176);
		        	    	$this->match(self::SEMI);
		        	    }
		        	break;

		        	case 12:
		        	    $localContext = new Context\StmtContinueContext($localContext);
		        	    $this->enterOuterAlt($localContext, 12);
		        	    $this->setState(179);
		        	    $this->match(self::CONTINUE);
		        	    $this->setState(181);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(180);
		        	    	$this->match(self::SEMI);
		        	    }
		        	break;

		        	case 13:
		        	    $localContext = new Context\StmtExprContext($localContext);
		        	    $this->enterOuterAlt($localContext, 13);
		        	    $this->setState(183);
		        	    $this->exprStmt();
		        	    $this->setState(185);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::SEMI) {
		        	    	$this->setState(184);
		        	    	$this->match(self::SEMI);
		        	    }
		        	break;

		        	case 14:
		        	    $localContext = new Context\StmtBlockContext($localContext);
		        	    $this->enterOuterAlt($localContext, 14);
		        	    $this->setState(187);
		        	    $this->block();
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function varDecl(): Context\VarDeclContext
		{
		    $localContext = new Context\VarDeclContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 18, self::RULE_varDecl);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(190);
		        $this->match(self::VAR);
		        $this->setState(191);
		        $this->idList();
		        $this->setState(192);
		        $this->type_();
		        $this->setState(195);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::ASSIGN) {
		        	$this->setState(193);
		        	$this->match(self::ASSIGN);
		        	$this->setState(194);
		        	$this->exprList();
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function constDecl(): Context\ConstDeclContext
		{
		    $localContext = new Context\ConstDeclContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 20, self::RULE_constDecl);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(197);
		        $this->match(self::CONST);
		        $this->setState(198);
		        $this->match(self::ID);
		        $this->setState(199);
		        $this->type_();
		        $this->setState(200);
		        $this->match(self::ASSIGN);
		        $this->setState(201);
		        $this->recursiveExpr(0);
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function idList(): Context\IdListContext
		{
		    $localContext = new Context\IdListContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 22, self::RULE_idList);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(203);
		        $this->match(self::ID);
		        $this->setState(208);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::COMMA) {
		        	$this->setState(204);
		        	$this->match(self::COMMA);
		        	$this->setState(205);
		        	$this->match(self::ID);
		        	$this->setState(210);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function shortVarDecl(): Context\ShortVarDeclContext
		{
		    $localContext = new Context\ShortVarDeclContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 24, self::RULE_shortVarDecl);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(211);
		        $this->idList();
		        $this->setState(212);
		        $this->match(self::DEFINE);
		        $this->setState(213);
		        $this->exprList();
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function assignStmt(): Context\AssignStmtContext
		{
		    $localContext = new Context\AssignStmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 26, self::RULE_assignStmt);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(215);
		        $this->lvalueList();
		        $this->setState(216);
		        $this->match(self::ASSIGN);
		        $this->setState(217);
		        $this->exprList();
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function lvalueList(): Context\LvalueListContext
		{
		    $localContext = new Context\LvalueListContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 28, self::RULE_lvalueList);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(219);
		        $this->recursiveLvalue(0);
		        $this->setState(224);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::COMMA) {
		        	$this->setState(220);
		        	$this->match(self::COMMA);
		        	$this->setState(221);
		        	$this->recursiveLvalue(0);
		        	$this->setState(226);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function lvalue(): Context\LvalueContext
		{
			return $this->recursiveLvalue(0);
		}

		/**
		 * @throws RecognitionException
		 */
		private function recursiveLvalue(int $precedence): Context\LvalueContext
		{
			$parentContext = $this->ctx;
			$parentState = $this->getState();
			$localContext = new Context\LvalueContext($this->ctx, $parentState);
			$previousContext = $localContext;
			$startState = 30;
			$this->enterRecursionRule($localContext, 30, self::RULE_lvalue, $precedence);

			try {
				$this->enterOuterAlt($localContext, 1);
				$this->setState(231);
				$this->errorHandler->sync($this);

				switch ($this->input->LA(1)) {
				    case self::ID:
				    	$localContext = new Context\SimpleLvalueContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;

				    	$this->setState(228);
				    	$this->match(self::ID);
				    	break;

				    case self::STAR:
				    	$localContext = new Context\DerefLvalueContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;
				    	$this->setState(229);
				    	$this->match(self::STAR);
				    	$this->setState(230);
				    	$this->recursiveLvalue(1);
				    	break;

				default:
					throw new NoViableAltException($this);
				}
				$this->ctx->stop = $this->input->LT(-1);
				$this->setState(240);
				$this->errorHandler->sync($this);

				$alt = $this->getInterpreter()->adaptivePredict($this->input, 25, $this->ctx);

				while ($alt !== 2 && $alt !== ATN::INVALID_ALT_NUMBER) {
					if ($alt === 1) {
						if ($this->getParseListeners() !== null) {
						    $this->triggerExitRuleEvent();
						}

						$previousContext = $localContext;
						$localContext = new Context\IndexLvalueContext(new Context\LvalueContext($parentContext, $parentState));
						$this->pushNewRecursionContext($localContext, $startState, self::RULE_lvalue);
						$this->setState(233);

						if (!($this->precpred($this->ctx, 2))) {
						    throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 2)");
						}
						$this->setState(234);
						$this->match(self::LBRACK);
						$this->setState(235);
						$this->recursiveExpr(0);
						$this->setState(236);
						$this->match(self::RBRACK); 
					}

					$this->setState(242);
					$this->errorHandler->sync($this);

					$alt = $this->getInterpreter()->adaptivePredict($this->input, 25, $this->ctx);
				}
			} catch (RecognitionException $exception) {
				$localContext->exception = $exception;
				$this->errorHandler->reportError($this, $exception);
				$this->errorHandler->recover($this, $exception);
			} finally {
				$this->unrollRecursionContexts($parentContext);
			}

			return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function augAssignStmt(): Context\AugAssignStmtContext
		{
		    $localContext = new Context\AugAssignStmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 32, self::RULE_augAssignStmt);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(243);
		        $this->recursiveLvalue(0);
		        $this->setState(244);

		        $localContext->op = $this->input->LT(1);
		        $_la = $this->input->LA(1);

		        if (!(((($_la) & ~0x3f) === 0 && ((1 << $_la) & 62914560) !== 0))) {
		        	    $localContext->op = $this->errorHandler->recoverInline($this);
		        } else {
		        	if ($this->input->LA(1) === Token::EOF) {
		        	    $this->matchedEOF = true;
		            }

		        	$this->errorHandler->reportMatch($this);
		        	$this->consume();
		        }
		        $this->setState(245);
		        $this->recursiveExpr(0);
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function incDecStmt(): Context\IncDecStmtContext
		{
		    $localContext = new Context\IncDecStmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 34, self::RULE_incDecStmt);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(247);
		        $this->recursiveLvalue(0);
		        $this->setState(248);

		        $localContext->op = $this->input->LT(1);
		        $_la = $this->input->LA(1);

		        if (!($_la === self::INC || $_la === self::DEC)) {
		        	    $localContext->op = $this->errorHandler->recoverInline($this);
		        } else {
		        	if ($this->input->LA(1) === Token::EOF) {
		        	    $this->matchedEOF = true;
		            }

		        	$this->errorHandler->reportMatch($this);
		        	$this->consume();
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function ifStmt(): Context\IfStmtContext
		{
		    $localContext = new Context\IfStmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 36, self::RULE_ifStmt);

		    try {
		        $this->setState(272);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 30, $this->ctx)) {
		        	case 1:
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(250);
		        	    $this->match(self::IF);
		        	    $this->setState(251);
		        	    $this->ifInit();
		        	    $this->setState(252);
		        	    $this->match(self::SEMI);
		        	    $this->setState(253);
		        	    $this->recursiveExpr(0);
		        	    $this->setState(254);
		        	    $this->block();
		        	    $this->setState(260);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::ELSE) {
		        	    	$this->setState(255);
		        	    	$this->match(self::ELSE);
		        	    	$this->setState(258);
		        	    	$this->errorHandler->sync($this);

		        	    	switch ($this->input->LA(1)) {
		        	    	    case self::IF:
		        	    	    	$this->setState(256);
		        	    	    	$this->ifStmt();
		        	    	    	break;

		        	    	    case self::LBRACE:
		        	    	    	$this->setState(257);
		        	    	    	$this->block();
		        	    	    	break;

		        	    	default:
		        	    		throw new NoViableAltException($this);
		        	    	}
		        	    }
		        	break;

		        	case 2:
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(262);
		        	    $this->match(self::IF);
		        	    $this->setState(263);
		        	    $this->recursiveExpr(0);
		        	    $this->setState(264);
		        	    $this->block();
		        	    $this->setState(270);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if ($_la === self::ELSE) {
		        	    	$this->setState(265);
		        	    	$this->match(self::ELSE);
		        	    	$this->setState(268);
		        	    	$this->errorHandler->sync($this);

		        	    	switch ($this->input->LA(1)) {
		        	    	    case self::IF:
		        	    	    	$this->setState(266);
		        	    	    	$this->ifStmt();
		        	    	    	break;

		        	    	    case self::LBRACE:
		        	    	    	$this->setState(267);
		        	    	    	$this->block();
		        	    	    	break;

		        	    	default:
		        	    		throw new NoViableAltException($this);
		        	    	}
		        	    }
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function ifInit(): Context\IfInitContext
		{
		    $localContext = new Context\IfInitContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 38, self::RULE_ifInit);

		    try {
		        $this->setState(277);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 31, $this->ctx)) {
		        	case 1:
		        	    $localContext = new Context\IfInitVarContext($localContext);
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(274);
		        	    $this->varDecl();
		        	break;

		        	case 2:
		        	    $localContext = new Context\IfInitShortContext($localContext);
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(275);
		        	    $this->shortVarDecl();
		        	break;

		        	case 3:
		        	    $localContext = new Context\IfInitAssignContext($localContext);
		        	    $this->enterOuterAlt($localContext, 3);
		        	    $this->setState(276);
		        	    $this->assignStmt();
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function forStmt(): Context\ForStmtContext
		{
		    $localContext = new Context\ForStmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 40, self::RULE_forStmt);

		    try {
		        $this->setState(289);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 32, $this->ctx)) {
		        	case 1:
		        	    $localContext = new Context\ForInfiniteContext($localContext);
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(279);
		        	    $this->match(self::FOR);
		        	    $this->setState(280);
		        	    $this->block();
		        	break;

		        	case 2:
		        	    $localContext = new Context\ForClassicContext($localContext);
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(281);
		        	    $this->match(self::FOR);
		        	    $this->setState(282);
		        	    $this->forClause();
		        	    $this->setState(283);
		        	    $this->block();
		        	break;

		        	case 3:
		        	    $localContext = new Context\ForWhileContext($localContext);
		        	    $this->enterOuterAlt($localContext, 3);
		        	    $this->setState(285);
		        	    $this->match(self::FOR);
		        	    $this->setState(286);
		        	    $this->recursiveExpr(0);
		        	    $this->setState(287);
		        	    $this->block();
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function forClause(): Context\ForClauseContext
		{
		    $localContext = new Context\ForClauseContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 42, self::RULE_forClause);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(291);
		        $this->forInit();
		        $this->setState(292);
		        $this->match(self::SEMI);
		        $this->setState(294);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 4470044181761359872) !== 0)) {
		        	$this->setState(293);
		        	$this->recursiveExpr(0);
		        }
		        $this->setState(296);
		        $this->match(self::SEMI);
		        $this->setState(297);
		        $this->forPost();
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function forInit(): Context\ForInitContext
		{
		    $localContext = new Context\ForInitContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 44, self::RULE_forInit);

		    try {
		        $this->setState(302);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 34, $this->ctx)) {
		        	case 1:
		        	    $localContext = new Context\ForInitShortContext($localContext);
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(299);
		        	    $this->shortVarDecl();
		        	break;

		        	case 2:
		        	    $localContext = new Context\ForInitAssignContext($localContext);
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(300);
		        	    $this->assignStmt();
		        	break;

		        	case 3:
		        	    $localContext = new Context\ForInitEmptyContext($localContext);
		        	    $this->enterOuterAlt($localContext, 3);

		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function forPost(): Context\ForPostContext
		{
		    $localContext = new Context\ForPostContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 46, self::RULE_forPost);

		    try {
		        $this->setState(308);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 35, $this->ctx)) {
		        	case 1:
		        	    $localContext = new Context\ForPostIncDecContext($localContext);
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(304);
		        	    $this->incDecStmt();
		        	break;

		        	case 2:
		        	    $localContext = new Context\ForPostAugAssignContext($localContext);
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(305);
		        	    $this->augAssignStmt();
		        	break;

		        	case 3:
		        	    $localContext = new Context\ForPostAssignContext($localContext);
		        	    $this->enterOuterAlt($localContext, 3);
		        	    $this->setState(306);
		        	    $this->assignStmt();
		        	break;

		        	case 4:
		        	    $localContext = new Context\ForPostEmptyContext($localContext);
		        	    $this->enterOuterAlt($localContext, 4);

		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function switchStmt(): Context\SwitchStmtContext
		{
		    $localContext = new Context\SwitchStmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 48, self::RULE_switchStmt);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(310);
		        $this->match(self::SWITCH);
		        $this->setState(312);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 4470044181761359872) !== 0)) {
		        	$this->setState(311);
		        	$this->recursiveExpr(0);
		        }
		        $this->setState(314);
		        $this->match(self::LBRACE);
		        $this->setState(318);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::CASE || $_la === self::DEFAULT) {
		        	$this->setState(315);
		        	$this->caseClause();
		        	$this->setState(320);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		        $this->setState(321);
		        $this->match(self::RBRACE);
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function caseClause(): Context\CaseClauseContext
		{
		    $localContext = new Context\CaseClauseContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 50, self::RULE_caseClause);

		    try {
		        $this->setState(340);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::CASE:
		            	$localContext = new Context\SwitchCaseContext($localContext);
		            	$this->enterOuterAlt($localContext, 1);
		            	$this->setState(323);
		            	$this->match(self::CASE);
		            	$this->setState(324);
		            	$this->exprList();
		            	$this->setState(325);
		            	$this->match(self::COLON);
		            	$this->setState(329);
		            	$this->errorHandler->sync($this);

		            	$_la = $this->input->LA(1);
		            	while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 4470607131714787766) !== 0)) {
		            		$this->setState(326);
		            		$this->stmt();
		            		$this->setState(331);
		            		$this->errorHandler->sync($this);
		            		$_la = $this->input->LA(1);
		            	}
		            	break;

		            case self::DEFAULT:
		            	$localContext = new Context\SwitchDefaultContext($localContext);
		            	$this->enterOuterAlt($localContext, 2);
		            	$this->setState(332);
		            	$this->match(self::DEFAULT);
		            	$this->setState(333);
		            	$this->match(self::COLON);
		            	$this->setState(337);
		            	$this->errorHandler->sync($this);

		            	$_la = $this->input->LA(1);
		            	while (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 4470607131714787766) !== 0)) {
		            		$this->setState(334);
		            		$this->stmt();
		            		$this->setState(339);
		            		$this->errorHandler->sync($this);
		            		$_la = $this->input->LA(1);
		            	}
		            	break;

		        default:
		        	throw new NoViableAltException($this);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function returnStmt(): Context\ReturnStmtContext
		{
		    $localContext = new Context\ReturnStmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 52, self::RULE_returnStmt);

		    try {
		        $this->setState(345);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 41, $this->ctx)) {
		        	case 1:
		        	    $localContext = new Context\ReturnWithValueContext($localContext);
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(342);
		        	    $this->match(self::RETURN);
		        	    $this->setState(343);
		        	    $this->exprList();
		        	break;

		        	case 2:
		        	    $localContext = new Context\ReturnVoidContext($localContext);
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(344);
		        	    $this->match(self::RETURN);
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function exprStmt(): Context\ExprStmtContext
		{
		    $localContext = new Context\ExprStmtContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 54, self::RULE_exprStmt);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(347);
		        $this->recursiveExpr(0);
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function exprList(): Context\ExprListContext
		{
		    $localContext = new Context\ExprListContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 56, self::RULE_exprList);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(349);
		        $this->recursiveExpr(0);
		        $this->setState(354);
		        $this->errorHandler->sync($this);

		        $_la = $this->input->LA(1);
		        while ($_la === self::COMMA) {
		        	$this->setState(350);
		        	$this->match(self::COMMA);
		        	$this->setState(351);
		        	$this->recursiveExpr(0);
		        	$this->setState(356);
		        	$this->errorHandler->sync($this);
		        	$_la = $this->input->LA(1);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function expr(): Context\ExprContext
		{
			return $this->recursiveExpr(0);
		}

		/**
		 * @throws RecognitionException
		 */
		private function recursiveExpr(int $precedence): Context\ExprContext
		{
			$parentContext = $this->ctx;
			$parentState = $this->getState();
			$localContext = new Context\ExprContext($this->ctx, $parentState);
			$previousContext = $localContext;
			$startState = 58;
			$this->enterRecursionRule($localContext, 58, self::RULE_expr, $precedence);

			try {
				$this->enterOuterAlt($localContext, 1);
				$this->setState(367);
				$this->errorHandler->sync($this);

				switch ($this->input->LA(1)) {
				    case self::MINUS:
				    	$localContext = new Context\UnaryMinusContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;

				    	$this->setState(358);
				    	$this->match(self::MINUS);
				    	$this->setState(359);
				    	$this->recursiveExpr(13);
				    	break;

				    case self::BANG:
				    	$localContext = new Context\UnaryNotContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;
				    	$this->setState(360);
				    	$this->match(self::BANG);
				    	$this->setState(361);
				    	$this->recursiveExpr(12);
				    	break;

				    case self::AMP:
				    	$localContext = new Context\AddressOfContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;
				    	$this->setState(362);
				    	$this->match(self::AMP);
				    	$this->setState(363);
				    	$this->recursiveExpr(11);
				    	break;

				    case self::STAR:
				    	$localContext = new Context\DerefContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;
				    	$this->setState(364);
				    	$this->match(self::STAR);
				    	$this->setState(365);
				    	$this->recursiveExpr(10);
				    	break;

				    case self::BOOL_LIT:
				    case self::NIL:
				    case self::LPAREN:
				    case self::LBRACK:
				    case self::FLOAT_LIT:
				    case self::INT_LIT:
				    case self::RUNE_LIT:
				    case self::STRING_LIT:
				    case self::ID:
				    	$localContext = new Context\PrimaryExprRuleContext($localContext);
				    	$this->ctx = $localContext;
				    	$previousContext = $localContext;
				    	$this->setState(366);
				    	$this->recursivePrimaryExpr(0);
				    	break;

				default:
					throw new NoViableAltException($this);
				}
				$this->ctx->stop = $this->input->LT(-1);
				$this->setState(406);
				$this->errorHandler->sync($this);

				$alt = $this->getInterpreter()->adaptivePredict($this->input, 45, $this->ctx);

				while ($alt !== 2 && $alt !== ATN::INVALID_ALT_NUMBER) {
					if ($alt === 1) {
						if ($this->getParseListeners() !== null) {
						    $this->triggerExitRuleEvent();
						}

						$previousContext = $localContext;
						$this->setState(404);
						$this->errorHandler->sync($this);

						switch ($this->getInterpreter()->adaptivePredict($this->input, 44, $this->ctx)) {
							case 1:
							    $localContext = new Context\MultiplicativeExprContext(new Context\ExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expr);
							    $this->setState(369);

							    if (!($this->precpred($this->ctx, 9))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 9)");
							    }
							    $this->setState(370);

							    $localContext->op = $this->input->LT(1);
							    $_la = $this->input->LA(1);

							    if (!(((($_la) & ~0x3f) === 0 && ((1 << $_la) & 7696581394432) !== 0))) {
							    	    $localContext->op = $this->errorHandler->recoverInline($this);
							    } else {
							    	if ($this->input->LA(1) === Token::EOF) {
							    	    $this->matchedEOF = true;
							        }

							    	$this->errorHandler->reportMatch($this);
							    	$this->consume();
							    }
							    $this->setState(371);
							    $this->recursiveExpr(10);
							break;

							case 2:
							    $localContext = new Context\AdditiveExprContext(new Context\ExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expr);
							    $this->setState(372);

							    if (!($this->precpred($this->ctx, 8))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 8)");
							    }
							    $this->setState(373);

							    $localContext->op = $this->input->LT(1);
							    $_la = $this->input->LA(1);

							    if (!($_la === self::PLUS || $_la === self::MINUS)) {
							    	    $localContext->op = $this->errorHandler->recoverInline($this);
							    } else {
							    	if ($this->input->LA(1) === Token::EOF) {
							    	    $this->matchedEOF = true;
							        }

							    	$this->errorHandler->reportMatch($this);
							    	$this->consume();
							    }
							    $this->setState(374);
							    $this->recursiveExpr(9);
							break;

							case 3:
							    $localContext = new Context\RelationalExprContext(new Context\ExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expr);
							    $this->setState(375);

							    if (!($this->precpred($this->ctx, 7))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 7)");
							    }
							    $this->setState(376);

							    $localContext->op = $this->input->LT(1);
							    $_la = $this->input->LA(1);

							    if (!(((($_la) & ~0x3f) === 0 && ((1 << $_la) & 52808770387968) !== 0))) {
							    	    $localContext->op = $this->errorHandler->recoverInline($this);
							    } else {
							    	if ($this->input->LA(1) === Token::EOF) {
							    	    $this->matchedEOF = true;
							        }

							    	$this->errorHandler->reportMatch($this);
							    	$this->consume();
							    }
							    $this->setState(377);
							    $this->recursiveExpr(8);
							break;

							case 4:
							    $localContext = new Context\AndExprContext(new Context\ExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expr);
							    $this->setState(378);

							    if (!($this->precpred($this->ctx, 4))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 4)");
							    }
							    $this->setState(379);
							    $this->match(self::AND);
							    $this->setState(380);
							    $this->recursiveExpr(5);
							break;

							case 5:
							    $localContext = new Context\OrExprContext(new Context\ExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expr);
							    $this->setState(381);

							    if (!($this->precpred($this->ctx, 3))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 3)");
							    }
							    $this->setState(382);
							    $this->match(self::OR);
							    $this->setState(383);
							    $this->recursiveExpr(4);
							break;

							case 6:
							    $localContext = new Context\PipeExprContext(new Context\ExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expr);
							    $this->setState(384);

							    if (!($this->precpred($this->ctx, 2))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 2)");
							    }
							    $this->setState(385);
							    $this->match(self::PIPE);
							    $this->setState(386);
							    $this->recursiveExpr(3);
							break;

							case 7:
							    $localContext = new Context\RangeInExprContext(new Context\ExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expr);
							    $this->setState(387);

							    if (!($this->precpred($this->ctx, 6))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 6)");
							    }
							    $this->setState(388);
							    $this->match(self::IN);
							    $this->setState(389);
							    $this->match(self::LBRACK);
							    $this->setState(390);
							    $this->recursiveExpr(0);
							    $this->setState(391);
							    $this->match(self::RANGE);
							    $this->setState(392);
							    $this->recursiveExpr(0);
							    $this->setState(393);
							    $this->match(self::RBRACK);
							break;

							case 8:
							    $localContext = new Context\RangeNotInExprContext(new Context\ExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_expr);
							    $this->setState(395);

							    if (!($this->precpred($this->ctx, 5))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 5)");
							    }
							    $this->setState(396);
							    $this->match(self::NOT);
							    $this->setState(397);
							    $this->match(self::IN);
							    $this->setState(398);
							    $this->match(self::LBRACK);
							    $this->setState(399);
							    $this->recursiveExpr(0);
							    $this->setState(400);
							    $this->match(self::RANGE);
							    $this->setState(401);
							    $this->recursiveExpr(0);
							    $this->setState(402);
							    $this->match(self::RBRACK);
							break;
						} 
					}

					$this->setState(408);
					$this->errorHandler->sync($this);

					$alt = $this->getInterpreter()->adaptivePredict($this->input, 45, $this->ctx);
				}
			} catch (RecognitionException $exception) {
				$localContext->exception = $exception;
				$this->errorHandler->reportError($this, $exception);
				$this->errorHandler->recover($this, $exception);
			} finally {
				$this->unrollRecursionContexts($parentContext);
			}

			return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function primaryExpr(): Context\PrimaryExprContext
		{
			return $this->recursivePrimaryExpr(0);
		}

		/**
		 * @throws RecognitionException
		 */
		private function recursivePrimaryExpr(int $precedence): Context\PrimaryExprContext
		{
			$parentContext = $this->ctx;
			$parentState = $this->getState();
			$localContext = new Context\PrimaryExprContext($this->ctx, $parentState);
			$previousContext = $localContext;
			$startState = 60;
			$this->enterRecursionRule($localContext, 60, self::RULE_primaryExpr, $precedence);

			try {
				$this->enterOuterAlt($localContext, 1);
				$localContext = new Context\OperandExprContext($localContext);
				$this->ctx = $localContext;
				$previousContext = $localContext;

				$this->setState(410);
				$this->operand();
				$this->ctx->stop = $this->input->LT(-1);
				$this->setState(433);
				$this->errorHandler->sync($this);

				$alt = $this->getInterpreter()->adaptivePredict($this->input, 49, $this->ctx);

				while ($alt !== 2 && $alt !== ATN::INVALID_ALT_NUMBER) {
					if ($alt === 1) {
						if ($this->getParseListeners() !== null) {
						    $this->triggerExitRuleEvent();
						}

						$previousContext = $localContext;
						$this->setState(431);
						$this->errorHandler->sync($this);

						switch ($this->getInterpreter()->adaptivePredict($this->input, 48, $this->ctx)) {
							case 1:
							    $localContext = new Context\MethodCallExprContext(new Context\PrimaryExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_primaryExpr);
							    $this->setState(412);

							    if (!($this->precpred($this->ctx, 4))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 4)");
							    }
							    $this->setState(413);
							    $this->match(self::DOT);
							    $this->setState(414);
							    $this->match(self::ID);
							    $this->setState(415);
							    $this->match(self::LPAREN);
							    $this->setState(417);
							    $this->errorHandler->sync($this);
							    $_la = $this->input->LA(1);

							    if (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 4470044181761359872) !== 0)) {
							    	$this->setState(416);
							    	$this->exprList();
							    }
							    $this->setState(419);
							    $this->match(self::RPAREN);
							break;

							case 2:
							    $localContext = new Context\CallExprContext(new Context\PrimaryExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_primaryExpr);
							    $this->setState(420);

							    if (!($this->precpred($this->ctx, 3))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 3)");
							    }
							    $this->setState(421);
							    $this->match(self::LPAREN);
							    $this->setState(423);
							    $this->errorHandler->sync($this);
							    $_la = $this->input->LA(1);

							    if (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 4470044181761359872) !== 0)) {
							    	$this->setState(422);
							    	$this->exprList();
							    }
							    $this->setState(425);
							    $this->match(self::RPAREN);
							break;

							case 3:
							    $localContext = new Context\IndexExprContext(new Context\PrimaryExprContext($parentContext, $parentState));
							    $this->pushNewRecursionContext($localContext, $startState, self::RULE_primaryExpr);
							    $this->setState(426);

							    if (!($this->precpred($this->ctx, 2))) {
							        throw new FailedPredicateException($this, "\\\$this->precpred(\\\$this->ctx, 2)");
							    }
							    $this->setState(427);
							    $this->match(self::LBRACK);
							    $this->setState(428);
							    $this->recursiveExpr(0);
							    $this->setState(429);
							    $this->match(self::RBRACK);
							break;
						} 
					}

					$this->setState(435);
					$this->errorHandler->sync($this);

					$alt = $this->getInterpreter()->adaptivePredict($this->input, 49, $this->ctx);
				}
			} catch (RecognitionException $exception) {
				$localContext->exception = $exception;
				$this->errorHandler->reportError($this, $exception);
				$this->errorHandler->recover($this, $exception);
			} finally {
				$this->unrollRecursionContexts($parentContext);
			}

			return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function operand(): Context\OperandContext
		{
		    $localContext = new Context\OperandContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 62, self::RULE_operand);

		    try {
		        $this->setState(442);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::BOOL_LIT:
		            case self::NIL:
		            case self::LBRACK:
		            case self::FLOAT_LIT:
		            case self::INT_LIT:
		            case self::RUNE_LIT:
		            case self::STRING_LIT:
		            	$localContext = new Context\LiteralOperandContext($localContext);
		            	$this->enterOuterAlt($localContext, 1);
		            	$this->setState(436);
		            	$this->literal();
		            	break;

		            case self::ID:
		            	$localContext = new Context\IdentOperandContext($localContext);
		            	$this->enterOuterAlt($localContext, 2);
		            	$this->setState(437);
		            	$this->match(self::ID);
		            	break;

		            case self::LPAREN:
		            	$localContext = new Context\ParenExprContext($localContext);
		            	$this->enterOuterAlt($localContext, 3);
		            	$this->setState(438);
		            	$this->match(self::LPAREN);
		            	$this->setState(439);
		            	$this->recursiveExpr(0);
		            	$this->setState(440);
		            	$this->match(self::RPAREN);
		            	break;

		        default:
		        	throw new NoViableAltException($this);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function literal(): Context\LiteralContext
		{
		    $localContext = new Context\LiteralContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 64, self::RULE_literal);

		    try {
		        $this->setState(451);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::INT_LIT:
		            	$localContext = new Context\IntLitContext($localContext);
		            	$this->enterOuterAlt($localContext, 1);
		            	$this->setState(444);
		            	$this->match(self::INT_LIT);
		            	break;

		            case self::FLOAT_LIT:
		            	$localContext = new Context\FloatLitContext($localContext);
		            	$this->enterOuterAlt($localContext, 2);
		            	$this->setState(445);
		            	$this->match(self::FLOAT_LIT);
		            	break;

		            case self::BOOL_LIT:
		            	$localContext = new Context\BoolLitContext($localContext);
		            	$this->enterOuterAlt($localContext, 3);
		            	$this->setState(446);
		            	$this->match(self::BOOL_LIT);
		            	break;

		            case self::RUNE_LIT:
		            	$localContext = new Context\RuneLitContext($localContext);
		            	$this->enterOuterAlt($localContext, 4);
		            	$this->setState(447);
		            	$this->match(self::RUNE_LIT);
		            	break;

		            case self::STRING_LIT:
		            	$localContext = new Context\StringLitContext($localContext);
		            	$this->enterOuterAlt($localContext, 5);
		            	$this->setState(448);
		            	$this->match(self::STRING_LIT);
		            	break;

		            case self::NIL:
		            	$localContext = new Context\NilLitContext($localContext);
		            	$this->enterOuterAlt($localContext, 6);
		            	$this->setState(449);
		            	$this->match(self::NIL);
		            	break;

		            case self::LBRACK:
		            	$localContext = new Context\ArrayLiteralContext($localContext);
		            	$this->enterOuterAlt($localContext, 7);
		            	$this->setState(450);
		            	$this->arrayLit();
		            	break;

		        default:
		        	throw new NoViableAltException($this);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function arrayLit(): Context\ArrayLitContext
		{
		    $localContext = new Context\ArrayLitContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 66, self::RULE_arrayLit);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(453);
		        $this->arrayType();
		        $this->setState(454);
		        $this->match(self::LBRACE);
		        $this->setState(456);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 4470607131714781184) !== 0)) {
		        	$this->setState(455);
		        	$this->arrayElements();
		        }
		        $this->setState(458);
		        $this->match(self::RBRACE);
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function arrayElements(): Context\ArrayElementsContext
		{
		    $localContext = new Context\ArrayElementsContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 68, self::RULE_arrayElements);

		    try {
		        $this->enterOuterAlt($localContext, 1);
		        $this->setState(460);
		        $this->arrayElement();
		        $this->setState(465);
		        $this->errorHandler->sync($this);

		        $alt = $this->getInterpreter()->adaptivePredict($this->input, 53, $this->ctx);

		        while ($alt !== 2 && $alt !== ATN::INVALID_ALT_NUMBER) {
		        	if ($alt === 1) {
		        		$this->setState(461);
		        		$this->match(self::COMMA);
		        		$this->setState(462);
		        		$this->arrayElement(); 
		        	}

		        	$this->setState(467);
		        	$this->errorHandler->sync($this);

		        	$alt = $this->getInterpreter()->adaptivePredict($this->input, 53, $this->ctx);
		        }
		        $this->setState(469);
		        $this->errorHandler->sync($this);
		        $_la = $this->input->LA(1);

		        if ($_la === self::COMMA) {
		        	$this->setState(468);
		        	$this->match(self::COMMA);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function arrayElement(): Context\ArrayElementContext
		{
		    $localContext = new Context\ArrayElementContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 70, self::RULE_arrayElement);

		    try {
		        $this->setState(478);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 56, $this->ctx)) {
		        	case 1:
		        	    $localContext = new Context\ExplicitArrayElementContext($localContext);
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(471);
		        	    $this->arrayLit();
		        	break;

		        	case 2:
		        	    $localContext = new Context\ImplicitArrayElementContext($localContext);
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(472);
		        	    $this->match(self::LBRACE);
		        	    $this->setState(474);
		        	    $this->errorHandler->sync($this);
		        	    $_la = $this->input->LA(1);

		        	    if (((($_la) & ~0x3f) === 0 && ((1 << $_la) & 4470607131714781184) !== 0)) {
		        	    	$this->setState(473);
		        	    	$this->arrayElements();
		        	    }
		        	    $this->setState(476);
		        	    $this->match(self::RBRACE);
		        	break;

		        	case 3:
		        	    $localContext = new Context\ExprArrayElementContext($localContext);
		        	    $this->enterOuterAlt($localContext, 3);
		        	    $this->setState(477);
		        	    $this->recursiveExpr(0);
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function type_(): Context\Type_Context
		{
		    $localContext = new Context\Type_Context($this->ctx, $this->getState());

		    $this->enterRule($localContext, 72, self::RULE_type_);

		    try {
		        $this->setState(491);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 57, $this->ctx)) {
		        	case 1:
		        	    $localContext = new Context\TypePrimitiveContext($localContext);
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(480);
		        	    $this->primitiveType();
		        	break;

		        	case 2:
		        	    $localContext = new Context\TypePointerContext($localContext);
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(481);
		        	    $this->match(self::STAR);
		        	    $this->setState(482);
		        	    $this->type_();
		        	break;

		        	case 3:
		        	    $localContext = new Context\TypeSliceContext($localContext);
		        	    $this->enterOuterAlt($localContext, 3);
		        	    $this->setState(483);
		        	    $this->match(self::LBRACK);
		        	    $this->setState(484);
		        	    $this->match(self::RBRACK);
		        	    $this->setState(485);
		        	    $this->type_();
		        	break;

		        	case 4:
		        	    $localContext = new Context\TypeArrayContext($localContext);
		        	    $this->enterOuterAlt($localContext, 4);
		        	    $this->setState(486);
		        	    $this->match(self::LBRACK);
		        	    $this->setState(487);
		        	    $this->recursiveExpr(0);
		        	    $this->setState(488);
		        	    $this->match(self::RBRACK);
		        	    $this->setState(489);
		        	    $this->type_();
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function arrayType(): Context\ArrayTypeContext
		{
		    $localContext = new Context\ArrayTypeContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 74, self::RULE_arrayType);

		    try {
		        $this->setState(509);
		        $this->errorHandler->sync($this);

		        switch ($this->getInterpreter()->adaptivePredict($this->input, 58, $this->ctx)) {
		        	case 1:
		        	    $localContext = new Context\MultiDimArrayTypeContext($localContext);
		        	    $this->enterOuterAlt($localContext, 1);
		        	    $this->setState(493);
		        	    $this->match(self::LBRACK);
		        	    $this->setState(494);
		        	    $this->recursiveExpr(0);
		        	    $this->setState(495);
		        	    $this->match(self::RBRACK);
		        	    $this->setState(496);
		        	    $this->arrayType();
		        	break;

		        	case 2:
		        	    $localContext = new Context\BaseDimArrayTypeContext($localContext);
		        	    $this->enterOuterAlt($localContext, 2);
		        	    $this->setState(498);
		        	    $this->match(self::LBRACK);
		        	    $this->setState(499);
		        	    $this->recursiveExpr(0);
		        	    $this->setState(500);
		        	    $this->match(self::RBRACK);
		        	    $this->setState(501);
		        	    $this->primitiveType();
		        	break;

		        	case 3:
		        	    $localContext = new Context\SliceMultiDimTypeContext($localContext);
		        	    $this->enterOuterAlt($localContext, 3);
		        	    $this->setState(503);
		        	    $this->match(self::LBRACK);
		        	    $this->setState(504);
		        	    $this->match(self::RBRACK);
		        	    $this->setState(505);
		        	    $this->arrayType();
		        	break;

		        	case 4:
		        	    $localContext = new Context\SliceBaseTypeContext($localContext);
		        	    $this->enterOuterAlt($localContext, 4);
		        	    $this->setState(506);
		        	    $this->match(self::LBRACK);
		        	    $this->setState(507);
		        	    $this->match(self::RBRACK);
		        	    $this->setState(508);
		        	    $this->primitiveType();
		        	break;
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		/**
		 * @throws RecognitionException
		 */
		public function primitiveType(): Context\PrimitiveTypeContext
		{
		    $localContext = new Context\PrimitiveTypeContext($this->ctx, $this->getState());

		    $this->enterRule($localContext, 76, self::RULE_primitiveType);

		    try {
		        $this->setState(516);
		        $this->errorHandler->sync($this);

		        switch ($this->input->LA(1)) {
		            case self::INT32:
		            	$localContext = new Context\Int32TypeContext($localContext);
		            	$this->enterOuterAlt($localContext, 1);
		            	$this->setState(511);
		            	$this->match(self::INT32);
		            	break;

		            case self::FLOAT32:
		            	$localContext = new Context\Float32TypeContext($localContext);
		            	$this->enterOuterAlt($localContext, 2);
		            	$this->setState(512);
		            	$this->match(self::FLOAT32);
		            	break;

		            case self::BOOL_TYPE:
		            	$localContext = new Context\BoolTypeContext($localContext);
		            	$this->enterOuterAlt($localContext, 3);
		            	$this->setState(513);
		            	$this->match(self::BOOL_TYPE);
		            	break;

		            case self::RUNE_TYPE:
		            	$localContext = new Context\RuneTypeContext($localContext);
		            	$this->enterOuterAlt($localContext, 4);
		            	$this->setState(514);
		            	$this->match(self::RUNE_TYPE);
		            	break;

		            case self::STRING_TYPE:
		            	$localContext = new Context\StringTypeContext($localContext);
		            	$this->enterOuterAlt($localContext, 5);
		            	$this->setState(515);
		            	$this->match(self::STRING_TYPE);
		            	break;

		        default:
		        	throw new NoViableAltException($this);
		        }
		    } catch (RecognitionException $exception) {
		        $localContext->exception = $exception;
		        $this->errorHandler->reportError($this, $exception);
		        $this->errorHandler->recover($this, $exception);
		    } finally {
		        $this->exitRule();
		    }

		    return $localContext;
		}

		public function sempred(?RuleContext $localContext, int $ruleIndex, int $predicateIndex): bool
		{
			switch ($ruleIndex) {
					case 15:
						return $this->sempredLvalue($localContext, $predicateIndex);

					case 29:
						return $this->sempredExpr($localContext, $predicateIndex);

					case 30:
						return $this->sempredPrimaryExpr($localContext, $predicateIndex);

				default:
					return true;
				}
		}

		private function sempredLvalue(?Context\LvalueContext $localContext, int $predicateIndex): bool
		{
			switch ($predicateIndex) {
			    case 0:
			        return $this->precpred($this->ctx, 2);
			}

			return true;
		}

		private function sempredExpr(?Context\ExprContext $localContext, int $predicateIndex): bool
		{
			switch ($predicateIndex) {
			    case 1:
			        return $this->precpred($this->ctx, 9);

			    case 2:
			        return $this->precpred($this->ctx, 8);

			    case 3:
			        return $this->precpred($this->ctx, 7);

			    case 4:
			        return $this->precpred($this->ctx, 4);

			    case 5:
			        return $this->precpred($this->ctx, 3);

			    case 6:
			        return $this->precpred($this->ctx, 2);

			    case 7:
			        return $this->precpred($this->ctx, 6);

			    case 8:
			        return $this->precpred($this->ctx, 5);
			}

			return true;
		}

		private function sempredPrimaryExpr(?Context\PrimaryExprContext $localContext, int $predicateIndex): bool
		{
			switch ($predicateIndex) {
			    case 9:
			        return $this->precpred($this->ctx, 4);

			    case 10:
			        return $this->precpred($this->ctx, 3);

			    case 11:
			        return $this->precpred($this->ctx, 2);
			}

			return true;
		}
	}
}

namespace Context {
	use Antlr\Antlr4\Runtime\ParserRuleContext;
	use Antlr\Antlr4\Runtime\Token;
	use Antlr\Antlr4\Runtime\Tree\ParseTreeVisitor;
	use Antlr\Antlr4\Runtime\Tree\TerminalNode;
	use Antlr\Antlr4\Runtime\Tree\ParseTreeListener;
	use GolampiParser;
	use GolampiVisitor;

	class ProgramContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_program;
	    }

	    public function EOF(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::EOF, 0);
	    }

	    /**
	     * @return array<TopDeclContext>|TopDeclContext|null
	     */
	    public function topDecl(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(TopDeclContext::class);
	    	}

	        return $this->getTypedRuleContext(TopDeclContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitProgram($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class TopDeclContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_topDecl;
	    }

	    public function funcDecl(): ?FuncDeclContext
	    {
	    	return $this->getTypedRuleContext(FuncDeclContext::class, 0);
	    }

	    public function varDecl(): ?VarDeclContext
	    {
	    	return $this->getTypedRuleContext(VarDeclContext::class, 0);
	    }

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

	    public function constDecl(): ?ConstDeclContext
	    {
	    	return $this->getTypedRuleContext(ConstDeclContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitTopDecl($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class FuncDeclContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_funcDecl;
	    }

	    public function FUNC(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::FUNC, 0);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

	    public function LPAREN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LPAREN, 0);
	    }

	    public function RPAREN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RPAREN, 0);
	    }

	    public function block(): ?BlockContext
	    {
	    	return $this->getTypedRuleContext(BlockContext::class, 0);
	    }

	    public function paramList(): ?ParamListContext
	    {
	    	return $this->getTypedRuleContext(ParamListContext::class, 0);
	    }

	    public function returnType(): ?ReturnTypeContext
	    {
	    	return $this->getTypedRuleContext(ReturnTypeContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitFuncDecl($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ReturnTypeContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_returnType;
	    }

	    public function type_(): ?Type_Context
	    {
	    	return $this->getTypedRuleContext(Type_Context::class, 0);
	    }

	    public function LPAREN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LPAREN, 0);
	    }

	    public function typeList(): ?TypeListContext
	    {
	    	return $this->getTypedRuleContext(TypeListContext::class, 0);
	    }

	    public function RPAREN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RPAREN, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitReturnType($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class TypeListContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_typeList;
	    }

	    /**
	     * @return array<Type_Context>|Type_Context|null
	     */
	    public function type_(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(Type_Context::class);
	    	}

	        return $this->getTypedRuleContext(Type_Context::class, $index);
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function COMMA(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(GolampiParser::COMMA);
	    	}

	        return $this->getToken(GolampiParser::COMMA, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitTypeList($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ParamListContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_paramList;
	    }

	    /**
	     * @return array<ParamContext>|ParamContext|null
	     */
	    public function param(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ParamContext::class);
	    	}

	        return $this->getTypedRuleContext(ParamContext::class, $index);
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function COMMA(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(GolampiParser::COMMA);
	    	}

	        return $this->getToken(GolampiParser::COMMA, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitParamList($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ParamContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_param;
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

	    public function type_(): ?Type_Context
	    {
	    	return $this->getTypedRuleContext(Type_Context::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitParam($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class BlockContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_block;
	    }

	    public function LBRACE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LBRACE, 0);
	    }

	    public function RBRACE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RBRACE, 0);
	    }

	    /**
	     * @return array<StmtContext>|StmtContext|null
	     */
	    public function stmt(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(StmtContext::class);
	    	}

	        return $this->getTypedRuleContext(StmtContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitBlock($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class StmtContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_stmt;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class StmtReturnContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function returnStmt(): ?ReturnStmtContext
	    {
	    	return $this->getTypedRuleContext(ReturnStmtContext::class, 0);
	    }

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitStmtReturn($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class StmtContinueContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function CONTINUE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::CONTINUE, 0);
	    }

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitStmtContinue($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class StmtBlockContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function block(): ?BlockContext
	    {
	    	return $this->getTypedRuleContext(BlockContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitStmtBlock($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class StmtExprContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function exprStmt(): ?ExprStmtContext
	    {
	    	return $this->getTypedRuleContext(ExprStmtContext::class, 0);
	    }

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitStmtExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class StmtForContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function forStmt(): ?ForStmtContext
	    {
	    	return $this->getTypedRuleContext(ForStmtContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitStmtFor($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class StmtAssignContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function assignStmt(): ?AssignStmtContext
	    {
	    	return $this->getTypedRuleContext(AssignStmtContext::class, 0);
	    }

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitStmtAssign($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class StmtVarDeclContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function varDecl(): ?VarDeclContext
	    {
	    	return $this->getTypedRuleContext(VarDeclContext::class, 0);
	    }

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitStmtVarDecl($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class StmtAugAssignContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function augAssignStmt(): ?AugAssignStmtContext
	    {
	    	return $this->getTypedRuleContext(AugAssignStmtContext::class, 0);
	    }

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitStmtAugAssign($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class StmtShortVarDeclContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function shortVarDecl(): ?ShortVarDeclContext
	    {
	    	return $this->getTypedRuleContext(ShortVarDeclContext::class, 0);
	    }

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitStmtShortVarDecl($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class StmtSwitchContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function switchStmt(): ?SwitchStmtContext
	    {
	    	return $this->getTypedRuleContext(SwitchStmtContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitStmtSwitch($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class StmtIfContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function ifStmt(): ?IfStmtContext
	    {
	    	return $this->getTypedRuleContext(IfStmtContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitStmtIf($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class StmtIncDecContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function incDecStmt(): ?IncDecStmtContext
	    {
	    	return $this->getTypedRuleContext(IncDecStmtContext::class, 0);
	    }

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitStmtIncDec($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class StmtBreakContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function BREAK(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::BREAK, 0);
	    }

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitStmtBreak($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class StmtConstDeclContext extends StmtContext
	{
		public function __construct(StmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function constDecl(): ?ConstDeclContext
	    {
	    	return $this->getTypedRuleContext(ConstDeclContext::class, 0);
	    }

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitStmtConstDecl($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class VarDeclContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_varDecl;
	    }

	    public function VAR(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::VAR, 0);
	    }

	    public function idList(): ?IdListContext
	    {
	    	return $this->getTypedRuleContext(IdListContext::class, 0);
	    }

	    public function type_(): ?Type_Context
	    {
	    	return $this->getTypedRuleContext(Type_Context::class, 0);
	    }

	    public function ASSIGN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ASSIGN, 0);
	    }

	    public function exprList(): ?ExprListContext
	    {
	    	return $this->getTypedRuleContext(ExprListContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitVarDecl($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ConstDeclContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_constDecl;
	    }

	    public function CONST(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::CONST, 0);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

	    public function type_(): ?Type_Context
	    {
	    	return $this->getTypedRuleContext(Type_Context::class, 0);
	    }

	    public function ASSIGN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ASSIGN, 0);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitConstDecl($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class IdListContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_idList;
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function ID(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(GolampiParser::ID);
	    	}

	        return $this->getToken(GolampiParser::ID, $index);
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function COMMA(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(GolampiParser::COMMA);
	    	}

	        return $this->getToken(GolampiParser::COMMA, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitIdList($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ShortVarDeclContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_shortVarDecl;
	    }

	    public function idList(): ?IdListContext
	    {
	    	return $this->getTypedRuleContext(IdListContext::class, 0);
	    }

	    public function DEFINE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::DEFINE, 0);
	    }

	    public function exprList(): ?ExprListContext
	    {
	    	return $this->getTypedRuleContext(ExprListContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitShortVarDecl($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class AssignStmtContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_assignStmt;
	    }

	    public function lvalueList(): ?LvalueListContext
	    {
	    	return $this->getTypedRuleContext(LvalueListContext::class, 0);
	    }

	    public function ASSIGN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ASSIGN, 0);
	    }

	    public function exprList(): ?ExprListContext
	    {
	    	return $this->getTypedRuleContext(ExprListContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitAssignStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class LvalueListContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_lvalueList;
	    }

	    /**
	     * @return array<LvalueContext>|LvalueContext|null
	     */
	    public function lvalue(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(LvalueContext::class);
	    	}

	        return $this->getTypedRuleContext(LvalueContext::class, $index);
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function COMMA(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(GolampiParser::COMMA);
	    	}

	        return $this->getToken(GolampiParser::COMMA, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitLvalueList($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class LvalueContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_lvalue;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class DerefLvalueContext extends LvalueContext
	{
		public function __construct(LvalueContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function STAR(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::STAR, 0);
	    }

	    public function lvalue(): ?LvalueContext
	    {
	    	return $this->getTypedRuleContext(LvalueContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitDerefLvalue($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class IndexLvalueContext extends LvalueContext
	{
		public function __construct(LvalueContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function lvalue(): ?LvalueContext
	    {
	    	return $this->getTypedRuleContext(LvalueContext::class, 0);
	    }

	    public function LBRACK(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LBRACK, 0);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

	    public function RBRACK(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RBRACK, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitIndexLvalue($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class SimpleLvalueContext extends LvalueContext
	{
		public function __construct(LvalueContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitSimpleLvalue($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class AugAssignStmtContext extends ParserRuleContext
	{
		/**
		 * @var Token|null $op
		 */
		public $op;

		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_augAssignStmt;
	    }

	    public function lvalue(): ?LvalueContext
	    {
	    	return $this->getTypedRuleContext(LvalueContext::class, 0);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

	    public function PLUS_ASSIGN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::PLUS_ASSIGN, 0);
	    }

	    public function MINUS_ASSIGN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::MINUS_ASSIGN, 0);
	    }

	    public function STAR_ASSIGN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::STAR_ASSIGN, 0);
	    }

	    public function DIV_ASSIGN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::DIV_ASSIGN, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitAugAssignStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class IncDecStmtContext extends ParserRuleContext
	{
		/**
		 * @var Token|null $op
		 */
		public $op;

		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_incDecStmt;
	    }

	    public function lvalue(): ?LvalueContext
	    {
	    	return $this->getTypedRuleContext(LvalueContext::class, 0);
	    }

	    public function INC(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::INC, 0);
	    }

	    public function DEC(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::DEC, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitIncDecStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class IfStmtContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_ifStmt;
	    }

	    public function IF(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::IF, 0);
	    }

	    public function ifInit(): ?IfInitContext
	    {
	    	return $this->getTypedRuleContext(IfInitContext::class, 0);
	    }

	    public function SEMI(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SEMI, 0);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

	    /**
	     * @return array<BlockContext>|BlockContext|null
	     */
	    public function block(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(BlockContext::class);
	    	}

	        return $this->getTypedRuleContext(BlockContext::class, $index);
	    }

	    public function ELSE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ELSE, 0);
	    }

	    public function ifStmt(): ?IfStmtContext
	    {
	    	return $this->getTypedRuleContext(IfStmtContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitIfStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class IfInitContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_ifInit;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class IfInitAssignContext extends IfInitContext
	{
		public function __construct(IfInitContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function assignStmt(): ?AssignStmtContext
	    {
	    	return $this->getTypedRuleContext(AssignStmtContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitIfInitAssign($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class IfInitShortContext extends IfInitContext
	{
		public function __construct(IfInitContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function shortVarDecl(): ?ShortVarDeclContext
	    {
	    	return $this->getTypedRuleContext(ShortVarDeclContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitIfInitShort($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class IfInitVarContext extends IfInitContext
	{
		public function __construct(IfInitContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function varDecl(): ?VarDeclContext
	    {
	    	return $this->getTypedRuleContext(VarDeclContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitIfInitVar($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ForStmtContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_forStmt;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class ForWhileContext extends ForStmtContext
	{
		public function __construct(ForStmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function FOR(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::FOR, 0);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

	    public function block(): ?BlockContext
	    {
	    	return $this->getTypedRuleContext(BlockContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitForWhile($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ForClassicContext extends ForStmtContext
	{
		public function __construct(ForStmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function FOR(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::FOR, 0);
	    }

	    public function forClause(): ?ForClauseContext
	    {
	    	return $this->getTypedRuleContext(ForClauseContext::class, 0);
	    }

	    public function block(): ?BlockContext
	    {
	    	return $this->getTypedRuleContext(BlockContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitForClassic($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ForInfiniteContext extends ForStmtContext
	{
		public function __construct(ForStmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function FOR(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::FOR, 0);
	    }

	    public function block(): ?BlockContext
	    {
	    	return $this->getTypedRuleContext(BlockContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitForInfinite($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ForClauseContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_forClause;
	    }

	    public function forInit(): ?ForInitContext
	    {
	    	return $this->getTypedRuleContext(ForInitContext::class, 0);
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function SEMI(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(GolampiParser::SEMI);
	    	}

	        return $this->getToken(GolampiParser::SEMI, $index);
	    }

	    public function forPost(): ?ForPostContext
	    {
	    	return $this->getTypedRuleContext(ForPostContext::class, 0);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitForClause($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ForInitContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_forInit;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class ForInitEmptyContext extends ForInitContext
	{
		public function __construct(ForInitContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitForInitEmpty($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ForInitAssignContext extends ForInitContext
	{
		public function __construct(ForInitContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function assignStmt(): ?AssignStmtContext
	    {
	    	return $this->getTypedRuleContext(AssignStmtContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitForInitAssign($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ForInitShortContext extends ForInitContext
	{
		public function __construct(ForInitContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function shortVarDecl(): ?ShortVarDeclContext
	    {
	    	return $this->getTypedRuleContext(ShortVarDeclContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitForInitShort($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ForPostContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_forPost;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class ForPostEmptyContext extends ForPostContext
	{
		public function __construct(ForPostContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitForPostEmpty($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ForPostIncDecContext extends ForPostContext
	{
		public function __construct(ForPostContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function incDecStmt(): ?IncDecStmtContext
	    {
	    	return $this->getTypedRuleContext(IncDecStmtContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitForPostIncDec($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ForPostAssignContext extends ForPostContext
	{
		public function __construct(ForPostContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function assignStmt(): ?AssignStmtContext
	    {
	    	return $this->getTypedRuleContext(AssignStmtContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitForPostAssign($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ForPostAugAssignContext extends ForPostContext
	{
		public function __construct(ForPostContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function augAssignStmt(): ?AugAssignStmtContext
	    {
	    	return $this->getTypedRuleContext(AugAssignStmtContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitForPostAugAssign($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class SwitchStmtContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_switchStmt;
	    }

	    public function SWITCH(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SWITCH, 0);
	    }

	    public function LBRACE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LBRACE, 0);
	    }

	    public function RBRACE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RBRACE, 0);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

	    /**
	     * @return array<CaseClauseContext>|CaseClauseContext|null
	     */
	    public function caseClause(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(CaseClauseContext::class);
	    	}

	        return $this->getTypedRuleContext(CaseClauseContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitSwitchStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class CaseClauseContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_caseClause;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class SwitchCaseContext extends CaseClauseContext
	{
		public function __construct(CaseClauseContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function CASE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::CASE, 0);
	    }

	    public function exprList(): ?ExprListContext
	    {
	    	return $this->getTypedRuleContext(ExprListContext::class, 0);
	    }

	    public function COLON(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::COLON, 0);
	    }

	    /**
	     * @return array<StmtContext>|StmtContext|null
	     */
	    public function stmt(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(StmtContext::class);
	    	}

	        return $this->getTypedRuleContext(StmtContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitSwitchCase($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class SwitchDefaultContext extends CaseClauseContext
	{
		public function __construct(CaseClauseContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function DEFAULT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::DEFAULT, 0);
	    }

	    public function COLON(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::COLON, 0);
	    }

	    /**
	     * @return array<StmtContext>|StmtContext|null
	     */
	    public function stmt(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(StmtContext::class);
	    	}

	        return $this->getTypedRuleContext(StmtContext::class, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitSwitchDefault($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ReturnStmtContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_returnStmt;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class ReturnVoidContext extends ReturnStmtContext
	{
		public function __construct(ReturnStmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function RETURN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RETURN, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitReturnVoid($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ReturnWithValueContext extends ReturnStmtContext
	{
		public function __construct(ReturnStmtContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function RETURN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RETURN, 0);
	    }

	    public function exprList(): ?ExprListContext
	    {
	    	return $this->getTypedRuleContext(ExprListContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitReturnWithValue($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ExprStmtContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_exprStmt;
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitExprStmt($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ExprListContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_exprList;
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function COMMA(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(GolampiParser::COMMA);
	    	}

	        return $this->getToken(GolampiParser::COMMA, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitExprList($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ExprContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_expr;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class PrimaryExprRuleContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function primaryExpr(): ?PrimaryExprContext
	    {
	    	return $this->getTypedRuleContext(PrimaryExprContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitPrimaryExprRule($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class AndExprContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

	    public function AND(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::AND, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitAndExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class RangeNotInExprContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

	    public function NOT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::NOT, 0);
	    }

	    public function IN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::IN, 0);
	    }

	    public function LBRACK(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LBRACK, 0);
	    }

	    public function RANGE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RANGE, 0);
	    }

	    public function RBRACK(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RBRACK, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitRangeNotInExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class UnaryMinusContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function MINUS(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::MINUS, 0);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitUnaryMinus($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class RelationalExprContext extends ExprContext
	{
		/**
		 * @var Token|null $op
		 */
		public $op;

		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

	    public function EQ(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::EQ, 0);
	    }

	    public function NEQ(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::NEQ, 0);
	    }

	    public function LT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LT, 0);
	    }

	    public function LE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LE, 0);
	    }

	    public function GT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::GT, 0);
	    }

	    public function GE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::GE, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitRelationalExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class OrExprContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

	    public function OR(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::OR, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitOrExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class MultiplicativeExprContext extends ExprContext
	{
		/**
		 * @var Token|null $op
		 */
		public $op;

		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

	    public function STAR(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::STAR, 0);
	    }

	    public function SLASH(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::SLASH, 0);
	    }

	    public function PERCENT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::PERCENT, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitMultiplicativeExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class UnaryNotContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function BANG(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::BANG, 0);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitUnaryNot($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class AdditiveExprContext extends ExprContext
	{
		/**
		 * @var Token|null $op
		 */
		public $op;

		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

	    public function PLUS(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::PLUS, 0);
	    }

	    public function MINUS(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::MINUS, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitAdditiveExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class PipeExprContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

	    public function PIPE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::PIPE, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitPipeExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class AddressOfContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function AMP(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::AMP, 0);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitAddressOf($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class RangeInExprContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    /**
	     * @return array<ExprContext>|ExprContext|null
	     */
	    public function expr(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ExprContext::class);
	    	}

	        return $this->getTypedRuleContext(ExprContext::class, $index);
	    }

	    public function IN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::IN, 0);
	    }

	    public function LBRACK(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LBRACK, 0);
	    }

	    public function RANGE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RANGE, 0);
	    }

	    public function RBRACK(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RBRACK, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitRangeInExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class DerefContext extends ExprContext
	{
		public function __construct(ExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function STAR(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::STAR, 0);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitDeref($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class PrimaryExprContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_primaryExpr;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class OperandExprContext extends PrimaryExprContext
	{
		public function __construct(PrimaryExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function operand(): ?OperandContext
	    {
	    	return $this->getTypedRuleContext(OperandContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitOperandExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class CallExprContext extends PrimaryExprContext
	{
		public function __construct(PrimaryExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function primaryExpr(): ?PrimaryExprContext
	    {
	    	return $this->getTypedRuleContext(PrimaryExprContext::class, 0);
	    }

	    public function LPAREN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LPAREN, 0);
	    }

	    public function RPAREN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RPAREN, 0);
	    }

	    public function exprList(): ?ExprListContext
	    {
	    	return $this->getTypedRuleContext(ExprListContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitCallExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class IndexExprContext extends PrimaryExprContext
	{
		public function __construct(PrimaryExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function primaryExpr(): ?PrimaryExprContext
	    {
	    	return $this->getTypedRuleContext(PrimaryExprContext::class, 0);
	    }

	    public function LBRACK(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LBRACK, 0);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

	    public function RBRACK(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RBRACK, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitIndexExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class MethodCallExprContext extends PrimaryExprContext
	{
		public function __construct(PrimaryExprContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function primaryExpr(): ?PrimaryExprContext
	    {
	    	return $this->getTypedRuleContext(PrimaryExprContext::class, 0);
	    }

	    public function DOT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::DOT, 0);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

	    public function LPAREN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LPAREN, 0);
	    }

	    public function RPAREN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RPAREN, 0);
	    }

	    public function exprList(): ?ExprListContext
	    {
	    	return $this->getTypedRuleContext(ExprListContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitMethodCallExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class OperandContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_operand;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class LiteralOperandContext extends OperandContext
	{
		public function __construct(OperandContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function literal(): ?LiteralContext
	    {
	    	return $this->getTypedRuleContext(LiteralContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitLiteralOperand($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ParenExprContext extends OperandContext
	{
		public function __construct(OperandContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function LPAREN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LPAREN, 0);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

	    public function RPAREN(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RPAREN, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitParenExpr($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class IdentOperandContext extends OperandContext
	{
		public function __construct(OperandContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function ID(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::ID, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitIdentOperand($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class LiteralContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_literal;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class FloatLitContext extends LiteralContext
	{
		public function __construct(LiteralContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function FLOAT_LIT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::FLOAT_LIT, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitFloatLit($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class NilLitContext extends LiteralContext
	{
		public function __construct(LiteralContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function NIL(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::NIL, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitNilLit($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class IntLitContext extends LiteralContext
	{
		public function __construct(LiteralContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function INT_LIT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::INT_LIT, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitIntLit($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ArrayLiteralContext extends LiteralContext
	{
		public function __construct(LiteralContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function arrayLit(): ?ArrayLitContext
	    {
	    	return $this->getTypedRuleContext(ArrayLitContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitArrayLiteral($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class BoolLitContext extends LiteralContext
	{
		public function __construct(LiteralContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function BOOL_LIT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::BOOL_LIT, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitBoolLit($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class RuneLitContext extends LiteralContext
	{
		public function __construct(LiteralContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function RUNE_LIT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RUNE_LIT, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitRuneLit($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class StringLitContext extends LiteralContext
	{
		public function __construct(LiteralContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function STRING_LIT(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::STRING_LIT, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitStringLit($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ArrayLitContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_arrayLit;
	    }

	    public function arrayType(): ?ArrayTypeContext
	    {
	    	return $this->getTypedRuleContext(ArrayTypeContext::class, 0);
	    }

	    public function LBRACE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LBRACE, 0);
	    }

	    public function RBRACE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RBRACE, 0);
	    }

	    public function arrayElements(): ?ArrayElementsContext
	    {
	    	return $this->getTypedRuleContext(ArrayElementsContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitArrayLit($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ArrayElementsContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_arrayElements;
	    }

	    /**
	     * @return array<ArrayElementContext>|ArrayElementContext|null
	     */
	    public function arrayElement(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTypedRuleContexts(ArrayElementContext::class);
	    	}

	        return $this->getTypedRuleContext(ArrayElementContext::class, $index);
	    }

	    /**
	     * @return array<TerminalNode>|TerminalNode|null
	     */
	    public function COMMA(?int $index = null)
	    {
	    	if ($index === null) {
	    		return $this->getTokens(GolampiParser::COMMA);
	    	}

	        return $this->getToken(GolampiParser::COMMA, $index);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitArrayElements($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ArrayElementContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_arrayElement;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class ExprArrayElementContext extends ArrayElementContext
	{
		public function __construct(ArrayElementContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitExprArrayElement($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ImplicitArrayElementContext extends ArrayElementContext
	{
		public function __construct(ArrayElementContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function LBRACE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LBRACE, 0);
	    }

	    public function RBRACE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RBRACE, 0);
	    }

	    public function arrayElements(): ?ArrayElementsContext
	    {
	    	return $this->getTypedRuleContext(ArrayElementsContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitImplicitArrayElement($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class ExplicitArrayElementContext extends ArrayElementContext
	{
		public function __construct(ArrayElementContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function arrayLit(): ?ArrayLitContext
	    {
	    	return $this->getTypedRuleContext(ArrayLitContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitExplicitArrayElement($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class Type_Context extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_type_;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class TypeArrayContext extends Type_Context
	{
		public function __construct(Type_Context $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function LBRACK(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LBRACK, 0);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

	    public function RBRACK(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RBRACK, 0);
	    }

	    public function type_(): ?Type_Context
	    {
	    	return $this->getTypedRuleContext(Type_Context::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitTypeArray($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class TypeSliceContext extends Type_Context
	{
		public function __construct(Type_Context $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function LBRACK(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LBRACK, 0);
	    }

	    public function RBRACK(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RBRACK, 0);
	    }

	    public function type_(): ?Type_Context
	    {
	    	return $this->getTypedRuleContext(Type_Context::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitTypeSlice($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class TypePointerContext extends Type_Context
	{
		public function __construct(Type_Context $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function STAR(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::STAR, 0);
	    }

	    public function type_(): ?Type_Context
	    {
	    	return $this->getTypedRuleContext(Type_Context::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitTypePointer($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class TypePrimitiveContext extends Type_Context
	{
		public function __construct(Type_Context $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function primitiveType(): ?PrimitiveTypeContext
	    {
	    	return $this->getTypedRuleContext(PrimitiveTypeContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitTypePrimitive($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class ArrayTypeContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_arrayType;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class MultiDimArrayTypeContext extends ArrayTypeContext
	{
		public function __construct(ArrayTypeContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function LBRACK(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LBRACK, 0);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

	    public function RBRACK(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RBRACK, 0);
	    }

	    public function arrayType(): ?ArrayTypeContext
	    {
	    	return $this->getTypedRuleContext(ArrayTypeContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitMultiDimArrayType($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class SliceBaseTypeContext extends ArrayTypeContext
	{
		public function __construct(ArrayTypeContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function LBRACK(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LBRACK, 0);
	    }

	    public function RBRACK(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RBRACK, 0);
	    }

	    public function primitiveType(): ?PrimitiveTypeContext
	    {
	    	return $this->getTypedRuleContext(PrimitiveTypeContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitSliceBaseType($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class SliceMultiDimTypeContext extends ArrayTypeContext
	{
		public function __construct(ArrayTypeContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function LBRACK(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LBRACK, 0);
	    }

	    public function RBRACK(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RBRACK, 0);
	    }

	    public function arrayType(): ?ArrayTypeContext
	    {
	    	return $this->getTypedRuleContext(ArrayTypeContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitSliceMultiDimType($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class BaseDimArrayTypeContext extends ArrayTypeContext
	{
		public function __construct(ArrayTypeContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function LBRACK(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::LBRACK, 0);
	    }

	    public function expr(): ?ExprContext
	    {
	    	return $this->getTypedRuleContext(ExprContext::class, 0);
	    }

	    public function RBRACK(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RBRACK, 0);
	    }

	    public function primitiveType(): ?PrimitiveTypeContext
	    {
	    	return $this->getTypedRuleContext(PrimitiveTypeContext::class, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitBaseDimArrayType($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 

	class PrimitiveTypeContext extends ParserRuleContext
	{
		public function __construct(?ParserRuleContext $parent, ?int $invokingState = null)
		{
			parent::__construct($parent, $invokingState);
		}

		public function getRuleIndex(): int
		{
		    return GolampiParser::RULE_primitiveType;
	    }
	 
		public function copyFrom(ParserRuleContext $context): void
		{
			parent::copyFrom($context);

		}
	}

	class Float32TypeContext extends PrimitiveTypeContext
	{
		public function __construct(PrimitiveTypeContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function FLOAT32(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::FLOAT32, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitFloat32Type($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class BoolTypeContext extends PrimitiveTypeContext
	{
		public function __construct(PrimitiveTypeContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function BOOL_TYPE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::BOOL_TYPE, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitBoolType($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class RuneTypeContext extends PrimitiveTypeContext
	{
		public function __construct(PrimitiveTypeContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function RUNE_TYPE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::RUNE_TYPE, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitRuneType($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class StringTypeContext extends PrimitiveTypeContext
	{
		public function __construct(PrimitiveTypeContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function STRING_TYPE(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::STRING_TYPE, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitStringType($this);
		    }

			return $visitor->visitChildren($this);
		}
	}

	class Int32TypeContext extends PrimitiveTypeContext
	{
		public function __construct(PrimitiveTypeContext $context)
		{
		    parent::__construct($context);

		    $this->copyFrom($context);
	    }

	    public function INT32(): ?TerminalNode
	    {
	        return $this->getToken(GolampiParser::INT32, 0);
	    }

		public function accept(ParseTreeVisitor $visitor): mixed
		{
			if ($visitor instanceof GolampiVisitor) {
			    return $visitor->visitInt32Type($this);
		    }

			return $visitor->visitChildren($this);
		}
	} 
}