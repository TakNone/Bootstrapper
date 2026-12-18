# messageViews

**Description** : *View, forward counter \+ info about replies of a specific message*

**Layer** : 237

```tl
messageViews#455b853d flags:# views:flags.0?int forwards:flags.1?int replies:flags.2?MessageReplies = MessageViews;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **views** | [`flags.0?int`](type/int) | View count of message |
| **forwards** | [`flags.1?int`](type/int) | Forward count of message |
| **replies** | [`flags.2?MessageReplies`](type/MessageReplies) | Reply and thread information of message |

---

## Type

[MessageViews](type/MessageViews)

---

## Example

```php
$messageViews = $client->messageViews(
	views : 44,
	forwards : 50,
	replies : $client->messageReplies(
		comments : true,
		replies : 73,
		replies_pts : 83,
		recent_repliers : array(
			$client->peerUser(
				user_id : -3362320914888346633,
			),
			$client->peerChat(
				chat_id : -4798140344461028716,
			),
			$client->peerChannel(
				channel_id : 8816592582089027839,
			),
		),
		channel_id : 3429655273166363810,
		max_id : 34,
		read_max_id : 37,
	),
);
```