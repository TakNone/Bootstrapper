<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Compiler;

enum TokenType : string {
	case IDENTIFIER = 'identifier';
	case NUMBER = 'number';
	case CONSTRUCTOR = 'constructor id';
	case SECTION = 'section';
	case LAYER = 'layer';
	case COMMENT = 'comment';
	case HASH = '#';
	case COLON = ':';
	case SEMICOLON = ';';
	case EQUALS = '=';
	case DOT = '.';
	case QUESTION = '?';
	case BANG = '!';
	case PERCENT = '%';
	case LESS = '<';
	case GREATER = '>';
	case COMMA = ',';
	case STAR = '*';
	case OPENBRACE = '{';
	case CLOSEBRACE = '}';
	case OPENBRACKET = '[';
	case CLOSEBRACKET = ']';
	case OPENPAREN = '(';
	case CLOSEPAREN = ')';
	case END = 'end of file';
}

?>