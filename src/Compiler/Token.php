<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Compiler;

final readonly class Token {
	public function __construct(public TokenType $type,public string $value,public int $offset,public int $length,public int $line,public int $column){
	}
	public function end() : int {
		return $this->offset + $this->length;
	}
	public function describe() : string {
		return match($this->type){
			TokenType::IDENTIFIER , TokenType::NUMBER => $this->type->value.chr(32).chr(96).$this->value.chr(96),
			TokenType::CONSTRUCTOR => $this->type->value.chr(32).chr(96).chr(35).$this->value.chr(96),
			TokenType::SECTION , TokenType::LAYER , TokenType::COMMENT , TokenType::END => $this->type->value,
			default => chr(96).$this->value.chr(96)
		};
	}
}

?>