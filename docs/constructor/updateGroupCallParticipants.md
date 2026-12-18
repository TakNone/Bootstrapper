# updateGroupCallParticipants

**Description** : *The participant list of a group call has changed*

**Layer** : 237

```tl
updateGroupCallParticipants#f2ebdb4e call:InputGroupCall participants:Vector<GroupCallParticipant> version:int = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>call</mark> | [`InputGroupCall`](type/InputGroupCall) | Group call whose participants changed |
| <mark>participants</mark> | [`Vector<GroupCallParticipant>`](type/GroupCallParticipant) | Participants whose state changed |
| <mark>version</mark> | [`int`](type/int) | Group call revision used by the update application rules » |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateGroupCallParticipants(
	call : $client->inputGroupCall(
		id : -1074187360367565584,
		access_hash : 5826369327981537375,
	),
	participants : array(
		$client->groupCallParticipant(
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
				user_id : 370110543343023322,
			),
			date : 77,
			active_date : 7,
			source : 20,
			volume : 96,
			about : '6yAJZmfaGYSdceF9',
			raise_hand_rating : -8292039884887756990,
			video : $client->groupCallParticipantVideo(
				paused : true,
				endpoint : 'kr3LNYyBScHjU5Xn',
				source_groups : array(
					$client->groupCallParticipantVideoSourceGroup(
						semantics : 'amgd7JNtn3CMQElU',
						sources : array(32),
					),
				),
				audio_source : 96,
			),
			presentation : $client->groupCallParticipantVideo(
				paused : true,
				endpoint : 'BQcpm6zWVr7UqaFs',
				source_groups : array(
					$client->groupCallParticipantVideoSourceGroup(
						semantics : 'E9fCTYLgPxNH285I',
						sources : array(32),
					),
				),
				audio_source : 85,
			),
			paid_stars_total : 8225618996066964433,
		),
	),
	version : 92,
);
```