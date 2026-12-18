# channelAdminLogEventActionParticipantVolume

**Description** : *channelAdminLogEvent\.user\_id has set the volume of participant\.peer to participant\.volume*

**Layer** : 237

```tl
channelAdminLogEventActionParticipantVolume#3e7f6847 participant:GroupCallParticipant = ChannelAdminLogEventAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>participant</mark> | [`GroupCallParticipant`](type/GroupCallParticipant) | The participant whose volume was changed |

---

## Type

[ChannelAdminLogEventAction](type/ChannelAdminLogEventAction)

---

## Example

```php
$channelAdminLogEventAction = $client->channelAdminLogEventActionParticipantVolume(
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
			user_id : -7667914103731400735,
		),
		date : 47,
		active_date : 4,
		source : 35,
		volume : 88,
		about : 'lADBW69YPgnHNpRs',
		raise_hand_rating : 2169111220370451178,
		video : $client->groupCallParticipantVideo(
			paused : true,
			endpoint : 'rx0qS1JpXTuPM9fN',
			source_groups : array(
				$client->groupCallParticipantVideoSourceGroup(
					semantics : 'LXAP59fmObSypg4q',
					sources : array(62),
				),
			),
			audio_source : 69,
		),
		presentation : $client->groupCallParticipantVideo(
			paused : true,
			endpoint : 'qkClYLvXmwEDyQ50',
			source_groups : array(
				$client->groupCallParticipantVideoSourceGroup(
					semantics : 'AusXRNQiThCWdqtp',
					sources : array(26),
				),
			),
			audio_source : 47,
		),
		paid_stars_total : 3670671487371450391,
	),
);
```