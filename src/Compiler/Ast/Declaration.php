<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Compiler\Ast;

final readonly class Declaration {
	public function __construct(public string $name,public ? int $id,public array $variables,public array $parameters,public Type $result,public bool $function,public ? int $layer,public string $text,public int $line,public int $column){
	}
	public function isPlain() : bool {
		return array_all($this->parameters,fn(Parameter $parameter) : bool => $parameter->isPlain());
	}
	public function space() : ? string {
		$position = strpos($this->name,chr(46));
		return $position === false ? null : substr($this->name,0,$position);
	}
}

?>