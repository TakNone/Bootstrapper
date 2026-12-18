<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Compiler;

use Tak\Liveproto\Tl\Schema;

abstract class Compiler {
	public const int VERSION = 2;

	static public function sources() : array {
		$folder = dirname(__DIR__).DIRECTORY_SEPARATOR.'Tl'.DIRECTORY_SEPARATOR;
		return array($folder.'api.tl',$folder.'mtproto.tl',$folder.'secret.tl');
	}
	static public function fingerprint(array $contents) : string {
		$context = hash_init('sha256');
		hash_update($context,Schema::MAGIC.pack('vv',Schema::VERSION,self::VERSION));
		foreach($contents as $source => $content):
			hash_update($context,pack('V',strlen(strval($source))).$source.hash('sha256',$content,true));
		endforeach;
		return hash_final($context,true);
	}
	static public function parse(array $contents) : array {
		return array_map(Parser::fromString(...),$contents,array_map(strval(...),array_keys($contents)));
	}
	static public function compile(array $contents) : string {
		return Emitter::emit(Analyzer::check(...self::parse($contents)),self::fingerprint($contents));
	}
	static public function build(? string $output = null,array $sources = array()) : bool {
		$output ??= Schema::path();
		$contents = array();
		foreach(empty($sources) ? self::sources() : $sources as $source):
			$content = @file_get_contents($source);
			$contents[basename($source)] = is_string($content) ? $content : throw new \RuntimeException('Could not read the schema source '.$source);
		endforeach;
		if(is_file($output)):
			$header = Schema::header(strval(@file_get_contents($output,false,null,0,Schema::HEADER)),intval(@filesize($output)));
			if(is_null($header) === false and $header['fingerprint'] === self::fingerprint($contents)):
				return false;
			endif;
		endif;
		$artifact = self::compile($contents);
		$temporary = $output.chr(46).bin2hex(random_bytes(4)).'.tmp';
		try {
			@file_put_contents($temporary,$artifact,LOCK_EX) === strlen($artifact) || throw new \RuntimeException('Could not write the compiled schema to '.$temporary);
			@rename($temporary,$output) || throw new \RuntimeException('Could not move the compiled schema to '.$output);
		} catch(\Throwable $error){
			is_file($temporary) and @unlink($temporary);
			throw $error;
		}
		clearstatcache(true,$output);
		return true;
	}
}

?>