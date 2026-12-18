# stories.editStory

**Description** : *Edit an uploaded story*

**Layer** : 237

```tl
stories.editStory#2c63a72b flags:# peer:InputPeer id:int media:flags.0?InputMedia media_areas:flags.3?Vector<MediaArea> caption:flags.1?string entities:flags.1?Vector<MessageEntity> privacy_rules:flags.2?Vector<InputPrivacyRule> music:flags.4?InputDocument = Updates;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>peer</mark> | [`InputPeer`](type/InputPeer) | Peer where the story was posted |
| <mark>id</mark> | [`int`](type/int) | ID of story to edit |
| **media** | [`flags.0?InputMedia`](type/InputMedia) | If specified, replaces the story media |
| **media_areas** | [`flags.3?Vector<MediaArea>`](type/MediaArea) | Media areas associated to the story, see here » for more info |
| **caption** | [`flags.1?string`](type/string) | If specified, replaces the story caption |
| **entities** | [`flags.1?Vector<MessageEntity>`](type/MessageEntity) | Message entities for styled text in the caption, if allowed by the stories_entities client configuration parameter » |
| **privacy_rules** | [`flags.2?Vector<InputPrivacyRule>`](type/InputPrivacyRule) | If specified, alters the privacy settings » of the story, changing who can or can't view the story |
| **music** | [`flags.4?InputDocument`](type/InputDocument) | If set, the new audio track to play as background music for the story |

---

## Result

[Updates](type/Updates)

---

## Possible Errors

| Type | Code | Description |
| :---: | :---: | :--- |
| **PEER_ID_INVALID** | `400` | The provided peer id is invalid |
| **STORY_NOT_MODIFIED** | `400` | The new story information you passed is equal to the previous story information, thus it wasn't modified |

---

## Example

```php
$updates = $client->stories->editStory(
	peer : $client->get_input_peer(peer : '@LiveProtoChat'),
	id : 51,
	media : $client->get_input_media_uploaded(path : 'file.mp4',file_type : Tak\Liveproto\Enums\FileType::DOCUMENT),
	media_areas : array(
		$client->mediaAreaVenue(
			coordinates : $client->mediaAreaCoordinates(
				x : -239428.4609375,
				y : -378343.9921875,
				w : -1207464.2119140625,
				h : -1275076.087890625,
				rotation : 1866819.6357421875,
				radius : 1928304.109375,
			),
			geo : $client->geoPointEmpty(),
			title : 'ZrQT9cI1RP6gHakW',
			address : 'ncwMyQE6s1pOfgCY',
			provider : 'Zef6jonhvwt41UL9',
			venue_id : 'kv7UoZE8zTDxlX1S',
			venue_type : 'czTH4mxYa3RVy5Zr',
		),
		$client->inputMediaAreaVenue(
			coordinates : $client->mediaAreaCoordinates(
				x : 354563.3623046875,
				y : 645626.5078125,
				w : 1871973.1044921875,
				h : 794807.8115234375,
				rotation : -209735.037109375,
				radius : 90948.865234375,
			),
			query_id : -3314153386428314725,
			result_id : 'Qg3reS7IZ5iBhA2m',
		),
		$client->mediaAreaGeoPoint(
			coordinates : $client->mediaAreaCoordinates(
				x : 2091021.578125,
				y : 1095953.1552734375,
				w : 1725062.146484375,
				h : 1914341.8203125,
				rotation : -1870868.107421875,
				radius : -1394078.9755859375,
			),
			geo : $client->geoPointEmpty(),
			address : $client->geoPointAddress(
				country_iso2 : '2RIFUpaxfBjT5lgG',
				state : 'FleOu0GYPDxIQBn3',
				city : 'ZObjHK9k1fzmn2t7',
				street : 'A6zynbODeqCv73x9',
			),
		),
		$client->mediaAreaSuggestedReaction(
			dark : true,
			flipped : true,
			coordinates : $client->mediaAreaCoordinates(
				x : -1848670.498046875,
				y : 858921.9287109375,
				w : -156032.2900390625,
				h : -36104.4267578125,
				rotation : -366026.171875,
				radius : 216613.9306640625,
			),
			reaction : $client->reactionEmpty(),
		),
		$client->mediaAreaChannelPost(
			coordinates : $client->mediaAreaCoordinates(
				x : 1897370.4912109375,
				y : -1743976.2021484375,
				w : 1897626.4384765625,
				h : 933289.943359375,
				rotation : -88842.4443359375,
				radius : -4668.8212890625,
			),
			channel_id : -3143526436478362398,
			msg_id : 15,
		),
		$client->inputMediaAreaChannelPost(
			coordinates : $client->mediaAreaCoordinates(
				x : 102855.337890625,
				y : 802227.060546875,
				w : -1483280.5283203125,
				h : -79245.6005859375,
				rotation : 220722.4228515625,
				radius : 1193808.5439453125,
			),
			channel : $client->get_input_channel(channel : '@LiveProto'),
			msg_id : 32,
		),
		$client->mediaAreaUrl(
			coordinates : $client->mediaAreaCoordinates(
				x : 294946.4169921875,
				y : -751020.4482421875,
				w : 1564443.078125,
				h : 1474990.732421875,
				rotation : 2059031.6748046875,
				radius : -1377913.3095703125,
			),
			url : 'https://docs.liveproto.dev',
		),
		$client->mediaAreaWeather(
			coordinates : $client->mediaAreaCoordinates(
				x : 20229.12890625,
				y : -1777645.7802734375,
				w : -1340704.3046875,
				h : 1344510.880859375,
				rotation : -776387.1337890625,
				radius : -639206.1552734375,
			),
			emoji : 'RbjLDwkXTMG9y2rW',
			temperature_c : 913958.068359375,
			color : 87,
		),
		$client->mediaAreaStarGift(
			coordinates : $client->mediaAreaCoordinates(
				x : -1415531.2529296875,
				y : -628990.3427734375,
				w : -1221848.1318359375,
				h : -1583744.0732421875,
				rotation : 687670.0693359375,
				radius : -350634.083984375,
			),
			slug : 'v10OqKxe6kVrEytH',
		),
	),
	caption : 'vD9ZiPUuNgG6spn8',
	entities : array(
		$client->messageEntityUnknown(
			offset : 0,
			length : 24,
		),
		$client->messageEntityMention(
			offset : 0,
			length : 24,
		),
		$client->messageEntityHashtag(
			offset : 0,
			length : 10,
		),
		$client->messageEntityBotCommand(
			offset : 0,
			length : 83,
		),
		$client->messageEntityUrl(
			offset : 0,
			length : 96,
		),
		$client->messageEntityEmail(
			offset : 0,
			length : 60,
		),
		$client->messageEntityBold(
			offset : 0,
			length : 45,
		),
		$client->messageEntityItalic(
			offset : 0,
			length : 23,
		),
		$client->messageEntityCode(
			offset : 0,
			length : 74,
		),
		$client->messageEntityPre(
			offset : 0,
			length : 0,
			language : 'wqHWPBcQf1MZ359y',
		),
		$client->messageEntityTextUrl(
			offset : 0,
			length : 81,
			url : 'https://docs.liveproto.dev',
		),
		$client->messageEntityMentionName(
			offset : 0,
			length : 18,
			user_id : 8583068692746468799,
		),
		$client->inputMessageEntityMentionName(
			offset : 0,
			length : 51,
			user_id : $client->get_input_user(user : '@TakNone'),
		),
		$client->messageEntityPhone(
			offset : 0,
			length : 23,
		),
		$client->messageEntityCashtag(
			offset : 0,
			length : 54,
		),
		$client->messageEntityUnderline(
			offset : 0,
			length : 16,
		),
		$client->messageEntityStrike(
			offset : 0,
			length : 99,
		),
		$client->messageEntityBankCard(
			offset : 0,
			length : 97,
		),
		$client->messageEntitySpoiler(
			offset : 0,
			length : 27,
		),
		$client->messageEntityCustomEmoji(
			offset : 0,
			length : 38,
			document_id : 7023422898039512068,
		),
		$client->messageEntityBlockquote(
			collapsed : true,
			offset : 0,
			length : 10,
		),
		$client->messageEntityFormattedDate(
			relative : true,
			short_time : true,
			long_time : true,
			short_date : true,
			long_date : true,
			day_of_week : true,
			offset : 0,
			length : 82,
			date : 88,
		),
		$client->messageEntityDiffInsert(
			offset : 0,
			length : 3,
		),
		$client->messageEntityDiffReplace(
			offset : 0,
			length : 51,
			old_text : 'rFCakhLVbgSc0It2',
		),
		$client->messageEntityDiffDelete(
			offset : 0,
			length : 34,
		),
		$client->messageEntityTonAddress(
			offset : 0,
			length : 7,
		),
	),
	privacy_rules : array(
		$client->inputPrivacyValueAllowContacts(),
		$client->inputPrivacyValueAllowAll(),
		$client->inputPrivacyValueAllowUsers(
			users : array($client->get_input_user(user : '@TakNone')),
		),
		$client->inputPrivacyValueDisallowContacts(),
		$client->inputPrivacyValueDisallowAll(),
		$client->inputPrivacyValueDisallowUsers(
			users : array($client->get_input_user(user : '@TakNone')),
		),
		$client->inputPrivacyValueAllowChatParticipants(
			chats : array(-3438588158222728322),
		),
		$client->inputPrivacyValueDisallowChatParticipants(
			chats : array(-4144257134677772522),
		),
		$client->inputPrivacyValueAllowCloseFriends(),
		$client->inputPrivacyValueAllowPremium(),
		$client->inputPrivacyValueAllowBots(),
		$client->inputPrivacyValueDisallowBots(),
	),
	music : $client->inputDocumentEmpty(),
);
```