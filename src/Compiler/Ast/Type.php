<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Compiler\Ast;

final readonly class Type {
	public function __construct(public string $name,public bool $bare,public bool $bang,public array $arguments,public string $text,public int $line,public int $column){
	}
	public function isBare() : bool {
		$position = strrpos($this->name,chr(46));
		return $this->bare or ctype_lower($this->name[$position === false ? 0 : $position + 1]);
	}
	public function isNat() : bool {
		return $this->name === chr(35);
	}
	public function space() : ? string {
		$position = strrpos($this->name,chr(46));
		return $position === false ? null : substr($this->name,0,$position);
	}
}

?>