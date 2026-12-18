# feedPosition

**Layer** : 237

```tl
feedPosition#5059dc73 date:int peer:Peer id:int = FeedPosition;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>date</mark> | [`int`](type/int) | NOTHING |
| <mark>peer</mark> | [`Peer`](type/Peer) | NOTHING |
| <mark>id</mark> | [`int`](type/int) | NOTHING |

---

## Type

[FeedPosition](type/FeedPosition)

---

## Example

```php
$feedPosition = $client->feedPosition(
	date : 92,
	peer : $client->peerUser(
		user_id : -2263823572826651260,
	),
	id : 32,
);
```