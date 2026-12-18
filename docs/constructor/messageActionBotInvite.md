# messageActionBotInvite

**Layer** : 237

```tl
messageActionBotInvite#e509b17b inviter_id:long = MessageAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>inviter_id</mark> | [`long`](type/long) | NOTHING |

---

## Type

[MessageAction](type/MessageAction)

---

## Example

```php
$messageAction = $client->messageActionBotInvite(
	inviter_id : 7577009223457273649,
);
```