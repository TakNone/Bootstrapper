# updateNewMessage

**Description** : *New message in a private chat or in a basic group*

**Layer** : 237

```tl
updateNewMessage#1f2b0afd message:Message pts:int pts_count:int = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>message</mark> | [`Message`](type/Message) | Message |
| <mark>pts</mark> | [`int`](type/int) | New quantity of actions in a message box |
| <mark>pts_count</mark> | [`int`](type/int) | Number of generated events |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateNewMessage(
	message : $client->messageEmpty(
		id : 30,
		peer_id : $client->peerUser(
			user_id : -2662594665015415712,
		),
	),
	pts : 50,
	pts_count : 82,
);
```