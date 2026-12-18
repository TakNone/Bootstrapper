# messageActionGroupCall

**Description** : *A video chat/livestream was started or terminated*

**Layer** : 237

```tl
messageActionGroupCall#7a0d7f42 flags:# call:InputGroupCall duration:flags.0?int = MessageAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>call</mark> | [`InputGroupCall`](type/InputGroupCall) | Video chat/livestream that started or ended |
| **duration** | [`flags.0?int`](type/int) | Duration of the group call in seconds, for terminated calls |

---

## Type

[MessageAction](type/MessageAction)

---

## Example

```php
$messageAction = $client->messageActionGroupCall(
	call : $client->inputGroupCall(
		id : -2736635541751765385,
		access_hash : -5383813199772915573,
	),
	duration : 78,
);
```