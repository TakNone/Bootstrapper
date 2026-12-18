# feed.feedMessagesNotModified

**Layer** : 237

```tl
feed.feedMessagesNotModified#c7a196e2 settings:FeedSettings = feed.FeedMessages;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>settings</mark> | [`FeedSettings`](type/FeedSettings) | NOTHING |

---

## Type

[feed.FeedMessages](type/feed.FeedMessages)

---

## Example

```php
$feedFeedMessages = $client->feed->feedMessagesNotModified(
	settings : $client->feedSettings(
		exclude_archive : true,
		open_added : true,
		expanded_view : true,
		filter_ids : array(15),
		for_you_translate_to_lang : 'fgSPFoqtb1mx3LNM',
		for_you_do_not_translate_langs : array('aq8mlbZALWOEHMed'),
	),
);
```