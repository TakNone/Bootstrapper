# bootstrapper
Composer plugin to set up LiveProto library requirements - runs tasks on install / update and autoload dump

## TL schema compiler

The `.tl` schemas are compiled once into a single binary file

`Lexer` → `Parser` → `AST` → `Analyzer` → `Emitter` → `src/Tl/schema.bin`

* **Lexer** : cursor based tokenizer with line / column of every token
* **Parser** : recursive descent parser for constructors , functions , namespaces , generics , vectors , flags , layers and builtin declarations
* **Analyzer** : duplicate names / ids , invalid flag references , unresolved types and malformed declarations , all reported together with their location
* **Emitter** : sorted constructor id index , hashed name indexes , one string pool , one table of shared field operations and a record per combinator
* **Compiler** : fingerprints the sources with the compiler version , skips the build when nothing changed and writes the file atomically

The compiler only runs on `composer install` / `composer update` / `composer dump-autoload` , never per request

## Runtime

```php
use Tak\Liveproto\Tl\Schema;

$peer = Schema::create('inputPeerUser',['user_id'=>777000,'access_hash'=>0]);

$request = Schema::method('messages.sendMessage')->create(['peer'=>$peer,'message'=>'Hello','random_id'=>random_int(0,PHP_INT_MAX)]);

$bytes = $request->read();

$descriptor = Schema::id(0xdde8a54c);

echo $descriptor->name; // inputPeerUser
```

Every object is a `Tak\Liveproto\Tl\TLObject` , encoded by `Encoder` and decoded by `Decoder` from the compiled metadata

## Memory

* A descriptor is read from the file the first time it is used and its fields are shared with every other descriptor that has the same field
* `type` , `predicate` , `layer` , `params` and `order` are read from the file on demand and take no memory
* `Schema::sweep()` drops the descriptors that were not used since the previous sweep , objects that still hold a descriptor keep working

```php
Schema::sweep();

echo Schema::loaded();
```

## Tests & Benchmarks

```bash
php tests/run.php
php tests/run.php compatibility
php benchmarks/run.php
php benchmarks/scale.php > after.json
php benchmarks/scale.php compare before.json after.json
```

Set `TLAUTOLOAD=/path/to/vendor/autoload.php` when the package is not installed inside a `vendor` directory
