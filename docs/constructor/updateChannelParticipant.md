# updateChannelParticipant

**Description** : *A participant has left, joined, was banned or admined in a channel or supergroup*

**Layer** : 237

```tl
updateChannelParticipant#985d3abb flags:# via_chatlist:flags.3?true channel_id:long date:int actor_id:long user_id:long prev_participant:flags.0?ChannelParticipant new_participant:flags.1?ChannelParticipant invite:flags.2?ExportedChatInvite qts:int = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **via_chatlist** | [`flags.3?true`](type/true) | Whether the participant joined using a chat folder deep link » |
| <mark>channel_id</mark> | [`long`](type/long) | Channel ID |
| <mark>date</mark> | [`int`](type/int) | Date of the event |
| <mark>actor_id</mark> | [`long`](type/long) | User that triggered the change (inviter, admin that kicked the user, or the even the user_id itself) |
| <mark>user_id</mark> | [`long`](type/long) | User that was affected by the change |
| **prev_participant** | [`flags.0?ChannelParticipant`](type/ChannelParticipant) | Previous participant status |
| **new_participant** | [`flags.1?ChannelParticipant`](type/ChannelParticipant) | New participant status |
| **invite** | [`flags.2?ExportedChatInvite`](type/ExportedChatInvite) | Chat invite used to join the channel/supergroup |
| <mark>qts</mark> | [`int`](type/int) | New qts value, see updates » for more info |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateChannelParticipant(
	via_chatlist : true,
	channel_id : -5717354269206364465,
	date : 69,
	actor_id : 2248086302957767623,
	user_id : 191068700382202083,
	prev_participant : $client->channelParticipant(
		user_id : -4891918956254594000,
		date : 86,
		subscription_until_date : 81,
		rank : 'nidxsouFqG9byZWT',
	),
	new_participant : $client->channelParticipant(
		user_id : 460295579506600326,
		date : 51,
		subscription_until_date : 99,
		rank : 's7qgiKbN81acOYl9',
	),
	invite : $client->chatInviteExported(
		revoked : true,
		permanent : true,
		request_needed : true,
		link : 'dDF42BcUsX6qYxbo',
		admin_id : -5339085971572586034,
		date : 8,
		start_date : 93,
		expire_date : 4,
		usage_limit : 61,
		usage : 96,
		requested : 3,
		subscription_expired : 52,
		title : 'Opxn49E7Vv5XRYNM',
		subscription_pricing : $client->starsSubscriptionPricing(
			period : 30,
			amount : 5751137454667766025,
		),
	),
	qts : 95,
);
```