# updateReadFeed

**Layer** : 237

```tl
updateReadFeed#74585fb1 flags:# filter_id:int max_position:FeedPosition unread_count:flags.0?int unread_muted_count:flags.0?int = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>filter_id</mark> | [`int`](type/int) | NOTHING |
| <mark>max_position</mark> | [`FeedPosition`](type/FeedPosition) | NOTHING |
| **unread_count** | [`flags.0?int`](type/int) | NOTHING |
| **unread_muted_count** | [`flags.0?int`](type/int) | NOTHING |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateReadFeed(
	filter_id : 73,
	max_position : $client->feedPosition(
		date : 70,
		peer : $client->peerUser(
			user_id : -2834287122694793735,
		),
		id : 52,
	),
	unread_count : 70,
	unread_muted_count : 83,
);
```