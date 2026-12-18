# channelAdminLogEventActionExportedInviteDelete

**Description** : *A chat invite was deleted*

**Layer** : 237

```tl
channelAdminLogEventActionExportedInviteDelete#5a50fca4 invite:ExportedChatInvite = ChannelAdminLogEventAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>invite</mark> | [`ExportedChatInvite`](type/ExportedChatInvite) | The deleted chat invite |

---

## Type

[ChannelAdminLogEventAction](type/ChannelAdminLogEventAction)

---

## Example

```php
$channelAdminLogEventAction = $client->channelAdminLogEventActionExportedInviteDelete(
	invite : $client->chatInviteExported(
		revoked : true,
		permanent : true,
		request_needed : true,
		link : 'dr2SeYO9w6NtXsFJ',
		admin_id : -1503571173789192118,
		date : 18,
		start_date : 11,
		expire_date : 81,
		usage_limit : 38,
		usage : 13,
		requested : 39,
		subscription_expired : 54,
		title : 'ptRQelonEdqbiLAG',
		subscription_pricing : $client->starsSubscriptionPricing(
			period : 27,
			amount : -440934569049139259,
		),
	),
);
```