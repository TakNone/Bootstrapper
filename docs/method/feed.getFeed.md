# feed.getFeed

**Layer** : 237

```tl
feed.getFeed#9be28f71 flags:# offset_to_max_read:flags.3?true filter_id:int settings:flags.4?FeedSourcesSettings offset_position:flags.0?FeedPosition add_offset:int limit:int max_position:flags.1?FeedPosition min_position:flags.2?FeedPosition hash:long = feed.FeedMessages;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **offset_to_max_read** | [`flags.3?true`](type/true) | NOTHING |
| <mark>filter_id</mark> | [`int`](type/int) | NOTHING |
| **settings** | [`flags.4?FeedSourcesSettings`](type/FeedSourcesSettings) | NOTHING |
| **offset_position** | [`flags.0?FeedPosition`](type/FeedPosition) | NOTHING |
| <mark>add_offset</mark> | [`int`](type/int) | NOTHING |
| <mark>limit</mark> | [`int`](type/int) | NOTHING |
| **max_position** | [`flags.1?FeedPosition`](type/FeedPosition) | NOTHING |
| **min_position** | [`flags.2?FeedPosition`](type/FeedPosition) | NOTHING |
| <mark>hash</mark> | [`long`](type/long) | NOTHING |

---

## Result

[feed.FeedMessages](type/feed.FeedMessages)

---

## Example

```php
$feedFeedMessages = $client->feed->getFeed(
	offset_to_max_read : true,
	filter_id : 24,
	settings : $client->feedSourcesSettings(
		exclude_archive : true,
		filter_ids : array(33),
	),
	offset_position : $client->feedPosition(
		date : 9,
		peer : $client->peerUser(
			user_id : 4612574597958341459,
		),
		id : 71,
	),
	add_offset : 28,
	limit : 24,
	max_position : $client->feedPosition(
		date : 65,
		peer : $client->peerUser(
			user_id : -443073845087775276,
		),
		id : 3,
	),
	min_position : $client->feedPosition(
		date : 55,
		peer : $client->peerUser(
			user_id : 4144917720090540632,
		),
		id : 75,
	),
	hash : 0,
);
```