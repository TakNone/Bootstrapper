<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tl;

abstract class Encoder {
	private const string VECTOR = "\x15\xc4\xb5\x1c";
	private const string TRUE = "\xb5\x75\x72\x99";
	private const string FALSE = "\x37\x97\x79\xbc";
	private const string EMPTY = "\x00\x00\x00\x00";
	private const array PADDING = array('',"\x00\x00\x00","\x00\x00","\x00");
	private const array SIZES = array(Opcode::INT128=>16,Opcode::INT256=>32,Opcode::INT512=>64);

	static public function encode(Descriptor $tl,array $arguments) : string {
		if(array_key_exists(0,$arguments)):
			$arguments = self::positional($tl,$arguments);
		endif;
		$data = $tl->header;
		$given = 0;
		$flags = array();
		foreach($tl->fields as list($opcode,$name,$slot,$mask,$argument)):
			if($opcode === Opcode::FLAGS):
				$flags[$argument] = array(strlen($data),0);
				$data .= self::EMPTY;
				continue;
			endif;
			$value = $arguments[$name] ?? null;
			if(is_null($value)):
				$mask === 0 and throw self::missing($tl,$name,$arguments);
				continue;
			endif;
			$given++;
			if($mask !== 0):
				if($opcode === Opcode::TRUE):
					is_bool($value) || throw self::mismatch($tl,$name,'bool',$value);
					$value and $flags[$slot][true] |= $mask;
					continue;
				endif;
				$flags[$slot][true] |= $mask;
			endif;
			switch($opcode):
				case Opcode::INT:
					is_int($value) || throw self::mismatch($tl,$name,'int',$value);
					$data .= pack('V',$value);
					break;
				case Opcode::LONG:
					is_int($value) || throw self::mismatch($tl,$name,'int',$value);
					$data .= pack('P',$value);
					break;
				case Opcode::BYTES:
					is_string($value) || throw self::mismatch($tl,$name,'string',$value);
					$length = strlen($value);
					$data .= $length < 0xfe ? chr($length).$value.self::PADDING[($length + 1) & 3] : chr(0xfe).substr(pack('V',$length),0,3).$value.self::PADDING[$length & 3];
					break;
				case Opcode::BOOL:
					is_bool($value) || throw self::mismatch($tl,$name,'bool',$value);
					$data .= $value ? self::TRUE : self::FALSE;
					break;
				case Opcode::OBJECT:
					is_object($value) || throw self::mismatch($tl,$name,'object',$value);
					$data .= $value->read();
					break;
				case Opcode::VECTOR:
					is_array($value) || throw self::mismatch($tl,$name,'array',$value);
					$data .= self::VECTOR;
					self::vector($tl,$name,$argument,$value,$data);
					break;
				default:
					$data .= self::value($tl,$name,$opcode,$argument,$value);
			endswitch;
		endforeach;
		foreach($flags as list($position,$value)):
			$data = substr_replace($data,pack('V',$value),$position,4);
		endforeach;
		if($given !== count($arguments) and $unknown = array_diff_key($arguments,$tl->defaults)):
			throw new \Error($tl->name.'::request() : Unknown named parameter $'.array_key_first($unknown));
		endif;
		return $data;
	}
	static private function value(Descriptor $tl,string $name,int $opcode,mixed $argument,mixed $value) : string {
		switch($opcode):
			case Opcode::DOUBLE:
				(is_float($value) or is_int($value)) || throw self::mismatch($tl,$name,'float',$value);
				return pack('e',$value);
			case Opcode::INT128:
			case Opcode::INT256:
			case Opcode::INT512:
				(is_int($value) or is_string($value)) || throw self::mismatch($tl,$name,'int | string',$value);
				return gmp_export($value,self::SIZES[$opcode]);
			case Opcode::BYTES:
				is_string($value) || throw self::mismatch($tl,$name,'string',$value);
				$length = strlen($value);
				return $length < 0xfe ? chr($length).$value.self::PADDING[($length + 1) & 3] : chr(0xfe).substr(pack('V',$length),0,3).$value.self::PADDING[$length & 3];
			case Opcode::BOOL:
				is_bool($value) || throw self::mismatch($tl,$name,'bool',$value);
				return $value ? self::TRUE : self::FALSE;
			case Opcode::VECTOR:
				is_array($value) || throw self::mismatch($tl,$name,'array',$value);
				$data = self::VECTOR;
				self::vector($tl,$name,$argument,$value,$data);
				return $data;
			case Opcode::BAREVECTOR:
				is_array($value) || throw self::mismatch($tl,$name,'array',$value);
				$data = strval(null);
				self::vector($tl,$name,$argument,$value,$data);
				return $data;
			case Opcode::BARE:
				is_object($value) || throw self::mismatch($tl,$name,'object',$value);
				$data = $value->read();
				str_starts_with($data,pack('V',$argument)) || throw new \TypeError($tl->name.'::request() : Argument $'.$name.' must be the constructor '.Schema::id($argument)->name);
				return substr($data,4);
			default:
				throw new \LogicException($tl->name.'::request() : Argument $'.$name.' can not be serialized');
		endswitch;
	}
	static private function vector(Descriptor $tl,string $name,array $code,array $values,string & $data) : void {
		list($opcode,$argument) = $code;
		$data .= pack('V',count($values));
		switch($opcode):
			case Opcode::INT:
				$data .= pack('V*',...array_values($values));
				break;
			case Opcode::LONG:
				$data .= pack('P*',...array_values($values));
				break;
			case Opcode::DOUBLE:
				$data .= pack('e*',...array_values($values));
				break;
			case Opcode::OBJECT:
				foreach($values as $value):
					is_object($value) || throw self::mismatch($tl,$name,'object[]',$value);
					$data .= $value->read();
				endforeach;
				break;
			default:
				foreach($values as $value):
					$data .= self::value($tl,$name,$opcode,$argument,$value);
				endforeach;
		endswitch;
	}
	static private function positional(Descriptor $tl,array $arguments) : array {
		$named = array();
		foreach($arguments as $key => $value):
			if(is_int($key)):
				if(array_key_exists($key,$tl->order)):
					$named[$tl->order[$key]] = $value;
				endif;
			elseif(array_key_exists($key,$named)):
				throw new \Error($tl->name.'::request() : Named parameter $'.$key.' overwrites previous argument');
			else:
				$named[$key] = $value;
			endif;
		endforeach;
		return $named;
	}
	static private function missing(Descriptor $tl,string $name,array $arguments) : \TypeError {
		return array_key_exists($name,$arguments) ? self::mismatch($tl,$name,strtok($tl->params[$name],chr(32)),null) : new \ArgumentCountError($tl->name.'::request() : Argument $'.$name.' is required');
	}
	static private function mismatch(Descriptor $tl,string $name,string $expected,mixed $value) : \TypeError {
		return new \TypeError($tl->name.'::request() : Argument $'.$name.' must be of type '.$expected.' , '.get_debug_type($value).' given');
	}
}

?>