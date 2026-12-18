<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Compiler\Ast;

final readonly class Parameter {
	public function __construct(public ? string $name,public ? Type $type,public ? string $flag,public ? int $bit,public string $text,public int $line,public int $column,public bool $native = false,public ? string $multiplier = null,public ? array $group = null){
	}
	public function isPlain() : bool {
		return is_null($this->name) === false and is_null($this->type) === false and is_null($this->group);
	}
}

?>