<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Compiler;

final class SemanticError extends \Exception {
	public function __construct(public readonly array $problems){
		parent::__construct(implode(chr(10),$problems));
	}
}

?>