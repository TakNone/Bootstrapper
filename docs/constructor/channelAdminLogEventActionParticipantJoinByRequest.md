# channelAdminLogEventActionParticipantJoinByRequest

**Description** : *A new member was accepted to the chat by an admin*

**Layer** : 237

```tl
channelAdminLogEventActionParticipantJoinByRequest#afb6144a invite:ExportedChatInvite approved_by:long = ChannelAdminLogEventAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>invite</mark> | [`ExportedChatInvite`](type/ExportedChatInvite) | The invite link that was used to join the chat |
| <mark>approved_by</mark> | [`long`](type/long) | ID of the admin that approved the invite |

---

## Type

[ChannelAdminLogEventAction](type/ChannelAdminLogEventAction)

---

## Example

```php
$channelAdminLogEventAction = $client->channelAdminLogEventActionParticipantJoinByRequest(
	invite : $client->chatInviteExported(
		revoked : true,
		permanent : true,
		request_needed : true,
		link : 'EB5vAMD6uY1xTZg8',
		admin_id : -3693092056725614670,
		date : 92,
		start_date : 9,
		expire_date : 55,
		usage_limit : 56,
		usage : 70,
		requested : 100,
		subscription_expired : 41,
		title : '4VT1uUXg9aZBnhE3',
		subscription_pricing : $client->starsSubscriptionPricing(
			period : 60,
			amount : -1009794424102583940,
		),
	),
	approved_by : -1761622353277277404,
);
```