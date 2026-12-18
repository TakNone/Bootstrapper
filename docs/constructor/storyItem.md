# storyItem

**Description** : *Represents a story*

**Layer** : 237

```tl
storyItem#16a4b93c flags:# pinned:flags.5?true public:flags.7?true close_friends:flags.8?true min:flags.9?true noforwards:flags.10?true edited:flags.11?true contacts:flags.12?true selected_contacts:flags.13?true out:flags.16?true id:int date:int from_id:flags.18?Peer fwd_from:flags.17?StoryFwdHeader expire_date:int caption:flags.0?string entities:flags.1?Vector<MessageEntity> media:MessageMedia media_areas:flags.14?Vector<MediaArea> privacy:flags.2?Vector<PrivacyRule> views:flags.3?StoryViews sent_reaction:flags.15?Reaction albums:flags.19?Vector<int> music:flags.20?Document = StoryItem;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **pinned** | [`flags.5?true`](type/true) | Whether this story is pinned on the user's profile |
| **public** | [`flags.7?true`](type/true) | Whether this story is public and can be viewed by everyone |
| **close_friends** | [`flags.8?true`](type/true) | Whether this story can only be viewed by our close friends, see here » for more info |
| **min** | [`flags.9?true`](type/true) | Full information about this story was omitted for space and performance reasons; use stories.getStoriesByID to fetch full info about this story when and if needed |
| **noforwards** | [`flags.10?true`](type/true) | Whether this story is protected and thus cannot be forwarded; clients should also prevent users from saving attached media (i.e. videos should only be streamed, photos should be kept in RAM, et cetera) |
| **edited** | [`flags.11?true`](type/true) | Indicates whether the story was edited |
| **contacts** | [`flags.12?true`](type/true) | Whether this story can only be viewed by our contacts |
| **selected_contacts** | [`flags.13?true`](type/true) | Whether this story can only be viewed by a select list of our contacts |
| **out** | [`flags.16?true`](type/true) | indicates whether we sent this story |
| <mark>id</mark> | [`int`](type/int) | ID of the story |
| <mark>date</mark> | [`int`](type/int) | When was the story posted |
| **from_id** | [`flags.18?Peer`](type/Peer) | Sender of the story |
| **fwd_from** | [`flags.17?StoryFwdHeader`](type/StoryFwdHeader) | For reposted stories », contains info about the original story |
| <mark>expire_date</mark> | [`int`](type/int) | When does the story expire |
| **caption** | [`flags.0?string`](type/string) | Story caption |
| **entities** | [`flags.1?Vector<MessageEntity>`](type/MessageEntity) | Message entities for styled text |
| <mark>media</mark> | [`MessageMedia`](type/MessageMedia) | Story media |
| **media_areas** | [`flags.14?Vector<MediaArea>`](type/MediaArea) | List of media areas, see here » for more info on media areas |
| **privacy** | [`flags.2?Vector<PrivacyRule>`](type/PrivacyRule) | Privacy rules indicating who can and can't view this story |
| **views** | [`flags.3?StoryViews`](type/StoryViews) | View date and reaction information |
| **sent_reaction** | [`flags.15?Reaction`](type/Reaction) | The reaction we sent |
| **albums** | [`flags.19?Vector<int>`](type/int) | Albums this story is part of |
| **music** | [`flags.20?Document`](type/Document) | If set, the audio track played as background music for the story |

---

## Type

[StoryItem](type/StoryItem)

---

## Example

```php
$storyItem = $client->storyItem(
	pinned : true,
	public : true,
	close_friends : true,
	min : true,
	noforwards : true,
	edited : true,
	contacts : true,
	selected_contacts : true,
	out : true,
	id : 87,
	date : 68,
	from_id : $client->peerUser(
		user_id : -889633319908788318,
	),
	fwd_from : $client->storyFwdHeader(
		modified : true,
		from : $client->peerUser(
			user_id : -8613222225311135234,
		),
		from_name : 'SxQTjmyJBwODXPIl',
		story_id : 29,
	),
	expire_date : 37,
	caption : 'A7GFzdW03sC1uVbf',
	entities : array(
		$client->messageEntityUnknown(
			offset : 0,
			length : 79,
		),
		$client->messageEntityMention(
			offset : 0,
			length : 62,
		),
		$client->messageEntityHashtag(
			offset : 0,
			length : 45,
		),
		$client->messageEntityBotCommand(
			offset : 0,
			length : 78,
		),
		$client->messageEntityUrl(
			offset : 0,
			length : 59,
		),
		$client->messageEntityEmail(
			offset : 0,
			length : 84,
		),
		$client->messageEntityBold(
			offset : 0,
			length : 5,
		),
		$client->messageEntityItalic(
			offset : 0,
			length : 5,
		),
		$client->messageEntityCode(
			offset : 0,
			length : 29,
		),
		$client->messageEntityPre(
			offset : 0,
			length : 82,
			language : 'vQRsZebuHiLOD4U7',
		),
		$client->messageEntityTextUrl(
			offset : 0,
			length : 78,
			url : 'https://docs.liveproto.dev',
		),
		$client->messageEntityMentionName(
			offset : 0,
			length : 98,
			user_id : -662715976184993789,
		),
		$client->inputMessageEntityMentionName(
			offset : 0,
			length : 14,
			user_id : $client->get_input_user(user : '@TakNone'),
		),
		$client->messageEntityPhone(
			offset : 0,
			length : 60,
		),
		$client->messageEntityCashtag(
			offset : 0,
			length : 35,
		),
		$client->messageEntityUnderline(
			offset : 0,
			length : 32,
		),
		$client->messageEntityStrike(
			offset : 0,
			length : 47,
		),
		$client->messageEntityBankCard(
			offset : 0,
			length : 17,
		),
		$client->messageEntitySpoiler(
			offset : 0,
			length : 91,
		),
		$client->messageEntityCustomEmoji(
			offset : 0,
			length : 73,
			document_id : -5807558640491461256,
		),
		$client->messageEntityBlockquote(
			collapsed : true,
			offset : 0,
			length : 59,
		),
		$client->messageEntityFormattedDate(
			relative : true,
			short_time : true,
			long_time : true,
			short_date : true,
			long_date : true,
			day_of_week : true,
			offset : 0,
			length : 81,
			date : 59,
		),
		$client->messageEntityDiffInsert(
			offset : 0,
			length : 35,
		),
		$client->messageEntityDiffReplace(
			offset : 0,
			length : 93,
			old_text : 'T5XVqArfSLas9wt1',
		),
		$client->messageEntityDiffDelete(
			offset : 0,
			length : 27,
		),
		$client->messageEntityTonAddress(
			offset : 0,
			length : 52,
		),
	),
	media : $client->messageMediaEmpty(),
	media_areas : array(
		$client->mediaAreaVenue(
			coordinates : $client->mediaAreaCoordinates(
				x : 983598.1416015625,
				y : -1568983.6962890625,
				w : 1261178.8740234375,
				h : -59800.0205078125,
				rotation : -1119650.529296875,
				radius : -1392999.7490234375,
			),
			geo : $client->geoPointEmpty(),
			title : 'kO2TcdwXWsGVBY81',
			address : 'pVXFLUWRkd9CBnIJ',
			provider : 'I5Bk37MFGoVnrNlc',
			venue_id : 'Mln0bQ1fmYHFJLrC',
			venue_type : 'ZqK4rJVGiskFeAU5',
		),
		$client->inputMediaAreaVenue(
			coordinates : $client->mediaAreaCoordinates(
				x : -1933785.75,
				y : 2033889.681640625,
				w : -1859320.06640625,
				h : 90099.68359375,
				rotation : -2016446.494140625,
				radius : -1301144.10546875,
			),
			query_id : 8356599523806816113,
			result_id : 'h6W3KYH1P4vFClLz',
		),
		$client->mediaAreaGeoPoint(
			coordinates : $client->mediaAreaCoordinates(
				x : 1679862.3603515625,
				y : -572760.1123046875,
				w : 1215665.103515625,
				h : -805776.77734375,
				rotation : -815867.822265625,
				radius : -1427904.1474609375,
			),
			geo : $client->geoPointEmpty(),
			address : $client->geoPointAddress(
				country_iso2 : 'Mkn0iJmxUIjdeFfN',
				state : 'bau1ZCIBpUN3dqYo',
				city : '07cngk9xqmADKFLQ',
				street : 'DqVGrFNoZEAQ2Opa',
			),
		),
		$client->mediaAreaSuggestedReaction(
			dark : true,
			flipped : true,
			coordinates : $client->mediaAreaCoordinates(
				x : 1415028.0634765625,
				y : 1498014.6337890625,
				w : -97143.7490234375,
				h : 1443591.302734375,
				rotation : -588125.7763671875,
				radius : 714612.5205078125,
			),
			reaction : $client->reactionEmpty(),
		),
		$client->mediaAreaChannelPost(
			coordinates : $client->mediaAreaCoordinates(
				x : -1796419.6123046875,
				y : -1740102.27734375,
				w : 1090548.1015625,
				h : -769153.6318359375,
				rotation : 1358262.3974609375,
				radius : -1781493.796875,
			),
			channel_id : 3057601656458987589,
			msg_id : 40,
		),
		$client->inputMediaAreaChannelPost(
			coordinates : $client->mediaAreaCoordinates(
				x : 1739852.2646484375,
				y : 874871.3193359375,
				w : -553239.650390625,
				h : 1571959.0087890625,
				rotation : 347171.9111328125,
				radius : -1891042.85546875,
			),
			channel : $client->get_input_channel(channel : '@LiveProto'),
			msg_id : 71,
		),
		$client->mediaAreaUrl(
			coordinates : $client->mediaAreaCoordinates(
				x : -656637.646484375,
				y : 110307.3271484375,
				w : -451631.935546875,
				h : 777738.7470703125,
				rotation : -734648.1376953125,
				radius : -1271270.7578125,
			),
			url : 'https://docs.liveproto.dev',
		),
		$client->mediaAreaWeather(
			coordinates : $client->mediaAreaCoordinates(
				x : -371100.712890625,
				y : 2063310.05859375,
				w : 599979.9462890625,
				h : 728906.517578125,
				rotation : 893644.5166015625,
				radius : -854274.365234375,
			),
			emoji : 'zHX8uRoLCpEh3F7T',
			temperature_c : 1198893.2802734375,
			color : 5,
		),
		$client->mediaAreaStarGift(
			coordinates : $client->mediaAreaCoordinates(
				x : -553568.3515625,
				y : 1664561.4052734375,
				w : -1396833.8876953125,
				h : -396897.2802734375,
				rotation : 1506649.0458984375,
				radius : 1637935.3115234375,
			),
			slug : 'AkK30hd8PTUyCJlD',
		),
	),
	privacy : array(
		$client->privacyValueAllowContacts(),
		$client->privacyValueAllowAll(),
		$client->privacyValueAllowUsers(
			users : array(-2878629233042419984),
		),
		$client->privacyValueDisallowContacts(),
		$client->privacyValueDisallowAll(),
		$client->privacyValueDisallowUsers(
			users : array(-9182497932816241009),
		),
		$client->privacyValueAllowChatParticipants(
			chats : array(6061320508528248905),
		),
		$client->privacyValueDisallowChatParticipants(
			chats : array(-7834274960327269160),
		),
		$client->privacyValueAllowCloseFriends(),
		$client->privacyValueAllowPremium(),
		$client->privacyValueAllowBots(),
		$client->privacyValueDisallowBots(),
	),
	views : $client->storyViews(
		has_viewers : true,
		views_count : 30,
		forwards_count : 76,
		reactions : array(
			$client->reactionCount(
				chosen_order : 28,
				reaction : $client->reactionEmpty(),
				count : 10,
			),
		),
		reactions_count : 2,
		recent_viewers : array(4074810826761242880),
	),
	sent_reaction : $client->reactionEmpty(),
	albums : array(38),
	music : $client->documentEmpty(
		id : 393891580910408726,
	),
);
```