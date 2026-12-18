# updateMessageWidgetData

**Layer** : 237

```tl
updateMessageWidgetData#bbb078dd flags:# peer:Peer msg_id:int public_data:flags.0?string public_data_hash:flags.0?long chat_data:flags.1?string pts:int pts_count:int = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>peer</mark> | [`Peer`](type/Peer) | NOTHING |
| <mark>msg_id</mark> | [`int`](type/int) | NOTHING |
| **public_data** | [`flags.0?string`](type/string) | NOTHING |
| **public_data_hash** | [`flags.0?long`](type/long) | NOTHING |
| **chat_data** | [`flags.1?string`](type/string) | NOTHING |
| <mark>pts</mark> | [`int`](type/int) | NOTHING |
| <mark>pts_count</mark> | [`int`](type/int) | NOTHING |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateMessageWidgetData(
	peer : $client->peerUser(
		user_id : -5128997169171359193,
	),
	msg_id : 76,
	public_data : '0RqAjhodzXl3mrJw',
	public_data_hash : 282493558474920028,
	chat_data : 'A2yLSFKPsr8ZwR70',
	pts : 70,
	pts_count : 90,
);
```