<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Compiler;

final readonly class Program {
	public function __construct(public array $combinators,public array $sources){
	}
}

?>