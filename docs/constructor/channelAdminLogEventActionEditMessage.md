# channelAdminLogEventActionEditMessage

**Description** : *A message was edited*

**Layer** : 237

```tl
channelAdminLogEventActionEditMessage#709b2405 prev_message:Message new_message:Message = ChannelAdminLogEventAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>prev_message</mark> | [`Message`](type/Message) | Old message |
| <mark>new_message</mark> | [`Message`](type/Message) | New message |

---

## Type

[ChannelAdminLogEventAction](type/ChannelAdminLogEventAction)

---

## Example

```php
$channelAdminLogEventAction = $client->channelAdminLogEventActionEditMessage(
	prev_message : $client->messageEmpty(
		id : 78,
		peer_id : $client->peerUser(
			user_id : 2877810289117746323,
		),
	),
	new_message : $client->messageEmpty(
		id : 76,
		peer_id : $client->peerUser(
			user_id : -6190684062510084300,
		),
	),
);
```