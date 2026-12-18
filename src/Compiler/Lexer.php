<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Compiler;

final class Lexer {
	private const string SPACES = "\x20\x09\x0a\x0b\x0c\x0d";
	private const string DIGITS = '0123456789';
	private const string HEXADECIMALS = '0123456789abcdefABCDEF';
	private const string LETTERS = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ_';
	private const string WORDS = self::LETTERS.self::DIGITS;
	private const array SYMBOLS = array(
		'#'=>TokenType::HASH,
		':'=>TokenType::COLON,
		';'=>TokenType::SEMICOLON,
		'='=>TokenType::EQUALS,
		'.'=>TokenType::DOT,
		'?'=>TokenType::QUESTION,
		'!'=>TokenType::BANG,
		'%'=>TokenType::PERCENT,
		'<'=>TokenType::LESS,
		'>'=>TokenType::GREATER,
		','=>TokenType::COMMA,
		'*'=>TokenType::STAR,
		'{'=>TokenType::OPENBRACE,
		'}'=>TokenType::CLOSEBRACE,
		'['=>TokenType::OPENBRACKET,
		']'=>TokenType::CLOSEBRACKET,
		'('=>TokenType::OPENPAREN,
		')'=>TokenType::CLOSEPAREN
	);

	private readonly int $length;
	private int $offset = 0;
	private int $line = 1;
	private int $begin = 0;

	public function __construct(private readonly string $content,public readonly string $source = 'schema.tl'){
		$this->length = strlen($content);
	}
	public function next() : Token {
		$this->skip(strspn($this->content,self::SPACES,$this->offset));
		if($this->offset >= $this->length):
			return $this->token(TokenType::END,strval(null),0);
		endif;
		$char = $this->content[$this->offset];
		if(str_contains(self::LETTERS,$char)):
			$size = strspn($this->content,self::WORDS,$this->offset);
			return $this->token(TokenType::IDENTIFIER,substr($this->content,$this->offset,$size),$size);
		elseif(str_contains(self::DIGITS,$char)):
			$size = strspn($this->content,self::DIGITS,$this->offset);
			if($this->among(self::LETTERS,$this->offset + $size)):
				throw $this->error('Malformed number '.chr(96).substr($this->content,$this->offset,$size + strspn($this->content,self::WORDS,$this->offset + $size)).chr(96));
			endif;
			return $this->token(TokenType::NUMBER,substr($this->content,$this->offset,$size),$size);
		elseif($char === '#' and $this->among(self::WORDS,$this->offset - 1) and $this->among(self::HEXADECIMALS,$this->offset + 1)):
			$size = strspn($this->content,self::HEXADECIMALS,$this->offset + 1);
			if($size > 8 or $this->among(self::WORDS,$this->offset + 1 + $size)):
				throw $this->error('Malformed constructor id '.chr(96).chr(35).substr($this->content,$this->offset + 1,strspn($this->content,self::WORDS,$this->offset + 1)).chr(96).' , expected 1 to 8 hexadecimal digits');
			endif;
			return $this->token(TokenType::CONSTRUCTOR,strtolower(substr($this->content,$this->offset + 1,$size)),$size + 1);
		elseif($char === '/' and $this->among('/',$this->offset + 1)):
			$size = strcspn($this->content,chr(10),$this->offset);
			return $this->token(TokenType::COMMENT,trim(substr($this->content,$this->offset + 2,$size - 2)),$size);
		elseif($char === '/' and $this->among('*',$this->offset + 1)):
			$close = strpos($this->content,'*/',$this->offset + 2);
			if($close === false):
				throw $this->error('Unterminated comment');
			endif;
			return $this->token(TokenType::COMMENT,trim(substr($this->content,$this->offset + 2,$close - $this->offset - 2)),$close - $this->offset + 2);
		elseif($char === '-'):
			return $this->marker(TokenType::SECTION,'---',self::WORDS);
		elseif($char === '=' and substr_compare($this->content,'===',$this->offset,3) === 0):
			return $this->marker(TokenType::LAYER,'===',self::DIGITS);
		elseif(array_key_exists($char,self::SYMBOLS)):
			return $this->token(self::SYMBOLS[$char],$char,1);
		else:
			throw $this->error('Unexpected character '.chr(96).(ctype_print($char) ? $char : '\\x'.bin2hex($char)).chr(96));
		endif;
	}
	public function slice(int $offset,int $length) : string {
		return substr($this->content,$offset,$length);
	}
	public function excerpt(int $line,int $column) : string {
		$lines = explode(chr(10),$this->content);
		$text = rtrim(str_replace(chr(9),chr(32),$lines[$line - 1] ?? strval(null)),chr(13));
		$from = max(0,$column - 81);
		return substr($text,$from,160).chr(10).str_repeat(chr(32),max(0,$column - 1 - $from)).chr(94);
	}
	public function failure(string $message,int $line,int $column) : SyntaxError {
		return new SyntaxError($message,$this->source,$line,$column,$this->excerpt($line,$column));
	}
	private function marker(TokenType $type,string $fence,string $allowed) : Token {
		$width = strlen($fence);
		$size = strspn($this->content,$allowed,$this->offset + $width);
		if($size === 0 or substr_compare($this->content,$fence,$this->offset,$width) !== 0 or $this->offset + $width + $size + $width > $this->length or substr_compare($this->content,$fence,$this->offset + $width + $size,$width) !== 0):
			throw $this->error('Malformed '.$type->value.' marker , expected '.chr(96).$fence.($type === TokenType::LAYER ? 'number' : 'name').$fence.chr(96));
		endif;
		return $this->token($type,substr($this->content,$this->offset + $width,$size),$size + $width * 2);
	}
	private function among(string $characters,int $offset) : bool {
		return $offset >= 0 and $offset < $this->length and str_contains($characters,$this->content[$offset]);
	}
	private function token(TokenType $type,string $value,int $size) : Token {
		$token = new Token($type,$value,$this->offset,$size,$this->line,$this->offset - $this->begin + 1);
		$this->skip($size);
		return $token;
	}
	private function skip(int $size) : void {
		if($size > 0):
			$lines = substr_count($this->content,chr(10),$this->offset,$size);
			if($lines > 0):
				$this->line += $lines;
				$this->begin = strrpos(substr($this->content,$this->offset,$size),chr(10)) + $this->offset + 1;
			endif;
			$this->offset += $size;
		endif;
	}
	private function error(string $message) : SyntaxError {
		return $this->failure($message,$this->line,$this->offset - $this->begin + 1);
	}
}

?>