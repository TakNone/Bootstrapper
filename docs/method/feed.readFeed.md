# feed.readFeed

**Layer** : 237

```tl
feed.readFeed#b436c1ff filter_id:int max_position:FeedPosition = Updates;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>filter_id</mark> | [`int`](type/int) | NOTHING |
| <mark>max_position</mark> | [`FeedPosition`](type/FeedPosition) | NOTHING |

---

## Result

[Updates](type/Updates)

---

## Example

```php
$updates = $client->feed->readFeed(
	filter_id : 92,
	max_position : $client->feedPosition(
		date : 98,
		peer : $client->peerUser(
			user_id : 907041108155400474,
		),
		id : 35,
	),
);
```