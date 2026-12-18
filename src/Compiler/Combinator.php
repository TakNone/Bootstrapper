<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Compiler;

use Tak\Liveproto\Compiler\Ast\Declaration;

final class Combinator {
	public array $fields = array();
	public ? array $result = null;

	public function __construct(public readonly int $id,public readonly string $name,public readonly string $predicate,public readonly string $type,public readonly bool $function,public readonly int $layer,public readonly string $source,public readonly Declaration $declaration){
	}
	static public function alias(string $predicate,bool $function) : string {
		$split = explode(chr(46),$predicate,2);
		$name = lcfirst(str_replace(chr(95),strval(null),ucwords(array_pop($split),chr(95))));
		if($function === false and in_array($name,array('true','vector','error','null'),true)):
			$name .= 'Object';
		endif;
		$split []= $name;
		return implode(chr(46),array_map(lcfirst(...),$split));
	}
}

?>