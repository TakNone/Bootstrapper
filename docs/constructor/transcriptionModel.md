# transcriptionModel

**Layer** : 237

```tl
transcriptionModel#c16f15 document:Document languages:Vector<string> version:int = TranscriptionModel;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>document</mark> | [`Document`](type/Document) | NOTHING |
| <mark>languages</mark> | [`Vector<string>`](type/string) | NOTHING |
| <mark>version</mark> | [`int`](type/int) | NOTHING |

---

## Type

[TranscriptionModel](type/TranscriptionModel)

---

## Example

```php
$transcriptionModel = $client->transcriptionModel(
	document : $client->documentEmpty(
		id : -4850040514895244415,
	),
	languages : array('mRwQlLOu0N8ApGJM'),
	version : 83,
);
```