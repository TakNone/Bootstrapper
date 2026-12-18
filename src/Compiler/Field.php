<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Compiler;

final readonly class Field {
	public function __construct(public string $name,public string $text,public array $code,public ? int $slot = null,public ? int $bit = null){
	}
}

?>