# messages.getTranscriptionModels

**Layer** : 237

```tl
messages.getTranscriptionModels#81f6321 version:int = Vector<TranscriptionModel>;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>version</mark> | [`int`](type/int) | NOTHING |

---

## Result

[Vector<TranscriptionModel>](type/TranscriptionModel)

---

## Example

```php
$transcriptionModel = $client->messages->getTranscriptionModels(
	version : 53,
);
```