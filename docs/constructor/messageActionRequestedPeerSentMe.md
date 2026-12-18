# messageActionRequestedPeerSentMe

**Description** : *Contains info about one or more peers that the a user shared with the me \(the bot\) after clicking on a keyboardButtonRequestPeer button \(service message received by the bot\)*

**Layer** : 237

```tl
messageActionRequestedPeerSentMe#93b31848 button_id:int peers:Vector<RequestedPeer> = MessageAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>button_id</mark> | [`int`](type/int) | button_id contained in the keyboardButtonRequestPeer |
| <mark>peers</mark> | [`Vector<RequestedPeer>`](type/RequestedPeer) | Info about the shared peers |

---

## Type

[MessageAction](type/MessageAction)

---

## Example

```php
$messageAction = $client->messageActionRequestedPeerSentMe(
	button_id : 99,
	peers : array(
		$client->requestedPeerUser(
			user_id : -9198260962334427426,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			photo : $client->photoEmpty(
				id : -7854162481704346964,
			),
		),
		$client->requestedPeerChat(
			chat_id : -5327926186800768932,
			title : 'xN0FRKV7lE835Mob',
			photo : $client->photoEmpty(
				id : -8197921371511824313,
			),
		),
		$client->requestedPeerChannel(
			channel_id : 1677155921343236130,
			title : 'J5unphIwUxMltibe',
			username : 'TakNone',
			photo : $client->photoEmpty(
				id : 2861493635657243213,
			),
		),
	),
);
```