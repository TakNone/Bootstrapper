<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Compiler;

final class SyntaxError extends \Exception {
	public function __construct(string $message,public readonly string $source,public readonly int $row,public readonly int $column,public readonly string $excerpt = ''){
		parent::__construct($message.' in '.$source.' on line '.$row.' , column '.$column.(empty($excerpt) ? strval(null) : chr(10).$excerpt));
	}
}

?>