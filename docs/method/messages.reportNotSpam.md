# messages.reportNotSpam

**Layer** : 237

```tl
messages.reportNotSpam#cbc097bb peer:InputPeer = Bool;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>peer</mark> | [`InputPeer`](type/InputPeer) | NOTHING |

---

## Result

[Bool](type/Bool)

---

## Example

```php
$bool = $client->messages->reportNotSpam(
	peer : $client->get_input_peer(peer : '@LiveProtoChat'),
);
```