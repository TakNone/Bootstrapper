<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tl;

final class Descriptor {
	public private(set) array $defaults {
		get {
			if(isset($this->defaults) === false):
				$this->defaults = array();
				foreach($this->fields as list($opcode,$name)):
					if($opcode !== Opcode::FLAGS):
						$this->defaults[$name] = $opcode === Opcode::TRUE ? false : null;
					endif;
				endforeach;
			endif;
			return $this->defaults;
		}
	}
	public int $id {
		get => unpack('V',$this->header)[true];
	}
	public int $layer {
		get => Schema::describe($this->origin)['layer'];
	}
	public string $predicate {
		get => Schema::describe($this->origin)['predicate'];
	}
	public string $type {
		get => Schema::describe($this->origin)['type'];
	}
	public array $order {
		get {
			$required = array();
			$optional = array();
			foreach($this->fields as list($opcode,$name,$slot,$mask)):
				if($opcode !== Opcode::FLAGS):
					if($mask === 0):
						$required []= $name;
					else:
						$optional []= $name;
					endif;
				endif;
			endforeach;
			return array_merge($required,$optional);
		}
	}
	public array $params {
		get => Schema::params($this->origin,$this->fields);
	}

	public function __construct(public readonly string $name,public readonly bool $function,public readonly string $header,public readonly array $fields,public readonly ? array $result,private readonly int $origin){
	}
	public function create(array $dictionary = array()) : TLObject {
		return new TLObject($dictionary,$this);
	}
	public function __debugInfo() : array {
		return array('id'=>$this->id,'name'=>$this->name,'type'=>$this->type,'function'=>$this->function,'params'=>$this->params);
	}
	static public function __set_state(array $properties) : object {
		return $properties['function'] ? Schema::method($properties['name']) : Schema::constructor($properties['name']);
	}
}

?>