<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Compiler;

use Tak\Liveproto\Tl\Schema;

use Tak\Liveproto\Tl\Opcode;

final class Emitter {
	private string $body;
	private array $strings = array();
	private array $fields = array();

	static public function emit(Program $program,string $fingerprint) : string {
		return new self()->assemble($program,$fingerprint);
	}
	public function assemble(Program $program,string $fingerprint) : string {
		$this->body = strval(null);
		$this->strings = array();
		$this->fields = array();
		foreach($this->collect($program) as $string):
			$this->strings[$string] = $this->position();
			$this->body .= pack('v',strlen($string)).$string;
		endforeach;
		foreach($program->combinators as $combinator):
			foreach($combinator->fields as $field):
				$entry = $this->field($field);
				if(array_key_exists($entry,$this->fields) === false):
					$this->fields[$entry] = $this->position();
					$this->body .= $entry;
				endif;
			endforeach;
		endforeach;
		$ids = array();
		$methods = array();
		$constructors = array();
		foreach($program->combinators as $combinator):
			$offset = $this->position();
			$this->body .= $this->record($combinator);
			$ids[$combinator->id] ??= $offset;
			if($combinator->function):
				$methods[strtolower($combinator->name)] = $offset;
			else:
				$constructors[strtolower($combinator->name)] = $offset;
			endif;
		endforeach;
		ksort($ids,SORT_NUMERIC);
		$sections = array();
		$sections []= implode(array_map(fn(array $source) : string => pack('VV',$this->strings[$source[false]],$source[true]),$program->sources));
		$sections []= implode(array_map(fn(int $id,int $offset) : string => pack('VV',$id,$offset),array_keys($ids),$ids));
		$sections []= $this->names($methods);
		$sections []= $this->names($constructors);
		$offsets = array();
		foreach($sections as $section):
			$offsets []= $this->position();
			$this->body .= $section;
		endforeach;
		$counts = pack('V4',count($program->sources),count($ids),count($methods),count($constructors));
		return Schema::MAGIC.pack('VVV',Schema::VERSION,crc32($this->body),$this->position()).$fingerprint.$counts.pack('V4',...$offsets).$this->body;
	}
	private function position() : int {
		return Schema::HEADER + strlen($this->body);
	}
	private function collect(Program $program) : array {
		$strings = array();
		foreach($program->sources as $source):
			$strings[$source[false]] = true;
		endforeach;
		foreach($program->combinators as $combinator):
			$strings[$combinator->name] = true;
			$strings[$combinator->predicate] = true;
			$strings[$combinator->type] = true;
			foreach($combinator->fields as $field):
				$strings[$field->name] = true;
				$strings[$field->text] = true;
			endforeach;
		endforeach;
		ksort($strings,SORT_STRING);
		$strings = array_map(strval(...),array_keys($strings));
		max(array_map(strlen(...),$strings)) <= 0xffff || throw new \OverflowException('The schema has a name that is too long to be compiled');
		return $strings;
	}
	private function field(Field $field) : string {
		return pack('VVCC',$this->strings[$field->name],$this->strings[$field->text],$field->slot ?? 0xff,intval($field->bit)).$this->code($field->code);
	}
	private function record(Combinator $combinator) : string {
		count($combinator->fields) <= 0xff || throw new \OverflowException('The combinator '.$combinator->name.' has too many parameters to be compiled');
		$result = is_null($combinator->result) ? strval(null) : $this->code($combinator->result);
		$record = pack('VCCvVVVC',$combinator->id,intval($combinator->function),count($combinator->fields),$combinator->layer,$this->strings[$combinator->name],$this->strings[$combinator->predicate],$this->strings[$combinator->type],strlen($result)).$result;
		foreach($combinator->fields as $field):
			$record .= pack('V',$this->fields[$this->field($field)]);
		endforeach;
		return $record;
	}
	private function code(array $code) : string {
		list($opcode,$argument) = $code;
		return match($opcode){
			Opcode::FLAGS => pack('CC',$opcode,$argument),
			Opcode::VECTOR , Opcode::BAREVECTOR => chr($opcode).$this->code($argument),
			Opcode::BARE => pack('CV',$opcode,$argument),
			default => chr($opcode)
		};
	}
	private function names(array $names) : string {
		$entries = array();
		foreach($names as $name => $offset):
			$entries []= array(crc32(strval($name)),strval($name),$offset);
		endforeach;
		usort($entries,fn(array $a,array $b) : int => array($a[0],$a[1]) <=> array($b[0],$b[1]));
		return implode(array_map(fn(array $entry) : string => pack('VV',$entry[0],$entry[2]),$entries));
	}
}

?>