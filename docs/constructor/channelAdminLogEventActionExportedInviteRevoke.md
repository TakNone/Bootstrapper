# channelAdminLogEventActionExportedInviteRevoke

**Description** : *A specific invite link was revoked*

**Layer** : 237

```tl
channelAdminLogEventActionExportedInviteRevoke#410a134e invite:ExportedChatInvite = ChannelAdminLogEventAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>invite</mark> | [`ExportedChatInvite`](type/ExportedChatInvite) | The invite link that was revoked |

---

## Type

[ChannelAdminLogEventAction](type/ChannelAdminLogEventAction)

---

## Example

```php
$channelAdminLogEventAction = $client->channelAdminLogEventActionExportedInviteRevoke(
	invite : $client->chatInviteExported(
		revoked : true,
		permanent : true,
		request_needed : true,
		link : 'zrSRAaeiLufj90Bb',
		admin_id : -8991887078033077655,
		date : 84,
		start_date : 69,
		expire_date : 68,
		usage_limit : 33,
		usage : 21,
		requested : 1,
		subscription_expired : 33,
		title : 'yDSnpIYAsjRkNd1r',
		subscription_pricing : $client->starsSubscriptionPricing(
			period : 0,
			amount : -3160692699650201861,
		),
	),
);
```