<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Compiler;

use Tak\Liveproto\Compiler\Ast\Document;

use Tak\Liveproto\Compiler\Ast\Declaration;

use Tak\Liveproto\Compiler\Ast\Parameter;

use Tak\Liveproto\Compiler\Ast\Type;

use Tak\Liveproto\Tl\Opcode;

final class Analyzer {
	private array $problems = array();
	private array $types = array();
	private array $constructors = array();
	private array $natives = array();

	static public function check(Document ...$documents) : Program {
		return new self()->analyze(...$documents);
	}
	static public function crc(Declaration $declaration) : int {
		$signature = $declaration->name;
		foreach($declaration->variables as $name => $type):
			$signature .= chr(32).$name.chr(58).self::canonical($type);
		endforeach;
		foreach($declaration->parameters as $parameter):
			if($parameter->isPlain()):
				if(is_null($parameter->flag)):
					$signature .= chr(32).$parameter->name.chr(58).self::canonical($parameter->type);
				elseif($parameter->type->name !== 'true'):
					$signature .= chr(32).$parameter->name.chr(58).$parameter->flag.chr(46).$parameter->bit.chr(63).self::canonical($parameter->type);
				endif;
			else:
				$signature .= chr(32).$parameter->text;
			endif;
		endforeach;
		return crc32($signature.' = '.self::canonical($declaration->result));
	}
	static private function canonical(Type $type) : string {
		$text = ($type->bang ? chr(33) : strval(null)).($type->bare ? chr(37) : strval(null)).($type->name === 'bytes' ? 'string' : $type->name);
		foreach($type->arguments as $argument):
			$text .= chr(32).self::canonical($argument);
		endforeach;
		return $text;
	}
	public function analyze(Document ...$documents) : Program {
		$combinators = array();
		$sources = array();
		foreach($documents as $document):
			$sources []= array($document->source,intval($document->layer));
			$seen = array();
			foreach($document->declarations as $declaration):
				if($declaration->isPlain()):
					$combinators []= $this->declare($document,$declaration,$seen);
				else:
					$this->native($document,$declaration);
				endif;
			endforeach;
		endforeach;
		foreach($combinators as $combinator):
			$this->resolve($combinator);
		endforeach;
		if(empty($this->problems) === false):
			throw new SemanticError($this->problems);
		endif;
		return new Program($combinators,$sources);
	}
	private function declare(Document $document,Declaration $declaration,array & $seen) : Combinator {
		$kind = $declaration->function ? 'function' : 'constructor';
		$alias = Combinator::alias($declaration->name,$declaration->function);
		$id = $declaration->id ?? self::crc($declaration);
		$combinator = new Combinator($id,$alias,$declaration->name,$declaration->result->text,$declaration->function,intval($declaration->layer),$document->source,$declaration);
		foreach($declaration->variables as $name => $type):
			if($type->name !== 'Type' or empty($type->arguments) === false):
				$this->problem('Type variable '.$this->quote($name).' of '.$this->quote($declaration->name).' must be declared as '.$this->quote($name.':Type'),$document->source,$type->line,$type->column);
			endif;
		endforeach;
		$key = $kind.chr(32).$combinator->layer.chr(32).strtolower($alias);
		if(array_key_exists($key,$seen)):
			$this->problem('Duplicate '.$kind.chr(32).$this->quote($declaration->name).' , first declared on line '.$seen[$key]->declaration->line,$document->source,$declaration->line,$declaration->column);
		else:
			$seen[$key] = $combinator;
		endif;
		if(array_key_exists($id,$seen)):
			$this->problem('Duplicate constructor id '.$this->quote(chr(35).dechex($id)).' for '.$this->quote($declaration->name).' , already used by '.$this->quote($seen[$id]->predicate).' on line '.$seen[$id]->declaration->line,$document->source,$declaration->line,$declaration->column);
		else:
			$seen[$id] = $combinator;
		endif;
		if($declaration->function === false):
			$result = $declaration->result;
			if(array_key_exists($result->name,$declaration->variables) or $result->isBare() or empty($result->arguments) === false):
				$this->problem('Constructor '.$this->quote($declaration->name).' must result in a boxed type , '.$this->quote($result->text).' given',$document->source,$result->line,$result->column);
			else:
				$this->types[$document->source][$result->name] []= $combinator;
				$this->constructors[$document->source][$declaration->name] = $combinator;
			endif;
		endif;
		return $combinator;
	}
	private function native(Document $document,Declaration $declaration) : void {
		if(array_all($declaration->parameters,fn(Parameter $parameter) : bool => is_null($parameter->name))):
			$this->natives[$declaration->name] = true;
			$this->natives[$declaration->result->name] = true;
		else:
			$this->problem('Malformed declaration '.$this->quote($declaration->name).' , named and anonymous parameters can not be mixed',$document->source,$declaration->line,$declaration->column);
		endif;
	}
	private function resolve(Combinator $combinator) : void {
		$declaration = $combinator->declaration;
		$slots = array();
		$names = array();
		foreach($declaration->parameters as $parameter):
			if(array_key_exists($parameter->name,$names)):
				$this->problem('Duplicate parameter '.$this->quote($parameter->name).' in '.$this->quote($declaration->name),$combinator->source,$parameter->line,$parameter->column);
				continue;
			endif;
			$names[$parameter->name] = true;
			if($parameter->type->isNat()):
				if(is_null($parameter->flag) === false):
					$this->problem('Flags field '.$this->quote($parameter->name).' of '.$this->quote($declaration->name).' can not be conditional',$combinator->source,$parameter->line,$parameter->column);
				endif;
				$slots[$parameter->name] = count($slots);
				$combinator->fields []= new Field($parameter->name,$parameter->text,array(Opcode::FLAGS,$slots[$parameter->name]));
				continue;
			endif;
			$slot = null;
			if(is_null($parameter->flag) === false):
				if(array_key_exists($parameter->flag,$slots)):
					$slot = $slots[$parameter->flag];
				elseif(array_key_exists($parameter->flag,$names) or array_any($declaration->parameters,fn(Parameter $other) : bool => $other->name === $parameter->flag)):
					$this->problem('Parameter '.$this->quote($parameter->name).' of '.$this->quote($declaration->name).' refers to '.$this->quote($parameter->flag).' which is not a flags field declared before it',$combinator->source,$parameter->line,$parameter->column);
				else:
					$this->problem('Parameter '.$this->quote($parameter->name).' of '.$this->quote($declaration->name).' refers to undefined flags field '.$this->quote($parameter->flag),$combinator->source,$parameter->line,$parameter->column);
				endif;
				if($parameter->bit > 31):
					$this->problem('Flag bit '.$parameter->bit.' of parameter '.$this->quote($parameter->name).' in '.$this->quote($declaration->name).' is out of range , expected 0 to 31',$combinator->source,$parameter->line,$parameter->column);
				endif;
			endif;
			$code = $this->type($parameter->type,$combinator);
			if($code[false] === Opcode::TRUE and is_null($slot)):
				$this->problem('Parameter '.$this->quote($parameter->name).' of '.$this->quote($declaration->name).' has type '.$this->quote('true').' which must be conditional',$combinator->source,$parameter->line,$parameter->column);
			endif;
			$combinator->fields []= new Field($parameter->name,$parameter->text,$code,$slot,$parameter->bit);
		endforeach;
		if($declaration->function):
			$combinator->result = $this->type($declaration->result,$combinator);
		endif;
		if(count($combinator->fields) > 0xff):
			$this->problem('Declaration '.$this->quote($declaration->name).' has too many parameters',$combinator->source,$declaration->line,$declaration->column);
		endif;
	}
	private function type(Type $type,Combinator $combinator) : array {
		$declaration = $combinator->declaration;
		$name = $type->name;
		if($type->isNat()):
			$this->problem('Type '.$this->quote($name).' can only be used as a parameter type',$combinator->source,$type->line,$type->column);
		elseif(array_key_exists($name,$declaration->variables)):
			if(empty($type->arguments) === false):
				$this->problem('Type variable '.$this->quote($name).' does not accept arguments',$combinator->source,$type->line,$type->column);
			endif;
		elseif($type->bang):
			$this->problem('Modifier '.$this->quote(chr(33)).' can only be applied to a type variable , '.$this->quote($name).' is not declared in '.$this->quote($declaration->name),$combinator->source,$type->line,$type->column);
		elseif($name === 'Vector' or $name === 'vector'):
			if(count($type->arguments) === 1):
				return array($type->isBare() ? Opcode::BAREVECTOR : Opcode::VECTOR,$this->type(current($type->arguments),$combinator));
			else:
				$this->problem('Type '.$this->quote($name).' expects exactly one argument , '.count($type->arguments).' given',$combinator->source,$type->line,$type->column);
			endif;
		elseif(empty($type->arguments) === false):
			$this->problem('Type '.$this->quote($name).' does not accept arguments',$combinator->source,$type->line,$type->column);
		elseif(array_key_exists($name,Opcode::PRIMITIVES)):
			return array(Opcode::PRIMITIVES[$name],null);
		elseif($type->isBare() === false):
			if(is_null($this->lookup($this->types,$name,$combinator))):
				$this->problem((array_key_exists($name,$this->natives) ? 'Builtin type '.$this->quote($name).' can not be used boxed' : 'Unresolved type '.$this->quote($name)).' in '.$this->quote($declaration->name),$combinator->source,$type->line,$type->column);
			endif;
		elseif($type->bare and is_array($found = $this->lookup($this->types,$name,$combinator))):
			if(count($found) === 1):
				return array(Opcode::BARE,current($found)->id);
			else:
				$this->problem('Type '.$this->quote($name).' has '.count($found).' constructors and can not be used bare in '.$this->quote($declaration->name),$combinator->source,$type->line,$type->column);
			endif;
		elseif($found = $this->lookup($this->constructors,$name,$combinator)):
			return array(Opcode::BARE,$found->id);
		else:
			$this->problem((array_key_exists($name,$this->natives) ? 'Builtin '.$this->quote($name).' can not be used as a bare type' : 'Unresolved bare type '.$this->quote($type->text)).' in '.$this->quote($declaration->name),$combinator->source,$type->line,$type->column);
		endif;
		return array(Opcode::OBJECT,null);
	}
	private function lookup(array $table,string $name,Combinator $combinator) : mixed {
		$space = $combinator->declaration->space();
		$names = (is_null($space) or str_contains($name,chr(46))) ? array($name) : array($name,$space.chr(46).$name);
		foreach($names as $candidate):
			if(isset($table[$combinator->source][$candidate])):
				return $table[$combinator->source][$candidate];
			endif;
		endforeach;
		foreach($names as $candidate):
			foreach($table as $entries):
				if(isset($entries[$candidate])):
					return $entries[$candidate];
				endif;
			endforeach;
		endforeach;
		return null;
	}
	private function quote(string $text) : string {
		return chr(96).$text.chr(96);
	}
	private function problem(string $message,string $source,int $line,int $column) : void {
		$this->problems []= $message.' in '.$source.' on line '.$line.' , column '.$column;
	}
}

?>