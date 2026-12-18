# channelAdminLogEventActionParticipantMute

**Description** : *A group call participant was muted*

**Layer** : 237

```tl
channelAdminLogEventActionParticipantMute#f92424d2 participant:GroupCallParticipant = ChannelAdminLogEventAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>participant</mark> | [`GroupCallParticipant`](type/GroupCallParticipant) | The participant that was muted |

---

## Type

[ChannelAdminLogEventAction](type/ChannelAdminLogEventAction)

---

## Example

```php
$channelAdminLogEventAction = $client->channelAdminLogEventActionParticipantMute(
	participant : $client->groupCallParticipant(
		muted : true,
		left : true,
		can_self_unmute : true,
		just_joined : true,
		versioned : true,
		min : true,
		muted_by_you : true,
		volume_by_admin : true,
		self : true,
		video_joined : true,
		peer : $client->peerUser(
			user_id : -8510730378262799256,
		),
		date : 51,
		active_date : 61,
		source : 32,
		volume : 23,
		about : '4U0IvO7fXNihjFxT',
		raise_hand_rating : -6232047461022223597,
		video : $client->groupCallParticipantVideo(
			paused : true,
			endpoint : '7qQZhsdDwpWGPXmR',
			source_groups : array(
				$client->groupCallParticipantVideoSourceGroup(
					semantics : '0rOy9GQDUjcklmNZ',
					sources : array(63),
				),
			),
			audio_source : 74,
		),
		presentation : $client->groupCallParticipantVideo(
			paused : true,
			endpoint : 'pBAU2klI9QuzDSjh',
			source_groups : array(
				$client->groupCallParticipantVideoSourceGroup(
					semantics : 'aruB9Mzo2gWcEG5J',
					sources : array(32),
				),
			),
			audio_source : 36,
		),
		paid_stars_total : -7208735154151291325,
	),
);
```