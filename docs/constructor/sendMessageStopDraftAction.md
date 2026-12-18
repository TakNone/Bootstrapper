# sendMessageStopDraftAction

**Layer** : 237

```tl
sendMessageStopDraftAction#fbf902b0 random_id:long = SendMessageAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>random_id</mark> | [`long`](type/long) | NOTHING |

---

## Type

[SendMessageAction](type/SendMessageAction)

---

## Example

```php
$sendMessageAction = $client->sendMessageStopDraftAction(
	random_id : 8542037513706167993,
);
```