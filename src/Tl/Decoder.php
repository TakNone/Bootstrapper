<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tl;

abstract class Decoder {
	private const array PADDING = array(0,3,2,1);
	private const array SIZES = array(Opcode::INT128=>16,Opcode::INT256=>32,Opcode::INT512=>64);

	static public function object(string $data,int & $offset) : mixed {
		$id = unpack('V',$data,$offset)[true];
		$offset += 4;
		return match($id){
			0x997275b5 , 0x3fedd339 => true,
			0xbc799737 => false,
			0x1cb5c415 => self::vector(array(Opcode::OBJECT,null),$data,$offset),
			default => self::fields(Schema::id($id),$data,$offset)
		};
	}
	static public function fields(Descriptor $tl,string $data,int & $offset) : TLObject {
		$result = array();
		$flags = array();
		foreach($tl->fields as list($opcode,$name,$slot,$mask,$argument)):
			if($mask !== 0 and ($flags[$slot] & $mask) === 0):
				continue;
			endif;
			switch($opcode):
				case Opcode::FLAGS:
					$flags[$argument] = unpack('V',$data,$offset)[true];
					$offset += 4;
					break;
				case Opcode::INT:
					$result[$name] = unpack('V',$data,$offset)[true];
					$offset += 4;
					break;
				case Opcode::LONG:
					$result[$name] = unpack('P',$data,$offset)[true];
					$offset += 8;
					break;
				case Opcode::BYTES:
					$length = ord($data[$offset]);
					if($length === 0xfe):
						$length = unpack('V',$data,$offset)[true] >> 8;
						$result[$name] = substr($data,$offset + 4,$length);
						$offset += 4 + $length + self::PADDING[$length & 3];
					else:
						$result[$name] = substr($data,$offset + 1,$length);
						$offset += 1 + $length + self::PADDING[($length + 1) & 3];
					endif;
					break;
				case Opcode::TRUE:
					$result[$name] = true;
					break;
				case Opcode::BOOL:
					$result[$name] = unpack('V',$data,$offset)[true] !== 0xbc799737;
					$offset += 4;
					break;
				case Opcode::OBJECT:
					$result[$name] = self::object($data,$offset);
					break;
				default:
					$result[$name] = self::value($opcode,$argument,$data,$offset);
			endswitch;
		endforeach;
		$offset <= strlen($data) || throw new \RuntimeException('Unexpected end of data while reading '.$tl->name);
		return new TLObject($result,$tl,true);
	}
	static public function result(Descriptor $tl,string $data,int & $offset) : mixed {
		list($opcode,$argument) = $tl->result ?? array(Opcode::OBJECT,null);
		$result = self::value($opcode,$argument,$data,$offset);
		$offset <= strlen($data) || throw new \RuntimeException('Unexpected end of data while reading the result of '.$tl->name);
		return $result;
	}
	static private function value(int $opcode,mixed $argument,string $data,int & $offset) : mixed {
		switch($opcode):
			case Opcode::INT:
				$offset += 4;
				return unpack('V',$data,$offset - 4)[true];
			case Opcode::LONG:
				$offset += 8;
				return unpack('P',$data,$offset - 8)[true];
			case Opcode::DOUBLE:
				$offset += 8;
				return unpack('e',$data,$offset - 8)[true];
			case Opcode::INT128:
			case Opcode::INT256:
			case Opcode::INT512:
				$size = self::SIZES[$opcode];
				$offset += $size;
				return strval(gmp_import(substr($data,$offset - $size,$size),$size));
			case Opcode::BYTES:
				$length = ord($data[$offset]);
				if($length === 0xfe):
					$length = unpack('V',$data,$offset)[true] >> 8;
					$offset += 4 + $length + self::PADDING[$length & 3];
					return substr($data,$offset - $length - self::PADDING[$length & 3],$length);
				else:
					$offset += 1 + $length + self::PADDING[($length + 1) & 3];
					return substr($data,$offset - $length - self::PADDING[($length + 1) & 3],$length);
				endif;
			case Opcode::BOOL:
				$offset += 4;
				return unpack('V',$data,$offset - 4)[true] !== 0xbc799737;
			case Opcode::OBJECT:
				return self::object($data,$offset);
			case Opcode::VECTOR:
				$id = unpack('V',$data,$offset)[true];
				$offset += 4;
				$id === 0x1cb5c415 || throw new \RuntimeException('The constructor id of the vector is wrong : '.dechex(intval($id)));
				return self::vector($argument,$data,$offset);
			case Opcode::BAREVECTOR:
				return self::vector($argument,$data,$offset);
			case Opcode::BARE:
				return self::fields(Schema::id($argument),$data,$offset);
			default:
				throw new \LogicException('Unknown field operation '.$opcode);
		endswitch;
	}
	static private function vector(array $code,string $data,int & $offset) : array {
		list($opcode,$argument) = $code;
		$count = unpack('V',$data,$offset)[true];
		$offset += 4;
		if($count === 0):
			return array();
		endif;
		($opcode === Opcode::BARE or $count <= strlen($data) - $offset) || throw new \RuntimeException('The vector claims '.$count.' items but only '.max(0,strlen($data) - $offset).' bytes are left');
		switch($opcode):
			case Opcode::INT:
				$offset += $count << 2;
				$offset <= strlen($data) || throw new \RuntimeException('Unexpected end of data while reading a vector of '.$count.' items');
				return array_values(unpack('V'.$count,$data,$offset - ($count << 2)));
			case Opcode::LONG:
				$offset += $count << 3;
				$offset <= strlen($data) || throw new \RuntimeException('Unexpected end of data while reading a vector of '.$count.' items');
				return array_values(unpack('P'.$count,$data,$offset - ($count << 3)));
			case Opcode::DOUBLE:
				$offset += $count << 3;
				$offset <= strlen($data) || throw new \RuntimeException('Unexpected end of data while reading a vector of '.$count.' items');
				return array_values(unpack('e'.$count,$data,$offset - ($count << 3)));
			case Opcode::OBJECT:
				$vector = array();
				for($i = 0;$i < $count;$i++):
					$vector []= self::object($data,$offset);
				endfor;
				return $vector;
			default:
				$vector = array();
				for($i = 0;$i < $count;$i++):
					$vector []= self::value($opcode,$argument,$data,$offset);
				endfor;
				return $vector;
		endswitch;
	}
}

?>