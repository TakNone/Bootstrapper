# messageActionGroupCallScheduled

**Description** : *A video chat/livestream was scheduled*

**Layer** : 237

```tl
messageActionGroupCallScheduled#b3a07661 call:InputGroupCall schedule_date:int = MessageAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>call</mark> | [`InputGroupCall`](type/InputGroupCall) | Scheduled video chat/livestream |
| <mark>schedule_date</mark> | [`int`](type/int) | When is the group call scheduled to start |

---

## Type

[MessageAction](type/MessageAction)

---

## Example

```php
$messageAction = $client->messageActionGroupCallScheduled(
	call : $client->inputGroupCall(
		id : 6999874386227251565,
		access_hash : -5599283432503162526,
	),
	schedule_date : 34,
);
```