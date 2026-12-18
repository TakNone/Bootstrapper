# help.premiumPromo

**Description** : *Telegram Premium promotion information*

**Layer** : 237

```tl
help.premiumPromo#5334759c status_text:string status_entities:Vector<MessageEntity> video_sections:Vector<string> videos:Vector<Document> period_options:Vector<PremiumSubscriptionOption> users:Vector<User> = help.PremiumPromo;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>status_text</mark> | [`string`](type/string) | Description of the current state of the user's Telegram Premium subscription |
| <mark>status_entities</mark> | [`Vector<MessageEntity>`](type/MessageEntity) | Message entities for styled text |
| <mark>video_sections</mark> | [`Vector<string>`](type/string) | A list of premium feature identifiers », associated to each video |
| <mark>videos</mark> | [`Vector<Document>`](type/Document) | A list of videos |
| <mark>period_options</mark> | [`Vector<PremiumSubscriptionOption>`](type/PremiumSubscriptionOption) | Telegram Premium subscription options |
| <mark>users</mark> | [`Vector<User>`](type/User) | Related user information |

---

## Type

[help.PremiumPromo](type/help.PremiumPromo)

---

## Example

```php
$helpPremiumPromo = $client->help->premiumPromo(
	status_text : 'xC3wkgYTKaSuc9sH',
	status_entities : array(
		$client->messageEntityUnknown(
			offset : 0,
			length : 91,
		),
		$client->messageEntityMention(
			offset : 0,
			length : 44,
		),
		$client->messageEntityHashtag(
			offset : 0,
			length : 88,
		),
		$client->messageEntityBotCommand(
			offset : 0,
			length : 29,
		),
		$client->messageEntityUrl(
			offset : 0,
			length : 45,
		),
		$client->messageEntityEmail(
			offset : 0,
			length : 40,
		),
		$client->messageEntityBold(
			offset : 0,
			length : 88,
		),
		$client->messageEntityItalic(
			offset : 0,
			length : 35,
		),
		$client->messageEntityCode(
			offset : 0,
			length : 13,
		),
		$client->messageEntityPre(
			offset : 0,
			length : 3,
			language : 'GeScZ0vMXqYh5Lsr',
		),
		$client->messageEntityTextUrl(
			offset : 0,
			length : 100,
			url : 'https://docs.liveproto.dev',
		),
		$client->messageEntityMentionName(
			offset : 0,
			length : 14,
			user_id : 814535428991554716,
		),
		$client->inputMessageEntityMentionName(
			offset : 0,
			length : 40,
			user_id : $client->get_input_user(user : '@TakNone'),
		),
		$client->messageEntityPhone(
			offset : 0,
			length : 84,
		),
		$client->messageEntityCashtag(
			offset : 0,
			length : 77,
		),
		$client->messageEntityUnderline(
			offset : 0,
			length : 45,
		),
		$client->messageEntityStrike(
			offset : 0,
			length : 39,
		),
		$client->messageEntityBankCard(
			offset : 0,
			length : 89,
		),
		$client->messageEntitySpoiler(
			offset : 0,
			length : 0,
		),
		$client->messageEntityCustomEmoji(
			offset : 0,
			length : 35,
			document_id : 7409391257062976244,
		),
		$client->messageEntityBlockquote(
			collapsed : true,
			offset : 0,
			length : 50,
		),
		$client->messageEntityFormattedDate(
			relative : true,
			short_time : true,
			long_time : true,
			short_date : true,
			long_date : true,
			day_of_week : true,
			offset : 0,
			length : 19,
			date : 2,
		),
		$client->messageEntityDiffInsert(
			offset : 0,
			length : 69,
		),
		$client->messageEntityDiffReplace(
			offset : 0,
			length : 64,
			old_text : 's7ylARKYC2qBv1w3',
		),
		$client->messageEntityDiffDelete(
			offset : 0,
			length : 16,
		),
		$client->messageEntityTonAddress(
			offset : 0,
			length : 55,
		),
	),
	video_sections : array('36RVetD8WTSZ0hqH'),
	videos : array(
		$client->documentEmpty(
			id : 7361214964916606218,
		),
		$client->document(
			id : 416805858385748033,
			access_hash : 3609349099859547082,
			file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			date : 62,
			mime_type : 'qgC8oRWheQtT7KlS',
			size : 3644224781431078252,
			thumbs : array(
				$client->photoSizeEmpty(
					type : 'wGXkyhKboH0TO5LQ',
				),
				$client->photoSize(
					type : 'rQalYGOCsfFiBUgI',
					w : 74,
					h : 8,
					size : 20,
				),
				$client->photoCachedSize(
					type : 'ApdnZ5PHXwBfFMe7',
					w : 65,
					h : 54,
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoStrippedSize(
					type : 'baLEqylUnmwS7vBs',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoSizeProgressive(
					type : 'rGaJuWFiBb7ecjsy',
					w : 43,
					h : 12,
					sizes : array(85),
				),
				$client->photoPathSize(
					type : '7qI19uODCj2UBRd3',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
			),
			video_thumbs : array(
				$client->videoSize(
					type : 'ln5hYbLAzHWNmxTC',
					w : 30,
					h : 7,
					size : 54,
					video_start_ts : 791156.9833984375,
				),
				$client->videoSizeEmojiMarkup(
					emoji_id : -7547859058361813095,
					background_colors : array(95),
				),
				$client->videoSizeStickerMarkup(
					stickerset : $client->inputStickerSetEmpty(),
					sticker_id : -2466504452869168197,
					background_colors : array(98),
				),
			),
			dc_id : 85,
			attributes : array(
				$client->documentAttributeImageSize(
					w : 65,
					h : 55,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : '5Oe91aKfcWBNmLXF',
					stickerset : $client->inputStickerSetEmpty(),
					mask_coords : $client->maskCoords(
						n : 38,
						x : -1141492.5439453125,
						y : 1336375.6787109375,
						zoom : -436943.744140625,
					),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : -1982039.19921875,
					w : 31,
					h : 7,
					preload_prefix_size : 65,
					video_start_ts : 1476898.4365234375,
					video_codec : 'Sv7iRAYQIlaxsXh6',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 86,
					title : 'HGvaEBQNoc67nm1f',
					performer : 'VHDgdnt2yavhuloE',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'fsKqk78YZcLVePuO',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'wyfW1e4TbziCdxV3',
					stickerset : $client->inputStickerSetEmpty(),
				),
			),
		),
	),
	period_options : array(
		$client->premiumSubscriptionOption(
			current : true,
			can_purchase_upgrade : true,
			transaction : 'ILyMzHeb7FnT2WGl',
			months : 2,
			currency : 'jkuwKg3E5UTz8ore',
			amount : -5326951584963160331,
			bot_url : 'https://docs.liveproto.dev',
			store_product : 'bV8dGoUnzjwKLZlf',
		),
	),
	users : array(
		$client->userEmpty(
			id : -1597670533104033862,
		),
		$client->user(
			self : true,
			contact : true,
			mutual_contact : true,
			deleted : true,
			bot : true,
			bot_chat_history : true,
			bot_nochats : true,
			verified : true,
			restricted : true,
			min : true,
			bot_inline_geo : true,
			support : true,
			scam : true,
			apply_min_photo : true,
			fake : true,
			bot_attach_menu : true,
			premium : true,
			attach_menu_enabled : true,
			bot_can_edit : true,
			close_friend : true,
			stories_hidden : true,
			stories_unavailable : true,
			contact_require_premium : true,
			bot_business : true,
			bot_has_main_app : true,
			bot_forum_view : true,
			bot_forum_can_manage_topics : true,
			bot_can_manage_bots : true,
			bot_guestchat : true,
			bot_guard : true,
			bot_forum_sidebar : true,
			id : 6836477674545636244,
			access_hash : -3615434976402403057,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 39,
			restriction_reason : array(
				$client->restrictionReason(
					platform : '4gPizLhluryGoejD',
					reason : '1eGngyS8p2s7Evwj',
					text : '1x52InAKf0CBljUX',
				),
			),
			bot_inline_placeholder : '7SyMfIGpKEqQLdiU',
			lang_code : 'mxCg5PXOoRZlNbtJ',
			emoji_status : $client->emojiStatusEmpty(),
			usernames : array(
				$client->username(
					editable : true,
					active : true,
					deletable : true,
					expired : true,
					username : 'TakNone',
				),
			),
			stories_max_id : $client->recentStory(
				live : true,
				max_id : 37,
			),
			color : $client->peerColor(
				color : 61,
				background_emoji_id : -8260211773802210293,
			),
			profile_color : $client->peerColor(
				color : 8,
				background_emoji_id : -3427805622775411873,
			),
			bot_active_users : 19,
			bot_verification_icon : -6898927533591495845,
			send_paid_messages_stars : 9110693319538869469,
			linked_community_id : -3785593831686490233,
		),
	),
);
```