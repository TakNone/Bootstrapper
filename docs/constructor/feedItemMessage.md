# feedItemMessage

**Layer** : 237

```tl
feedItemMessage#7e73b3a5 message:Message = FeedItem;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>message</mark> | [`Message`](type/Message) | NOTHING |

---

## Type

[FeedItem](type/FeedItem)

---

## Example

```php
$feedItem = $client->feedItemMessage(
	message : $client->messageEmpty(
		id : 9,
		peer_id : $client->peerUser(
			user_id : 4267342271991646508,
		),
	),
);
```