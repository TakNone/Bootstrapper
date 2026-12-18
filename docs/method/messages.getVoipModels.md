# messages.getVoipModels

**Layer** : 237

```tl
messages.getVoipModels#208de40b version:int = Vector<VoipModel>;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>version</mark> | [`int`](type/int) | NOTHING |

---

## Result

[Vector<VoipModel>](type/VoipModel)

---

## Example

```php
$voipModel = $client->messages->getVoipModels(
	version : 97,
);
```