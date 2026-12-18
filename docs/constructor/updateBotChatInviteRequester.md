# updateBotChatInviteRequester

**Description** : *Someone has requested to join a chat or channel \(bots only, users will receive an updatePendingJoinRequests, instead\)*

**Layer** : 237

```tl
updateBotChatInviteRequester#7cb34d79 flags:# peer:Peer date:int user_id:long about:string invite:ExportedChatInvite qts:int query_id:flags.0?long = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>peer</mark> | [`Peer`](type/Peer) | The chat or channel in question |
| <mark>date</mark> | [`int`](type/int) | When was the join request » made |
| <mark>user_id</mark> | [`long`](type/long) | The user ID that is asking to join the chat or channel |
| <mark>about</mark> | [`string`](type/string) | Bio of the user |
| <mark>invite</mark> | [`ExportedChatInvite`](type/ExportedChatInvite) | Chat invite link that was used by the user to send the join request » |
| <mark>qts</mark> | [`int`](type/int) | QTS event sequence identifier |
| **query_id** | [`flags.0?long`](type/long) | NOTHING |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateBotChatInviteRequester(
	peer : $client->peerUser(
		user_id : 1740804457482448692,
	),
	date : 17,
	user_id : -2745259423436683962,
	about : '5yDq3pH2NEaZCTjo',
	invite : $client->chatInviteExported(
		revoked : true,
		permanent : true,
		request_needed : true,
		link : 'JvCp9ZYuTKnP7UFc',
		admin_id : 3315127916951393645,
		date : 55,
		start_date : 99,
		expire_date : 81,
		usage_limit : 86,
		usage : 54,
		requested : 28,
		subscription_expired : 61,
		title : '6o72MGBVANr8j04t',
		subscription_pricing : $client->starsSubscriptionPricing(
			period : 26,
			amount : -6769248920405957237,
		),
	),
	qts : 1,
	query_id : 3267910597852931639,
);
```