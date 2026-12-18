# messages.botResults

**Description** : *Result of a query to an inline bot*

**Layer** : 237

```tl
messages.botResults#e021f2f6 flags:# gallery:flags.0?true query_id:long next_offset:flags.1?string switch_pm:flags.2?InlineBotSwitchPM switch_webview:flags.3?InlineBotWebView results:Vector<BotInlineResult> cache_time:int users:Vector<User> = messages.BotResults;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **gallery** | [`flags.0?true`](type/true) | Whether the result is a picture gallery |
| <mark>query_id</mark> | [`long`](type/long) | Query ID |
| **next_offset** | [`flags.1?string`](type/string) | The next offset to use when navigating through results |
| **switch_pm** | [`flags.2?InlineBotSwitchPM`](type/InlineBotSwitchPM) | Shown as a button on top of the remaining inline result list; if clicked, redirects the user to a private chat with the bot with the specified start parameter |
| **switch_webview** | [`flags.3?InlineBotWebView`](type/InlineBotWebView) | Shown as a button on top of the remaining inline result list; if clicked, opens the specified inline mode mini app |
| <mark>results</mark> | [`Vector<BotInlineResult>`](type/BotInlineResult) | The results |
| <mark>cache_time</mark> | [`int`](type/int) | Caching validity of the results |
| <mark>users</mark> | [`Vector<User>`](type/User) | Users mentioned in the results |

---

## Type

[messages.BotResults](type/messages.BotResults)

---

## Example

```php
$messagesBotResults = $client->messages->botResults(
	gallery : true,
	query_id : -146587537468831954,
	next_offset : 'waIWmJcl5OprvsBn',
	switch_pm : $client->inlineBotSwitchPM(
		text : 'Ybl4Ls8IBkSiT5zg',
		start_param : 'YvD8K41BJGbqHnPT',
	),
	switch_webview : $client->inlineBotWebView(
		text : 'gVFiOSG3N8k9sdnt',
		url : 'https://docs.liveproto.dev',
	),
	results : array(
		$client->botInlineResult(
			id : 'iQHrqJnSKoy29fFs',
			type : 'wDQa7Vt2OHzByr5M',
			title : 'IgCMiBD9mt3yVPQJ',
			description : 'nRecuMsdUIjt0YVy',
			url : 'https://docs.liveproto.dev',
			thumb : $client->webDocument(
				url : 'https://docs.liveproto.dev',
				access_hash : 1713413645130221596,
				size : 77,
				mime_type : 'zoB12C3yJStZAIO7',
				attributes : array(
					$client->documentAttributeImageSize(
						w : 68,
						h : 51,
					),
					$client->documentAttributeAnimated(),
					$client->documentAttributeSticker(
						mask : true,
						alt : 'zASxgMuvDOT9wYfc',
						stickerset : $client->inputStickerSetEmpty(...),
						mask_coords : $client->maskCoords(...),
					),
					$client->documentAttributeVideo(
						round_message : true,
						supports_streaming : true,
						nosound : true,
						duration : 426246.6455078125,
						w : 91,
						h : 25,
						preload_prefix_size : 89,
						video_start_ts : 1787436.576171875,
						video_codec : 'CiM2GDlk1jLP6BON',
					),
					$client->documentAttributeAudio(
						voice : true,
						duration : 53,
						title : 'RkIXE7yhqAi42lgs',
						performer : '6WhRz20AcEdZiyNk',
						waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->documentAttributeFilename(
						file_name : 'E6uKWfBJ5QNrIFtb',
					),
					$client->documentAttributeHasStickers(),
					$client->documentAttributeCustomEmoji(
						free : true,
						text_color : true,
						alt : 'ENlQ3qpV5Kf7Ck68',
						stickerset : $client->inputStickerSetEmpty(...),
					),
				),
			),
			content : $client->webDocument(
				url : 'https://docs.liveproto.dev',
				access_hash : -6013191073495482806,
				size : 87,
				mime_type : 'ry9KH6xw3cMlgh58',
				attributes : array(
					$client->documentAttributeImageSize(
						w : 82,
						h : 61,
					),
					$client->documentAttributeAnimated(),
					$client->documentAttributeSticker(
						mask : true,
						alt : 'bTgqy45OWZtpmFP7',
						stickerset : $client->inputStickerSetEmpty(...),
						mask_coords : $client->maskCoords(...),
					),
					$client->documentAttributeVideo(
						round_message : true,
						supports_streaming : true,
						nosound : true,
						duration : -251115.04296875,
						w : 50,
						h : 9,
						preload_prefix_size : 11,
						video_start_ts : 1469870.748046875,
						video_codec : 'X0njlksG3BY7tOmQ',
					),
					$client->documentAttributeAudio(
						voice : true,
						duration : 90,
						title : '1qRUQj3sCzMETYlZ',
						performer : 'QwWyEbIq8Vn5dat9',
						waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->documentAttributeFilename(
						file_name : 'n86EItLOu2s4azcj',
					),
					$client->documentAttributeHasStickers(),
					$client->documentAttributeCustomEmoji(
						free : true,
						text_color : true,
						alt : 'CkR7fH6eM89lE4nS',
						stickerset : $client->inputStickerSetEmpty(...),
					),
				),
			),
			send_message : $client->botInlineMessageMediaAuto(
				invert_media : true,
				message : 'TE1n6l87wORibYjA',
				entities : array(
					$client->messageEntityUnknown(
						offset : 0,
						length : 18,
					),
					$client->messageEntityMention(
						offset : 0,
						length : 23,
					),
					$client->messageEntityHashtag(
						offset : 0,
						length : 36,
					),
					$client->messageEntityBotCommand(
						offset : 0,
						length : 66,
					),
					$client->messageEntityUrl(
						offset : 0,
						length : 16,
					),
					$client->messageEntityEmail(
						offset : 0,
						length : 72,
					),
					$client->messageEntityBold(
						offset : 0,
						length : 31,
					),
					$client->messageEntityItalic(
						offset : 0,
						length : 10,
					),
					$client->messageEntityCode(
						offset : 0,
						length : 59,
					),
					$client->messageEntityPre(
						offset : 0,
						length : 82,
						language : 'ODclku6objLJIUix',
					),
					$client->messageEntityTextUrl(
						offset : 0,
						length : 64,
						url : 'https://docs.liveproto.dev',
					),
					$client->messageEntityMentionName(
						offset : 0,
						length : 41,
						user_id : 6165096016613685317,
					),
					$client->inputMessageEntityMentionName(
						offset : 0,
						length : 10,
						user_id : $client->get_input_user(user : '@TakNone'),
					),
					$client->messageEntityPhone(
						offset : 0,
						length : 56,
					),
					$client->messageEntityCashtag(
						offset : 0,
						length : 72,
					),
					$client->messageEntityUnderline(
						offset : 0,
						length : 28,
					),
					$client->messageEntityStrike(
						offset : 0,
						length : 89,
					),
					$client->messageEntityBankCard(
						offset : 0,
						length : 86,
					),
					$client->messageEntitySpoiler(
						offset : 0,
						length : 88,
					),
					$client->messageEntityCustomEmoji(
						offset : 0,
						length : 27,
						document_id : -5707433038037850140,
					),
					$client->messageEntityBlockquote(
						collapsed : true,
						offset : 0,
						length : 78,
					),
					$client->messageEntityFormattedDate(
						relative : true,
						short_time : true,
						long_time : true,
						short_date : true,
						long_date : true,
						day_of_week : true,
						offset : 0,
						length : 95,
						date : 58,
					),
					$client->messageEntityDiffInsert(
						offset : 0,
						length : 82,
					),
					$client->messageEntityDiffReplace(
						offset : 0,
						length : 29,
						old_text : 'R6abXjyl9V1YGJW0',
					),
					$client->messageEntityDiffDelete(
						offset : 0,
						length : 50,
					),
					$client->messageEntityTonAddress(
						offset : 0,
						length : 40,
					),
				),
				reply_markup : $client->replyKeyboardHide(
					selective : true,
				),
			),
		),
		$client->botInlineMediaResult(
			id : 'YltvOEbGpkFDMwro',
			type : 'qjYSNHmM7TJye4z5',
			photo : $client->photoEmpty(
				id : -7264335715982783897,
			),
			document : $client->documentEmpty(
				id : 5674988501542857159,
			),
			title : 'H1z6QInvjBMxLsDy',
			description : '5wQEDaV3ANbm8xGP',
			send_message : $client->botInlineMessageMediaAuto(
				invert_media : true,
				message : 'BiUS6hOwEo2I73HV',
				entities : array(
					$client->messageEntityUnknown(
						offset : 0,
						length : 5,
					),
					$client->messageEntityMention(
						offset : 0,
						length : 47,
					),
					$client->messageEntityHashtag(
						offset : 0,
						length : 29,
					),
					$client->messageEntityBotCommand(
						offset : 0,
						length : 50,
					),
					$client->messageEntityUrl(
						offset : 0,
						length : 40,
					),
					$client->messageEntityEmail(
						offset : 0,
						length : 18,
					),
					$client->messageEntityBold(
						offset : 0,
						length : 64,
					),
					$client->messageEntityItalic(
						offset : 0,
						length : 29,
					),
					$client->messageEntityCode(
						offset : 0,
						length : 94,
					),
					$client->messageEntityPre(
						offset : 0,
						length : 4,
						language : 'RVu2qwdWaBz6NCGc',
					),
					$client->messageEntityTextUrl(
						offset : 0,
						length : 14,
						url : 'https://docs.liveproto.dev',
					),
					$client->messageEntityMentionName(
						offset : 0,
						length : 44,
						user_id : 4701133925664172567,
					),
					$client->inputMessageEntityMentionName(
						offset : 0,
						length : 42,
						user_id : $client->get_input_user(user : '@TakNone'),
					),
					$client->messageEntityPhone(
						offset : 0,
						length : 72,
					),
					$client->messageEntityCashtag(
						offset : 0,
						length : 0,
					),
					$client->messageEntityUnderline(
						offset : 0,
						length : 30,
					),
					$client->messageEntityStrike(
						offset : 0,
						length : 32,
					),
					$client->messageEntityBankCard(
						offset : 0,
						length : 10,
					),
					$client->messageEntitySpoiler(
						offset : 0,
						length : 2,
					),
					$client->messageEntityCustomEmoji(
						offset : 0,
						length : 98,
						document_id : 5702839203975633326,
					),
					$client->messageEntityBlockquote(
						collapsed : true,
						offset : 0,
						length : 24,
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
						date : 87,
					),
					$client->messageEntityDiffInsert(
						offset : 0,
						length : 90,
					),
					$client->messageEntityDiffReplace(
						offset : 0,
						length : 49,
						old_text : 'MHFxjZRJOUIqnsau',
					),
					$client->messageEntityDiffDelete(
						offset : 0,
						length : 83,
					),
					$client->messageEntityTonAddress(
						offset : 0,
						length : 34,
					),
				),
				reply_markup : $client->replyKeyboardHide(
					selective : true,
				),
			),
		),
	),
	cache_time : 86,
	users : array(
		$client->userEmpty(
			id : -6722183505506147944,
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
			id : 5015014329754377514,
			access_hash : 2533477418182377852,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 57,
			restriction_reason : array(
				$client->restrictionReason(
					platform : '6jiKn0azq5DpLI7R',
					reason : 'TQA7HK0vni8gLENW',
					text : 'BbfpGVYmJcoXKSLA',
				),
			),
			bot_inline_placeholder : 'UQJgOEHsML5pwSKi',
			lang_code : 'cHp2tlR8kdaA1zeT',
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
				max_id : 36,
			),
			color : $client->peerColor(
				color : 22,
				background_emoji_id : -381461021279458307,
			),
			profile_color : $client->peerColor(
				color : 19,
				background_emoji_id : -4056062768259826399,
			),
			bot_active_users : 26,
			bot_verification_icon : 3270457482535162521,
			send_paid_messages_stars : 3908630490238592527,
			linked_community_id : -3728744718026848105,
		),
	),
);
```