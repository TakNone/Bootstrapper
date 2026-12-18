<?php

declare(strict_types = 1);

namespace Tak\Liveproto\Compiler;

use Tak\Liveproto\Compiler\Ast\Document;

use Tak\Liveproto\Compiler\Ast\Declaration;

use Tak\Liveproto\Compiler\Ast\Parameter;

use Tak\Liveproto\Compiler\Ast\Type;

final class Parser {
	private array $buffer = array();
	private ? Token $last = null;
	private bool $function = false;
	private ? int $layer = null;
	private ? int $revision = null;

	public function __construct(private readonly Lexer $lexer){
	}
	static public function fromString(string $content,string $source = 'schema.tl') : Document {
		return new self(new Lexer($content,$source))->parse();
	}
	public function parse() : Document {
		$declarations = array();
		while(true):
			$token = $this->peek();
			if($token->type === TokenType::END):
				break;
			elseif($token->type === TokenType::SECTION):
				$this->function = match($this->take()->value){
					'functions' => true,
					'types' => false,
					default => throw $this->error('Unknown section '.chr(96).$token->value.chr(96).' , expected '.chr(96).'types'.chr(96).' or '.chr(96).'functions'.chr(96),$token)
				};
			elseif($token->type === TokenType::LAYER):
				$this->layer = intval($this->take()->value);
			else:
				$declarations []= $this->declaration();
			endif;
		endwhile;
		return new Document($this->lexer->source,$declarations,$this->revision);
	}
	public function single() : Type {
		$type = $this->type();
		$this->expect(TokenType::END,'end of type');
		return $type;
	}
	public function conditional() : Parameter {
		$parameter = $this->typed(null,$this->peek());
		$this->expect(TokenType::END,'end of type');
		return $parameter;
	}
	private function declaration() : Declaration {
		$first = $this->expect(TokenType::IDENTIFIER,'a declaration name');
		$name = $this->qualified($first);
		$id = $this->peek()->type === TokenType::CONSTRUCTOR ? intval(hexdec($this->take()->value)) : null;
		$variables = array();
		$parameters = array();
		while($this->peek()->type !== TokenType::EQUALS):
			if($this->peek()->type === TokenType::OPENBRACE):
				$variables += $this->variables();
			else:
				$parameters []= $this->parameter();
			endif;
		endwhile;
		$this->take();
		$result = $this->application(TokenType::SEMICOLON);
		$end = $this->expect(TokenType::SEMICOLON,chr(96).chr(59).chr(96));
		return new Declaration($name,$id,$variables,$parameters,$result,$this->function,$this->layer,$this->lexer->slice($first->offset,$end->end() - $first->offset),$first->line,$first->column);
	}
	private function variables() : array {
		$this->take();
		$names = array();
		do {
			$token = $this->expect(TokenType::IDENTIFIER,'a type variable name');
			$names []= $token->value;
		} while($this->peek()->type === TokenType::IDENTIFIER);
		$this->expect(TokenType::COLON,chr(96).chr(58).chr(96));
		$type = $this->type();
		$this->expect(TokenType::CLOSEBRACE,chr(96).chr(125).chr(96));
		return array_fill_keys($names,$type);
	}
	private function parameter() : Parameter {
		$token = $this->peek();
		switch($token->type):
			case TokenType::QUESTION:
				$this->take();
				return new Parameter(null,null,null,null,$token->value,$token->line,$token->column,native : true);
			case TokenType::OPENBRACKET:
				return $this->group(null,null,$token);
			case TokenType::NUMBER:
				if($this->peek(1)->type === TokenType::STAR):
					$this->take();
					$this->take();
					return $this->group(null,$token->value,$token);
				endif;
				break;
			case TokenType::IDENTIFIER:
				if($this->peek(1)->type === TokenType::COLON):
					$this->take();
					$this->take();
					$next = $this->peek();
					if($next->type === TokenType::OPENBRACKET):
						return $this->group($token->value,null,$token);
					elseif(in_array($next->type,array(TokenType::NUMBER,TokenType::IDENTIFIER),true) and $this->peek(1)->type === TokenType::STAR):
						$this->take();
						$this->take();
						return $this->group($token->value,$next->value,$token);
					else:
						return $this->typed($token->value,$token);
					endif;
				elseif($this->peek(1)->type === TokenType::STAR):
					$this->take();
					$this->take();
					return $this->group(null,$token->value,$token);
				endif;
			case TokenType::HASH:
			case TokenType::BANG:
			case TokenType::PERCENT:
			case TokenType::OPENPAREN:
				$type = $this->type();
				return new Parameter(null,$type,null,null,$type->text,$token->line,$token->column);
		endswitch;
		throw $this->error('Unexpected '.$token->describe().' , expected a parameter or '.chr(96).chr(61).chr(96),$token);
	}
	private function typed(? string $name,Token $origin) : Parameter {
		$first = $this->peek();
		$flag = null;
		$bit = null;
		if($first->type === TokenType::IDENTIFIER and $this->peek(1)->type === TokenType::DOT and $this->peek(2)->type === TokenType::NUMBER):
			$flag = $this->take()->value;
			$this->take();
			$bit = intval($this->take()->value);
			$this->expect(TokenType::QUESTION,chr(96).chr(63).chr(96).' after the flag bit');
		endif;
		$type = $this->type();
		return new Parameter($name,$type,$flag,$bit,$this->lexer->slice($first->offset,$this->last->end() - $first->offset),$origin->line,$origin->column);
	}
	private function group(? string $name,? string $multiplier,Token $origin) : Parameter {
		$open = $this->expect(TokenType::OPENBRACKET,chr(96).chr(91).chr(96));
		$parameters = array();
		while($this->peek()->type !== TokenType::CLOSEBRACKET):
			$parameters []= $this->parameter();
		endwhile;
		$close = $this->take();
		return new Parameter($name,null,null,null,$this->lexer->slice($open->offset,$close->end() - $open->offset),$origin->line,$origin->column,multiplier : $multiplier,group : $parameters);
	}
	private function type() : Type {
		$first = $this->peek();
		$bang = false;
		$bare = false;
		if($this->peek()->type === TokenType::BANG):
			$this->take();
			$bang = true;
		endif;
		if($this->peek()->type === TokenType::PERCENT):
			$this->take();
			$bare = true;
		endif;
		$token = $this->peek();
		if($token->type === TokenType::HASH):
			$this->take();
			$name = $token->value;
			$arguments = array();
		elseif($token->type === TokenType::OPENPAREN):
			$this->take();
			$inner = $this->application(TokenType::CLOSEPAREN);
			$this->expect(TokenType::CLOSEPAREN,chr(96).chr(41).chr(96));
			$name = $inner->name;
			$arguments = $inner->arguments;
			$bare = $bare || $inner->bare;
		elseif($token->type === TokenType::IDENTIFIER):
			$name = $this->qualified($this->take());
			$arguments = $this->generics();
		else:
			throw $this->error('Unexpected '.$token->describe().' , expected a type',$token);
		endif;
		return new Type($name,$bare,$bang,$arguments,$this->lexer->slice($first->offset,$this->last->end() - $first->offset),$first->line,$first->column);
	}
	private function application(TokenType $stop) : Type {
		$first = $this->peek();
		$bare = false;
		if($first->type === TokenType::PERCENT):
			$this->take();
			$bare = true;
		endif;
		$name = $this->qualified($this->expect(TokenType::IDENTIFIER,'a type name'));
		$arguments = $this->generics();
		if(empty($arguments)):
			while(in_array($this->peek()->type,array($stop,TokenType::END),true) === false):
				$arguments []= $this->type();
			endwhile;
		endif;
		return new Type($name,$bare,false,$arguments,$this->lexer->slice($first->offset,$this->last->end() - $first->offset),$first->line,$first->column);
	}
	private function generics() : array {
		$arguments = array();
		if($this->peek()->type === TokenType::LESS):
			do {
				$this->take();
				$arguments []= $this->type();
			} while($this->peek()->type === TokenType::COMMA);
			$this->expect(TokenType::GREATER,chr(96).chr(62).chr(96));
		endif;
		return $arguments;
	}
	private function qualified(Token $first) : string {
		$name = $first->value;
		if($this->peek()->type === TokenType::DOT and $this->peek(1)->type === TokenType::IDENTIFIER):
			$this->take();
			$name .= chr(46).$this->take()->value;
			if($this->peek()->type === TokenType::DOT and $this->peek(1)->type === TokenType::IDENTIFIER):
				throw $this->error('Nested namespaces are not supported',$this->peek());
			endif;
		endif;
		return $name;
	}
	private function peek(int $ahead = 0) : Token {
		while(count($this->buffer) <= $ahead):
			$token = $this->lexer->next();
			if($token->type === TokenType::COMMENT):
				$this->pragma($token->value);
			else:
				$this->buffer []= $token;
			endif;
		endwhile;
		return $this->buffer[$ahead];
	}
	private function take() : Token {
		$this->peek();
		return $this->last = array_shift($this->buffer);
	}
	private function expect(TokenType $type,string $expected) : Token {
		$token = $this->peek();
		if($token->type !== $type):
			throw $this->error('Unexpected '.$token->describe().' , expected '.$expected,$token);
		endif;
		return $this->take();
	}
	private function pragma(string $comment) : void {
		if(is_null($this->revision) and stripos($comment,'LAYER') === 0):
			$number = ltrim(substr($comment,5));
			$digits = strspn($number,'0123456789');
			if($digits > 0):
				$this->revision = intval(substr($number,0,$digits));
			endif;
		endif;
	}
	private function error(string $message,Token $token) : SyntaxError {
		return $this->lexer->failure($message,$token->line,$token->column);
	}
}

?>