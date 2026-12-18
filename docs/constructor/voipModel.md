# voipModel

**Layer** : 237

```tl
voipModel#1736aece document:Document version:int = VoipModel;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>document</mark> | [`Document`](type/Document) | NOTHING |
| <mark>version</mark> | [`int`](type/int) | NOTHING |

---

## Type

[VoipModel](type/VoipModel)

---

## Example

```php
$voipModel = $client->voipModel(
	document : $client->documentEmpty(
		id : -7381112914737558292,
	),
	version : 60,
);
```