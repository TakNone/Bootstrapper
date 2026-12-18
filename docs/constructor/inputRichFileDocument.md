# inputRichFileDocument

**Layer** : 237

```tl
inputRichFileDocument#83281dbd id:string document:InputDocument = InputRichFile;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>id</mark> | [`string`](type/string) | NOTHING |
| <mark>document</mark> | [`InputDocument`](type/InputDocument) | NOTHING |

---

## Type

[InputRichFile](type/InputRichFile)

---

## Example

```php
$inputRichFile = $client->inputRichFileDocument(
	id : 'qiCkl9nGNZF8VoEm',
	document : $client->inputDocumentEmpty(),
);
```