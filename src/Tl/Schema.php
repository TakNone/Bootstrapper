<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tl;

use Tak\Liveproto\Compiler\Compiler;

abstract class Schema {
	public const string MAGIC = 'LPTL';
	public const int VERSION = 2;
	public const int HEADER = 80;

	static private ? string $blob = null;
	static private array $header = array();
	static private array $ids = array();
	static private array $methods = array();
	static private array $constructors = array();
	static private array $records = array();
	static private array $aged = array();
	static private array $fields = array();
	static private array $codes = array();
	static private array $layers = array();

	static public function path() : string {
		return __DIR__.DIRECTORY_SEPARATOR.'schema.bin';
	}
	static public function header(string $blob,? int $size = null) : ? array {
		if(strlen($blob) < self::HEADER or str_starts_with($blob,self::MAGIC) === false):
			return null;
		endif;
		$header = unpack('Vversion/Vchecksum/Vsize/a32fingerprint/Vsources/Vids/Vmethods/Vconstructors/V4offset',$blob,strlen(self::MAGIC));
		return ($header['version'] === self::VERSION and $header['size'] === ($size ?? strlen($blob))) ? $header : null;
	}
	static public function load(? string $path = null) : void {
		$blob = strval(@file_get_contents($path ?? self::path()));
		$header = self::header($blob);
		if(is_null($header) and is_null($path)):
			Compiler::build();
			$blob = strval(@file_get_contents(self::path()));
			$header = self::header($blob);
		endif;
		if(is_null($header) or crc32(substr($blob,self::HEADER)) !== $header['checksum']):
			throw new \RuntimeException('Please run composer dump-autoload again because the compiled schema is missing or damaged !');
		endif;
		self::$blob = $blob;
		self::$header = $header;
		self::$ids = array();
		self::$methods = array();
		self::$constructors = array();
		self::$records = array();
		self::$aged = array();
		self::$fields = array();
		self::$layers = array();
	}
	static public function layer(bool $secret = false) : int {
		return self::layers()[$secret ? 'secret.tl' : 'api.tl'] ?? throw new \Exception('The desired layer was not found !');
	}
	static public function id(int $id) : Descriptor {
		return self::$ids[$id] ?? self::find($id) ?? throw new \Exception('Constructor '.dechex($id & 0xffffffff).' not found ( layer : '.(self::layers()['api.tl'] ?? 0).' ) !');
	}
	static public function find(int $id) : ? Descriptor {
		$id &= 0xffffffff;
		if(array_key_exists($id,self::$ids) === false):
			self::$blob ?? self::load();
			$low = 0;
			$high = self::$header['ids'] - 1;
			while($low <= $high):
				$middle = ($low + $high) >> 1;
				$entry = unpack('V',self::$blob,self::$header['offset2'] + ($middle << 3))[true];
				if($entry === $id):
					return self::$ids[$id] = self::record(unpack('V',self::$blob,self::$header['offset2'] + ($middle << 3) + 4)[true]);
				elseif($entry < $id):
					$low = $middle + 1;
				else:
					$high = $middle - 1;
				endif;
			endwhile;
			return null;
		endif;
		return self::$ids[$id];
	}
	static public function method(string $name) : ? Descriptor {
		return array_key_exists($name,self::$methods) ? self::$methods[$name] : self::$methods[$name] = self::search($name,'methods','offset3');
	}
	static public function constructor(string $name) : ? Descriptor {
		return array_key_exists($name,self::$constructors) ? self::$constructors[$name] : self::$constructors[$name] = self::search($name,'constructors','offset4');
	}
	static public function create(string $name,array $dictionary = array()) : TLObject {
		return (self::constructor($name) ?? throw new \Exception('The constructor '.$name.' not found !'))->create($dictionary);
	}
	static public function all() : \Generator {
		self::$blob ?? self::load();
		foreach(array('methods'=>'offset3','constructors'=>'offset4') as $count => $base):
			$offsets = array();
			for($i = 0;$i < self::$header[$count];$i++):
				$offsets []= unpack('V',self::$blob,self::$header[$base] + ($i << 3) + 4)[true];
			endfor;
			sort($offsets);
			foreach($offsets as $offset):
				yield self::record($offset);
			endforeach;
		endforeach;
	}
	static public function sweep() : int {
		$dropped = count(array_diff_key(self::$aged,self::$records));
		self::$aged = self::$records;
		self::$ids = array();
		self::$methods = array();
		self::$constructors = array();
		self::$records = array();
		self::$fields = array();
		foreach(self::$aged as $tl):
			foreach($tl->fields as $field):
				self::$fields[$field[5]] = $field;
			endforeach;
		endforeach;
		return $dropped;
	}
	static public function loaded() : int {
		return count(self::$records + self::$aged);
	}
	static public function describe(int $origin) : array {
		$head = self::head(self::offset($origin));
		return array('layer'=>$head['layer'],'predicate'=>self::string($head['predicate']),'type'=>self::string($head['type']));
	}
	static public function params(int $origin,array $fields) : array {
		self::offset($origin);
		$params = array();
		foreach($fields as $field):
			$params[$field[true]] = self::string(unpack('V',self::$blob,$field[5] + 4)[true]);
		endforeach;
		return $params;
	}
	static private function offset(int $origin) : int {
		(($origin >> 32) & 0xffffffff) === (self::$header['checksum'] ?? null) || throw new \LogicException('The schema of this descriptor is no longer loaded !');
		return $origin & 0xffffffff;
	}
	static private function head(int $offset) : array {
		return unpack('Vid/Cfunction/Ccount/vlayer/Vname/Vpredicate/Vtype/Cresult',self::$blob,$offset);
	}
	static private function string(int $position) : string {
		return substr(self::$blob,$position + 2,unpack('v',self::$blob,$position)[true]);
	}
	static private function layers() : array {
		self::$blob ?? self::load();
		if(empty(self::$layers)):
			for($i = 0;$i < self::$header['sources'];$i++):
				$source = unpack('Vname/Vlayer',self::$blob,self::$header['offset1'] + ($i << 3));
				self::$layers[self::string($source['name'])] = $source['layer'];
			endfor;
		endif;
		return self::$layers;
	}
	static private function search(string $name,string $section,string $offset) : ? Descriptor {
		self::$blob ?? self::load();
		$count = self::$header[$section];
		$base = self::$header[$offset];
		$key = strtolower($name);
		$hash = crc32($key);
		$low = 0;
		$high = $count;
		while($low < $high):
			$middle = ($low + $high) >> 1;
			if(unpack('V',self::$blob,$base + ($middle << 3))[true] < $hash):
				$low = $middle + 1;
			else:
				$high = $middle;
			endif;
		endwhile;
		for($i = $low;$i < $count;$i++):
			$entry = unpack('Vhash/Voffset',self::$blob,$base + ($i << 3));
			if($entry['hash'] !== $hash):
				break;
			endif;
			if(strtolower(self::string(self::head($entry['offset'])['name'])) === $key):
				return self::record($entry['offset']);
			endif;
		endfor;
		return null;
	}
	static private function record(int $offset) : Descriptor {
		return self::$records[$offset] ??= self::$aged[$offset] ?? self::decode($offset);
	}
	static private function decode(int $offset) : Descriptor {
		$head = self::head($offset);
		$position = $offset + 21;
		$result = $head['result'] > 0 ? self::code($position) : null;
		$fields = array();
		for($i = 0;$i < $head['count'];$i++):
			$field = unpack('V',self::$blob,$position + ($i << 2))[true];
			$fields []= self::$fields[$field] ??= self::field($field);
		endfor;
		return new Descriptor(self::string($head['name']),boolval($head['function']),substr(self::$blob,$offset,4),$fields,$result,(self::$header['checksum'] << 32) | $offset);
	}
	static private function field(int $offset) : array {
		$field = unpack('Vname/Vtext/Cslot/Cbit',self::$blob,$offset);
		$position = $offset + 10;
		list($opcode,$argument) = self::code($position);
		return array($opcode,self::string($field['name']),$field['slot'],$field['slot'] === 0xff ? 0 : 1 << $field['bit'],$argument,$offset);
	}
	static private function code(int & $position) : array {
		$opcode = ord(self::$blob[$position++]);
		switch($opcode):
			case Opcode::FLAGS:
				return array($opcode,ord(self::$blob[$position++]));
			case Opcode::VECTOR:
			case Opcode::BAREVECTOR:
				return array($opcode,self::code($position));
			case Opcode::BARE:
				$position += 4;
				return array($opcode,unpack('V',self::$blob,$position - 4)[true]);
			default:
				return self::$codes[$opcode] ??= array($opcode,null);
		endswitch;
	}
}

?>