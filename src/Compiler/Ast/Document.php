<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Compiler\Ast;

final readonly class Document {
	public function __construct(public string $source,public array $declarations,public ? int $layer){
	}
}

?>