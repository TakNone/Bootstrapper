# channelAdminLogEventActionParticipantInvite

**Description** : *A user was invited to the group*

**Layer** : 237

```tl
channelAdminLogEventActionParticipantInvite#e31c34d8 participant:ChannelParticipant = ChannelAdminLogEventAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>participant</mark> | [`ChannelParticipant`](type/ChannelParticipant) | The user that was invited |

---

## Type

[ChannelAdminLogEventAction](type/ChannelAdminLogEventAction)

---

## Example

```php
$channelAdminLogEventAction = $client->channelAdminLogEventActionParticipantInvite(
	participant : $client->channelParticipant(
		user_id : -6571784389840828760,
		date : 21,
		subscription_until_date : 86,
		rank : 'F0b1LGp6nwdu5t7f',
	),
);
```