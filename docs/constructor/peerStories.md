# peerStories

**Description** : *Stories associated to a peer*

**Layer** : 237

```tl
peerStories#9a35e999 flags:# peer:Peer max_read_id:flags.0?int stories:Vector<StoryItem> = PeerStories;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>peer</mark> | [`Peer`](type/Peer) | The peer |
| **max_read_id** | [`flags.0?int`](type/int) | If set, contains the ID of the maximum read story |
| <mark>stories</mark> | [`Vector<StoryItem>`](type/StoryItem) | Stories |

---

## Type

[PeerStories](type/PeerStories)

---

## Example

```php
$peerStories = $client->peerStories(
	peer : $client->peerUser(
		user_id : 7407373957768269584,
	),
	max_read_id : 8,
	stories : array(
		$client->storyItemDeleted(
			id : 33,
		),
		$client->storyItemSkipped(
			close_friends : true,
			live : true,
			id : 75,
			date : 65,
			expire_date : 73,
		),
		$client->storyItem(
			pinned : true,
			public : true,
			close_friends : true,
			min : true,
			noforwards : true,
			edited : true,
			contacts : true,
			selected_contacts : true,
			out : true,
			id : 37,
			date : 41,
			from_id : $client->peerUser(
				user_id : -1119310375385862812,
			),
			fwd_from : $client->storyFwdHeader(
				modified : true,
				from : $client->peerUser(
					user_id : 621129963398304628,
				),
				from_name : 'TgjdEN1CxZMbPF97',
				story_id : 96,
			),
			expire_date : 20,
			caption : 'HytnJdfi25Tor9eW',
			entities : array(
				$client->messageEntityUnknown(
					offset : 0,
					length : 72,
				),
				$client->messageEntityMention(
					offset : 0,
					length : 49,
				),
				$client->messageEntityHashtag(
					offset : 0,
					length : 20,
				),
				$client->messageEntityBotCommand(
					offset : 0,
					length : 4,
				),
				$client->messageEntityUrl(
					offset : 0,
					length : 63,
				),
				$client->messageEntityEmail(
					offset : 0,
					length : 28,
				),
				$client->messageEntityBold(
					offset : 0,
					length : 21,
				),
				$client->messageEntityItalic(
					offset : 0,
					length : 4,
				),
				$client->messageEntityCode(
					offset : 0,
					length : 81,
				),
				$client->messageEntityPre(
					offset : 0,
					length : 47,
					language : 'Z8Gg7q0VbHWYL1oa',
				),
				$client->messageEntityTextUrl(
					offset : 0,
					length : 68,
					url : 'https://docs.liveproto.dev',
				),
				$client->messageEntityMentionName(
					offset : 0,
					length : 96,
					user_id : 2916900232317277640,
				),
				$client->inputMessageEntityMentionName(
					offset : 0,
					length : 88,
					user_id : $client->get_input_user(user : '@TakNone'),
				),
				$client->messageEntityPhone(
					offset : 0,
					length : 19,
				),
				$client->messageEntityCashtag(
					offset : 0,
					length : 41,
				),
				$client->messageEntityUnderline(
					offset : 0,
					length : 27,
				),
				$client->messageEntityStrike(
					offset : 0,
					length : 52,
				),
				$client->messageEntityBankCard(
					offset : 0,
					length : 41,
				),
				$client->messageEntitySpoiler(
					offset : 0,
					length : 69,
				),
				$client->messageEntityCustomEmoji(
					offset : 0,
					length : 45,
					document_id : 7056091303549452752,
				),
				$client->messageEntityBlockquote(
					collapsed : true,
					offset : 0,
					length : 89,
				),
				$client->messageEntityFormattedDate(
					relative : true,
					short_time : true,
					long_time : true,
					short_date : true,
					long_date : true,
					day_of_week : true,
					offset : 0,
					length : 98,
					date : 91,
				),
				$client->messageEntityDiffInsert(
					offset : 0,
					length : 4,
				),
				$client->messageEntityDiffReplace(
					offset : 0,
					length : 64,
					old_text : 'jNtaVGmS6q7L3lrF',
				),
				$client->messageEntityDiffDelete(
					offset : 0,
					length : 95,
				),
				$client->messageEntityTonAddress(
					offset : 0,
					length : 78,
				),
			),
			media : $client->messageMediaEmpty(),
			media_areas : array(
				$client->mediaAreaVenue(
					coordinates : $client->mediaAreaCoordinates(
						x : -348114.970703125,
						y : -344923.1240234375,
						w : -613164.1484375,
						h : -84200.765625,
						rotation : -432016.8173828125,
						radius : 795447.521484375,
					),
					geo : $client->geoPointEmpty(),
					title : 'IxZoMaNsget9y4d7',
					address : 'HBn2ALNVRwD6XJIx',
					provider : 'avld0rTMh1mtAKUk',
					venue_id : '5PVoMhbOGx9ml4DI',
					venue_type : 'ufmNUgtTl612yrjn',
				),
				$client->inputMediaAreaVenue(
					coordinates : $client->mediaAreaCoordinates(
						x : 165589.640625,
						y : -727920.8095703125,
						w : 1738957.6025390625,
						h : -1613579.8603515625,
						rotation : 614793.30859375,
						radius : -550835.05859375,
					),
					query_id : -4312404220018929238,
					result_id : 'q1Hvb8ZQlpBoygdS',
				),
				$client->mediaAreaGeoPoint(
					coordinates : $client->mediaAreaCoordinates(
						x : 582406.1650390625,
						y : 1578691.0830078125,
						w : -955391.6875,
						h : 344171.1513671875,
						rotation : 314200.6484375,
						radius : 1725421.42578125,
					),
					geo : $client->geoPointEmpty(),
					address : $client->geoPointAddress(
						country_iso2 : 'dFXIxqug4GL39eHk',
						state : 'XiAVwh5auSOtMIP0',
						city : 'oJm2NzQdB1F9ilC0',
						street : 'fjrY2GPWXd7aytcZ',
					),
				),
				$client->mediaAreaSuggestedReaction(
					dark : true,
					flipped : true,
					coordinates : $client->mediaAreaCoordinates(
						x : -975248.876953125,
						y : 224340.298828125,
						w : -118947.09375,
						h : -1248880.1064453125,
						rotation : -69466.5146484375,
						radius : 819125.13671875,
					),
					reaction : $client->reactionEmpty(),
				),
				$client->mediaAreaChannelPost(
					coordinates : $client->mediaAreaCoordinates(
						x : -498309.9580078125,
						y : -1936229.982421875,
						w : 1194634.10546875,
						h : -718433.85546875,
						rotation : 1509328.3955078125,
						radius : -159798.9287109375,
					),
					channel_id : 4159739818877090989,
					msg_id : 3,
				),
				$client->inputMediaAreaChannelPost(
					coordinates : $client->mediaAreaCoordinates(
						x : 311764.732421875,
						y : -1050154.5810546875,
						w : -1738034.4326171875,
						h : -52795.8662109375,
						rotation : 1761942.1396484375,
						radius : 600917.69921875,
					),
					channel : $client->get_input_channel(channel : '@LiveProto'),
					msg_id : 93,
				),
				$client->mediaAreaUrl(
					coordinates : $client->mediaAreaCoordinates(
						x : -2025512.197265625,
						y : 1613123.3125,
						w : 1464494.4970703125,
						h : 824728.1103515625,
						rotation : 349305.4384765625,
						radius : -1660243.8955078125,
					),
					url : 'https://docs.liveproto.dev',
				),
				$client->mediaAreaWeather(
					coordinates : $client->mediaAreaCoordinates(
						x : 574672.1181640625,
						y : 963894.5400390625,
						w : -721687.2509765625,
						h : -1189549.5712890625,
						rotation : 297372.99609375,
						radius : -1636113.3427734375,
					),
					emoji : 'pAnmbe6kPQTRE2Da',
					temperature_c : 1267596.8671875,
					color : 66,
				),
				$client->mediaAreaStarGift(
					coordinates : $client->mediaAreaCoordinates(
						x : -890998.8212890625,
						y : -491802.494140625,
						w : -1544159.5869140625,
						h : 1715746.5810546875,
						rotation : 835392.0986328125,
						radius : -1219236.595703125,
					),
					slug : 'bPZ1eXJV3CDpk8yI',
				),
			),
			privacy : array(
				$client->privacyValueAllowContacts(),
				$client->privacyValueAllowAll(),
				$client->privacyValueAllowUsers(
					users : array(-8553553709633275743),
				),
				$client->privacyValueDisallowContacts(),
				$client->privacyValueDisallowAll(),
				$client->privacyValueDisallowUsers(
					users : array(-1607733457239754556),
				),
				$client->privacyValueAllowChatParticipants(
					chats : array(8576126122666365734),
				),
				$client->privacyValueDisallowChatParticipants(
					chats : array(-7620555736141451820),
				),
				$client->privacyValueAllowCloseFriends(),
				$client->privacyValueAllowPremium(),
				$client->privacyValueAllowBots(),
				$client->privacyValueDisallowBots(),
			),
			views : $client->storyViews(
				has_viewers : true,
				views_count : 29,
				forwards_count : 66,
				reactions : array(
					$client->reactionCount(
						chosen_order : 64,
						reaction : $client->reactionEmpty(...),
						count : 77,
					),
				),
				reactions_count : 22,
				recent_viewers : array(-4100907827981997791),
			),
			sent_reaction : $client->reactionEmpty(),
			albums : array(8),
			music : $client->documentEmpty(
				id : 7764690523668505382,
			),
		),
	),
);
```