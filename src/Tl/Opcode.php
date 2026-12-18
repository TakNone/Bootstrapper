<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tl;

abstract class Opcode {
	public const int FLAGS = 0;
	public const int INT = 1;
	public const int LONG = 2;
	public const int DOUBLE = 3;
	public const int INT128 = 4;
	public const int INT256 = 5;
	public const int INT512 = 6;
	public const int BYTES = 7;
	public const int BOOL = 8;
	public const int TRUE = 9;
	public const int OBJECT = 10;
	public const int VECTOR = 11;
	public const int BAREVECTOR = 12;
	public const int BARE = 13;

	public const array PRIMITIVES = array(
		'int'=>self::INT,
		'long'=>self::LONG,
		'double'=>self::DOUBLE,
		'int128'=>self::INT128,
		'int256'=>self::INT256,
		'int512'=>self::INT512,
		'string'=>self::BYTES,
		'bytes'=>self::BYTES,
		'Bool'=>self::BOOL,
		'true'=>self::TRUE,
		'Object'=>self::OBJECT
	);
}

?>