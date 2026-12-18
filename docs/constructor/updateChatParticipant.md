# updateChatParticipant

**Description** : *A user has joined or left a specific basic group &raquo;: this update can only be received by bots, see here &raquo; for the user version of this update*

**Layer** : 237

```tl
updateChatParticipant#d087663a flags:# chat_id:long date:int actor_id:long user_id:long prev_participant:flags.0?ChatParticipant new_participant:flags.1?ChatParticipant invite:flags.2?ExportedChatInvite qts:int = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>chat_id</mark> | [`long`](type/long) | Chat ID |
| <mark>date</mark> | [`int`](type/int) | When did this event occur |
| <mark>actor_id</mark> | [`long`](type/long) | User that triggered the change (inviter, admin that kicked the user, or the even the user_id itself) |
| <mark>user_id</mark> | [`long`](type/long) | User that was affected by the change |
| **prev_participant** | [`flags.0?ChatParticipant`](type/ChatParticipant) | Previous participant info (empty if this participant just joined) |
| **new_participant** | [`flags.1?ChatParticipant`](type/ChatParticipant) | New participant info (empty if this participant just left) |
| **invite** | [`flags.2?ExportedChatInvite`](type/ExportedChatInvite) | The invite that was used to join the group |
| <mark>qts</mark> | [`int`](type/int) | New qts value, see updates » for more info |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateChatParticipant(
	chat_id : -96000841686768717,
	date : 52,
	actor_id : 7256483385534774886,
	user_id : -1749621999422505030,
	prev_participant : $client->chatParticipant(
		user_id : -5085654839444933621,
		inviter_id : -9036841659812095530,
		date : 29,
		rank : 'C76qBYDlSGZzyAcU',
	),
	new_participant : $client->chatParticipant(
		user_id : 8522399500762003637,
		inviter_id : -2088406613280246519,
		date : 45,
		rank : 's0Iehfu1aT86CdNx',
	),
	invite : $client->chatInviteExported(
		revoked : true,
		permanent : true,
		request_needed : true,
		link : 'Eu7il1pCUeyFD5WA',
		admin_id : 3735247389321497485,
		date : 0,
		start_date : 56,
		expire_date : 67,
		usage_limit : 23,
		usage : 75,
		requested : 72,
		subscription_expired : 66,
		title : 'VyMLD31fNTr9BvCl',
		subscription_pricing : $client->starsSubscriptionPricing(
			period : 73,
			amount : -876073730310767894,
		),
	),
	qts : 66,
);
```