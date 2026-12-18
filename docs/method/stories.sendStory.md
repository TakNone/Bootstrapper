# stories.sendStory

**Description** : *Uploads a Telegram Story*

**Layer** : 237

```tl
stories.sendStory#8f9e6898 flags:# pinned:flags.2?true noforwards:flags.4?true fwd_modified:flags.7?true peer:InputPeer media:InputMedia media_areas:flags.5?Vector<MediaArea> caption:flags.0?string entities:flags.1?Vector<MessageEntity> privacy_rules:Vector<InputPrivacyRule> random_id:long period:flags.3?int fwd_from_id:flags.6?InputPeer fwd_from_story:flags.6?int albums:flags.8?Vector<int> music:flags.9?InputDocument = Updates;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **pinned** | [`flags.2?true`](type/true) | Whether to add the story to the profile automatically upon expiration. If not set, the story will only be added to the archive, see here » for more info |
| **noforwards** | [`flags.4?true`](type/true) | If set, disables forwards, screenshots, and downloads |
| **fwd_modified** | [`flags.7?true`](type/true) | Set this flag when reposting stories with fwd_from_id+fwd_from_story, if the media was modified before reposting |
| <mark>peer</mark> | [`InputPeer`](type/InputPeer) | The peer to send the story as |
| <mark>media</mark> | [`InputMedia`](type/InputMedia) | The story media |
| **media_areas** | [`flags.5?Vector<MediaArea>`](type/MediaArea) | Media areas associated to the story, see here » for more info |
| **caption** | [`flags.0?string`](type/string) | Story caption |
| **entities** | [`flags.1?Vector<MessageEntity>`](type/MessageEntity) | Message entities for styled text, if allowed by the stories_entities client configuration parameter » |
| <mark>privacy_rules</mark> | [`Vector<InputPrivacyRule>`](type/InputPrivacyRule) | Privacy rules for the story, indicating who can or can't view the story |
| <mark>random_id</mark> | [`long`](type/long) | Unique client message ID required to prevent message resending. See here » for more info on random ID deduplication and updateMessageID mapping |
| **period** | [`flags.3?int`](type/int) | Period after which the story is moved to archive (and to the profile if pinned is set), in seconds; must be one of 6 * 3600, 12 * 3600, 86400, or 2 * 86400 for Telegram Premium users, and 86400 otherwise |
| **fwd_from_id** | [`flags.6?InputPeer`](type/InputPeer) | If set, indicates that this story is a repost of story with ID fwd_from_story posted by the peer in fwd_from_id |
| **fwd_from_story** | [`flags.6?int`](type/int) | If set, indicates that this story is a repost of story with ID fwd_from_story posted by the peer in fwd_from_id |
| **albums** | [`flags.8?Vector<int>`](type/int) | If set, adds the story to the specified albums |
| **music** | [`flags.9?InputDocument`](type/InputDocument) | If set, the audio track to play as background music for the story |

---

## Result

[Updates](type/Updates)

---

## Possible Errors

| Type | Code | Description |
| :---: | :---: | :--- |
| **BOOSTS_REQUIRED** | `400` | The specified channel must first be boosted by its users in order to perform this action |
| **BOT_ACCESS_FORBIDDEN** | `403` | The specified method can be used over a business connection for some operations, but the specified query attempted an operation that is not allowed over a business connection |
| **CHANNEL_INVALID** | `400` | The provided channel is invalid |
| **CHAT_ADMIN_REQUIRED** | `400` | You must be an admin in this chat to do this |
| **IMAGE_PROCESS_FAILED** | `400` | Failure while processing image |
| **MEDIA_CAPTION_TOO_LONG** | `400` | The caption is too long |
| **MEDIA_EMPTY** | `400` | The provided media object is invalid |
| **MEDIA_FILE_INVALID** | `400` | The specified media file is invalid |
| **MEDIA_TYPE_INVALID** | `400` | The specified media type cannot be used in stories |
| **MEDIA_VIDEO_STORY_MISSING** | `400` | A non-story video cannot be repubblished as a story (emitted when trying to resend a non-story video as a story using inputDocument) |
| **PEER_ID_INVALID** | `400` | The provided peer id is invalid |
| **PHOTO_INVALID_DIMENSIONS** | `400` | The photo dimensions are invalid |
| **PREMIUM_ACCOUNT_REQUIRED** | `400` | A premium account is required to execute this action |
| **REACTION_INVALID** | `400` | The specified reaction is invalid |
| **STORIES_TOO_MUCH** | `400` | You have hit the maximum active stories limit as specified by the story_expiring_limit_* client configuration parameters: you should buy a Premium subscription, delete an active story, or wait for the oldest story to expire |
| **STORY_PERIOD_INVALID** | `400` | The specified story period is invalid for this account |
| **VENUE_ID_INVALID** | `400` | The specified venue ID is invalid |
| **VIDEO_DURATION_INVALID** | `400` | The duration of the specified video is invalid |

---

## Example

```php
$updates = $client->stories->sendStory(
	pinned : true,
	noforwards : true,
	fwd_modified : true,
	peer : $client->get_input_peer(peer : '@LiveProtoChat'),
	media : $client->get_input_media_uploaded(path : 'file.mp4',file_type : Tak\Liveproto\Enums\FileType::DOCUMENT),
	media_areas : array(
		$client->mediaAreaVenue(
			coordinates : $client->mediaAreaCoordinates(
				x : 180099.642578125,
				y : 518375.4296875,
				w : -1729648.828125,
				h : -1228357.703125,
				rotation : -24643.263671875,
				radius : 1897205.2216796875,
			),
			geo : $client->geoPointEmpty(),
			title : 'ScujE95i06pwFbfM',
			address : 'VTprPECsf9jbZQc8',
			provider : 'oBVKvh4EGm8i3dub',
			venue_id : 'vfZQ19ojk0Oy5Clx',
			venue_type : 'vNUgMwOAmqyPWJop',
		),
		$client->inputMediaAreaVenue(
			coordinates : $client->mediaAreaCoordinates(
				x : -484572.2802734375,
				y : -1268702.5908203125,
				w : 731052.32421875,
				h : -1039955.3642578125,
				rotation : 55846.189453125,
				radius : 410576.1728515625,
			),
			query_id : 6092160850503817191,
			result_id : 'bCOwG9zcS8RhAFB6',
		),
		$client->mediaAreaGeoPoint(
			coordinates : $client->mediaAreaCoordinates(
				x : -1760741.8359375,
				y : -1096040.9267578125,
				w : 1923980.138671875,
				h : 2025697.458984375,
				rotation : -1511299.439453125,
				radius : -296541.7685546875,
			),
			geo : $client->geoPointEmpty(),
			address : $client->geoPointAddress(
				country_iso2 : 'VuCUOI4EZkbLtz91',
				state : 'PWeplcJKGN5TRXoh',
				city : 'eu9h3tZbA8YqXo7j',
				street : 'koHju316BxFREzcZ',
			),
		),
		$client->mediaAreaSuggestedReaction(
			dark : true,
			flipped : true,
			coordinates : $client->mediaAreaCoordinates(
				x : 354105.9404296875,
				y : -1836812.7880859375,
				w : -77671.7431640625,
				h : 2007363.7275390625,
				rotation : -1479564.03515625,
				radius : 729448.615234375,
			),
			reaction : $client->reactionEmpty(),
		),
		$client->mediaAreaChannelPost(
			coordinates : $client->mediaAreaCoordinates(
				x : 1130590.1044921875,
				y : 1964897.021484375,
				w : -427519.5576171875,
				h : 1598169.8955078125,
				rotation : -1354931.70703125,
				radius : 2014606.8740234375,
			),
			channel_id : -4626754572659495355,
			msg_id : 91,
		),
		$client->inputMediaAreaChannelPost(
			coordinates : $client->mediaAreaCoordinates(
				x : 749908.6337890625,
				y : 683712.294921875,
				w : -1491673.75,
				h : -2040145.5419921875,
				rotation : 1776316.30078125,
				radius : 1413229.6015625,
			),
			channel : $client->get_input_channel(channel : '@LiveProto'),
			msg_id : 55,
		),
		$client->mediaAreaUrl(
			coordinates : $client->mediaAreaCoordinates(
				x : 2022530.5595703125,
				y : -1673346.03515625,
				w : 1872584.904296875,
				h : 1137634.53125,
				rotation : 1416889.400390625,
				radius : -942491.9208984375,
			),
			url : 'https://docs.liveproto.dev',
		),
		$client->mediaAreaWeather(
			coordinates : $client->mediaAreaCoordinates(
				x : -1801880.9619140625,
				y : -1939935.7841796875,
				w : -947054.8466796875,
				h : -17118.59375,
				rotation : 985485.4951171875,
				radius : 375541.384765625,
			),
			emoji : 'nQJgpaitS647FVKG',
			temperature_c : 1822638.4150390625,
			color : 11,
		),
		$client->mediaAreaStarGift(
			coordinates : $client->mediaAreaCoordinates(
				x : 1993750.1240234375,
				y : -1134488.197265625,
				w : -33741.5498046875,
				h : -1454887.953125,
				rotation : 1993125.130859375,
				radius : -1900924.15234375,
			),
			slug : 'mltKdn5Qu4MzZaWv',
		),
	),
	caption : 'IU1STfkZas83Wr2d',
	entities : array(
		$client->messageEntityUnknown(
			offset : 0,
			length : 37,
		),
		$client->messageEntityMention(
			offset : 0,
			length : 66,
		),
		$client->messageEntityHashtag(
			offset : 0,
			length : 70,
		),
		$client->messageEntityBotCommand(
			offset : 0,
			length : 29,
		),
		$client->messageEntityUrl(
			offset : 0,
			length : 83,
		),
		$client->messageEntityEmail(
			offset : 0,
			length : 57,
		),
		$client->messageEntityBold(
			offset : 0,
			length : 2,
		),
		$client->messageEntityItalic(
			offset : 0,
			length : 12,
		),
		$client->messageEntityCode(
			offset : 0,
			length : 84,
		),
		$client->messageEntityPre(
			offset : 0,
			length : 48,
			language : '6htZKsqUDEJcWA3V',
		),
		$client->messageEntityTextUrl(
			offset : 0,
			length : 73,
			url : 'https://docs.liveproto.dev',
		),
		$client->messageEntityMentionName(
			offset : 0,
			length : 100,
			user_id : 4157644742697180101,
		),
		$client->inputMessageEntityMentionName(
			offset : 0,
			length : 76,
			user_id : $client->get_input_user(user : '@TakNone'),
		),
		$client->messageEntityPhone(
			offset : 0,
			length : 79,
		),
		$client->messageEntityCashtag(
			offset : 0,
			length : 7,
		),
		$client->messageEntityUnderline(
			offset : 0,
			length : 4,
		),
		$client->messageEntityStrike(
			offset : 0,
			length : 86,
		),
		$client->messageEntityBankCard(
			offset : 0,
			length : 22,
		),
		$client->messageEntitySpoiler(
			offset : 0,
			length : 36,
		),
		$client->messageEntityCustomEmoji(
			offset : 0,
			length : 97,
			document_id : 3774163016219954340,
		),
		$client->messageEntityBlockquote(
			collapsed : true,
			offset : 0,
			length : 6,
		),
		$client->messageEntityFormattedDate(
			relative : true,
			short_time : true,
			long_time : true,
			short_date : true,
			long_date : true,
			day_of_week : true,
			offset : 0,
			length : 48,
			date : 85,
		),
		$client->messageEntityDiffInsert(
			offset : 0,
			length : 67,
		),
		$client->messageEntityDiffReplace(
			offset : 0,
			length : 4,
			old_text : 'etQn6HBANhIYd8bW',
		),
		$client->messageEntityDiffDelete(
			offset : 0,
			length : 67,
		),
		$client->messageEntityTonAddress(
			offset : 0,
			length : 97,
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
			chats : array(145643479346813410),
		),
		$client->inputPrivacyValueDisallowChatParticipants(
			chats : array(-8449148864435399764),
		),
		$client->inputPrivacyValueAllowCloseFriends(),
		$client->inputPrivacyValueAllowPremium(),
		$client->inputPrivacyValueAllowBots(),
		$client->inputPrivacyValueDisallowBots(),
	),
	random_id : -4975539833010325186,
	period : 28,
	fwd_from_id : $client->get_input_peer(peer : '@LiveProtoChat'),
	fwd_from_story : 53,
	albums : array(87),
	music : $client->inputDocumentEmpty(),
);
```