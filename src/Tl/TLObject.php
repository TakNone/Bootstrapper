<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Tl;

use Tak\Liveproto\Utils\Binary;

use Tak\Liveproto\Utils\Instance;

final class TLObject extends Instance {
	public function __construct(array $dictionary = array(),protected ? Descriptor $tl = null,protected bool $dense = false){
		$this->sdtClass = $dictionary;
	}
	public function &__get(string $name) : mixed {
		if(isset($this->sdtClass[$name]) === false):
			$this->sdtClass[$name] = $this->absent($name);
		endif;
		return $this->sdtClass[$name];
	}
	public function __isset(string $name) : bool {
		return isset($this->sdtClass[$name]) or $this->absent($name) === false;
	}
	public function &offsetGet(mixed $offset) : mixed {
		if(isset($this->sdtClass[$offset]) === false):
			$this->sdtClass[$offset] = $this->absent($offset);
		endif;
		return $this->sdtClass[$offset];
	}
	public function offsetExists(mixed $offset) : bool {
		return isset($this->sdtClass[$offset]) or $this->absent($offset) === false;
	}
	protected function fields() : array {
		return $this->dense ? array_replace($this->tl->defaults,$this->sdtClass) : $this->sdtClass;
	}
	private function absent(mixed $name) : ? bool {
		return ($this->dense and array_key_exists($name,$this->sdtClass) === false) ? ($this->tl->defaults[$name] ?? null) : null;
	}
	public function with(array $dictionary) : static {
		return new self($dictionary,$this->tl);
	}
	public function request(mixed ...$arguments) : Binary {
		return new Binary(true)->write(Encoder::encode($this->getDescriptor(),$arguments));
	}
	public function response(Binary $reader) : object {
		$tl = $this->getDescriptor();
		return $tl->function ? new self(array('result'=>$reader->readObject()),$tl) : $reader->readFields($tl);
	}
	public function read() : string {
		return Encoder::encode($this->getDescriptor(),$this->sdtClass);
	}
	public function write(Binary $writer) : Binary {
		return $writer->write($this->read());
	}
	public function getDescriptor() : Descriptor {
		return $this->tl ?? throw new \LogicException('The object is not bound to any constructor !');
	}
	public function getClass() : string {
		return is_null($this->tl) ? strval(null) : $this->tl->name;
	}
	public function getType() : string {
		return $this->getDescriptor()->type;
	}
	public function clone(string | object $object,bool $deep = false) : object {
		if($deep and $object instanceof self):
			return $object->request(...array_intersect_key($this->fields(),$object->getDescriptor()->defaults))->readObject();
		else:
			return parent::clone($object);
		endif;
	}
	public function __serialize() : array {
		return array('tl'=>$this->tl?->name,'function'=>$this->tl?->function,'dense'=>$this->dense,'sdtClass'=>$this->sdtClass);
	}
	public function __unserialize(array $data) : void {
		$this->sdtClass = $data['sdtClass'] ?? array();
		$this->tl = is_null($data['tl'] ?? null) ? null : ($data['function'] ? Schema::method($data['tl']) : Schema::constructor($data['tl']));
		$this->dense = boolval(is_null($this->tl) === false and ($data['dense'] ?? false));
	}
	static public function __set_state(array $arrays) : object {
		return new self($arrays['sdtClass'],$arrays['tl'] ?? null,boolval(isset($arrays['tl']) and ($arrays['dense'] ?? false)));
	}
}

?>