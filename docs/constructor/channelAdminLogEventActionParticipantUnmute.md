# channelAdminLogEventActionParticipantUnmute

**Description** : *A group call participant was unmuted*

**Layer** : 237

```tl
channelAdminLogEventActionParticipantUnmute#e64429c0 participant:GroupCallParticipant = ChannelAdminLogEventAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>participant</mark> | [`GroupCallParticipant`](type/GroupCallParticipant) | The participant that was unmuted |

---

## Type

[ChannelAdminLogEventAction](type/ChannelAdminLogEventAction)

---

## Example

```php
$channelAdminLogEventAction = $client->channelAdminLogEventActionParticipantUnmute(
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
			user_id : 7329611528256463130,
		),
		date : 33,
		active_date : 62,
		source : 71,
		volume : 16,
		about : '1OVuhgyKn6jiYpRF',
		raise_hand_rating : -8613844130219934303,
		video : $client->groupCallParticipantVideo(
			paused : true,
			endpoint : 'bCRwZEuWqsQTkH15',
			source_groups : array(
				$client->groupCallParticipantVideoSourceGroup(
					semantics : 'TM6b92kQsrZhlVtv',
					sources : array(10),
				),
			),
			audio_source : 80,
		),
		presentation : $client->groupCallParticipantVideo(
			paused : true,
			endpoint : 'OF1wqSHV9AECvh4f',
			source_groups : array(
				$client->groupCallParticipantVideoSourceGroup(
					semantics : 'vLUGSxAXHukF7hro',
					sources : array(98),
				),
			),
			audio_source : 99,
		),
		paid_stars_total : 9207212933667175898,
	),
);
```