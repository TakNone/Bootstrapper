# channelAdminLogEventActionExportedInviteEdit

**Description** : *A chat invite was edited*

**Layer** : 237

```tl
channelAdminLogEventActionExportedInviteEdit#e90ebb59 prev_invite:ExportedChatInvite new_invite:ExportedChatInvite = ChannelAdminLogEventAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>prev_invite</mark> | [`ExportedChatInvite`](type/ExportedChatInvite) | Previous chat invite information |
| <mark>new_invite</mark> | [`ExportedChatInvite`](type/ExportedChatInvite) | New chat invite information |

---

## Type

[ChannelAdminLogEventAction](type/ChannelAdminLogEventAction)

---

## Example

```php
$channelAdminLogEventAction = $client->channelAdminLogEventActionExportedInviteEdit(
	prev_invite : $client->chatInviteExported(
		revoked : true,
		permanent : true,
		request_needed : true,
		link : 'CJ3FExbRMOBv2y9L',
		admin_id : -3645731625803998835,
		date : 53,
		start_date : 37,
		expire_date : 71,
		usage_limit : 42,
		usage : 54,
		requested : 39,
		subscription_expired : 36,
		title : 'HeNyuV03zJoZTxvi',
		subscription_pricing : $client->starsSubscriptionPricing(
			period : 9,
			amount : 8655443531630518870,
		),
	),
	new_invite : $client->chatInviteExported(
		revoked : true,
		permanent : true,
		request_needed : true,
		link : 'I0Bhd9w16cRDXxV3',
		admin_id : 2206521868150831955,
		date : 39,
		start_date : 44,
		expire_date : 60,
		usage_limit : 95,
		usage : 64,
		requested : 26,
		subscription_expired : 58,
		title : 'Xx27KiQZ8NfmnE4z',
		subscription_pricing : $client->starsSubscriptionPricing(
			period : 6,
			amount : -5794561234749130335,
		),
	),
);
```