# messages.preparedInlineMessage

**Description** : *Represents a prepared inline message received via a bot&#039;s mini app, that can be sent to some chats &raquo;*

**Layer** : 237

```tl
messages.preparedInlineMessage#ff57708d query_id:long result:BotInlineResult peer_types:Vector<InlineQueryPeerType> cache_time:int users:Vector<User> = messages.PreparedInlineMessage;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>query_id</mark> | [`long`](type/long) | The query_id to pass to messages.sendInlineBotResult |
| <mark>result</mark> | [`BotInlineResult`](type/BotInlineResult) | The contents of the message, to be shown in a preview |
| <mark>peer_types</mark> | [`Vector<InlineQueryPeerType>`](type/InlineQueryPeerType) | Types of chats where this message can be sent |
| <mark>cache_time</mark> | [`int`](type/int) | Caching validity of the results |
| <mark>users</mark> | [`Vector<User>`](type/User) | Users mentioned in the results |

---

## Type

[messages.PreparedInlineMessage](type/messages.PreparedInlineMessage)

---

## Example

```php
$messagesPreparedInlineMessage = $client->messages->preparedInlineMessage(
	query_id : 6259559934219613685,
	result : $client->botInlineResult(
		id : 'GvdWxjwTLahzNM0O',
		type : 'sr1xOwy3uYGedRnc',
		title : 'SIUphPldzctiuBF0',
		description : 't32ibP1ZGdEn5sVx',
		url : 'https://docs.liveproto.dev',
		thumb : $client->webDocument(
			url : 'https://docs.liveproto.dev',
			access_hash : -4203693947880397922,
			size : 90,
			mime_type : 'rSB52jPqhUeH4CLb',
			attributes : array(
				$client->documentAttributeImageSize(
					w : 10,
					h : 14,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'mjR1bJioxO32aZfW',
					stickerset : $client->inputStickerSetEmpty(...),
					mask_coords : $client->maskCoords(...),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : -1440357.7421875,
					w : 36,
					h : 74,
					preload_prefix_size : 54,
					video_start_ts : 515019.7119140625,
					video_codec : 'uUd7KjzNkBRla48Y',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 75,
					title : 'fKB8YVxl2mCRyONI',
					performer : '4N52Tu3qHiEfCGOm',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'pQcqV0msJntPHuZO',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : '2WhDzNkJrgVAiGSf',
					stickerset : $client->inputStickerSetEmpty(...),
				),
			),
		),
		content : $client->webDocument(
			url : 'https://docs.liveproto.dev',
			access_hash : -4533674322038311856,
			size : 38,
			mime_type : 'ghsi0Tw2rlebXVSJ',
			attributes : array(
				$client->documentAttributeImageSize(
					w : 23,
					h : 94,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : '8D3nkHNJCUXGYBtu',
					stickerset : $client->inputStickerSetEmpty(...),
					mask_coords : $client->maskCoords(...),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : 2051679.4580078125,
					w : 74,
					h : 97,
					preload_prefix_size : 60,
					video_start_ts : 1112865.888671875,
					video_codec : 'xokftTqQ8Ih6OWiK',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 45,
					title : 'DvAbxCzLqY0TFldj',
					performer : 'Gzik69NWYQOp3jXZ',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'Y8Dbx0gLJySzAf5j',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'Ywu1eXCBv56igRdI',
					stickerset : $client->inputStickerSetEmpty(...),
				),
			),
		),
		send_message : $client->botInlineMessageMediaAuto(
			invert_media : true,
			message : '16xJlcCUOHFLmPsy',
			entities : array(
				$client->messageEntityUnknown(
					offset : 0,
					length : 29,
				),
				$client->messageEntityMention(
					offset : 0,
					length : 89,
				),
				$client->messageEntityHashtag(
					offset : 0,
					length : 53,
				),
				$client->messageEntityBotCommand(
					offset : 0,
					length : 28,
				),
				$client->messageEntityUrl(
					offset : 0,
					length : 69,
				),
				$client->messageEntityEmail(
					offset : 0,
					length : 18,
				),
				$client->messageEntityBold(
					offset : 0,
					length : 39,
				),
				$client->messageEntityItalic(
					offset : 0,
					length : 64,
				),
				$client->messageEntityCode(
					offset : 0,
					length : 33,
				),
				$client->messageEntityPre(
					offset : 0,
					length : 34,
					language : 'mv56cgoZun2MYrtJ',
				),
				$client->messageEntityTextUrl(
					offset : 0,
					length : 71,
					url : 'https://docs.liveproto.dev',
				),
				$client->messageEntityMentionName(
					offset : 0,
					length : 92,
					user_id : 5564570652667835020,
				),
				$client->inputMessageEntityMentionName(
					offset : 0,
					length : 43,
					user_id : $client->get_input_user(user : '@TakNone'),
				),
				$client->messageEntityPhone(
					offset : 0,
					length : 43,
				),
				$client->messageEntityCashtag(
					offset : 0,
					length : 30,
				),
				$client->messageEntityUnderline(
					offset : 0,
					length : 42,
				),
				$client->messageEntityStrike(
					offset : 0,
					length : 72,
				),
				$client->messageEntityBankCard(
					offset : 0,
					length : 84,
				),
				$client->messageEntitySpoiler(
					offset : 0,
					length : 79,
				),
				$client->messageEntityCustomEmoji(
					offset : 0,
					length : 58,
					document_id : 5110042539520325540,
				),
				$client->messageEntityBlockquote(
					collapsed : true,
					offset : 0,
					length : 13,
				),
				$client->messageEntityFormattedDate(
					relative : true,
					short_time : true,
					long_time : true,
					short_date : true,
					long_date : true,
					day_of_week : true,
					offset : 0,
					length : 22,
					date : 59,
				),
				$client->messageEntityDiffInsert(
					offset : 0,
					length : 54,
				),
				$client->messageEntityDiffReplace(
					offset : 0,
					length : 25,
					old_text : 'nhvjTUzK9FARH2aY',
				),
				$client->messageEntityDiffDelete(
					offset : 0,
					length : 97,
				),
				$client->messageEntityTonAddress(
					offset : 0,
					length : 52,
				),
			),
			reply_markup : $client->replyKeyboardHide(
				selective : true,
			),
		),
	),
	peer_types : array(
		$client->inlineQueryPeerTypeSameBotPM(),
		$client->inlineQueryPeerTypePM(),
		$client->inlineQueryPeerTypeChat(),
		$client->inlineQueryPeerTypeMegagroup(),
		$client->inlineQueryPeerTypeBroadcast(),
		$client->inlineQueryPeerTypeBotPM(),
	),
	cache_time : 78,
	users : array(
		$client->userEmpty(
			id : 753294685489597420,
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
			id : 1831624080030155730,
			access_hash : -6620638731395800805,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 48,
			restriction_reason : array(
				$client->restrictionReason(
					platform : 'B21iHtf9W0ayEcYq',
					reason : 'ZD35stUalwpJAh6c',
					text : '4xHWq3kPypYSZAGJ',
				),
			),
			bot_inline_placeholder : 'KQdDjaWmUo1pZNYn',
			lang_code : 'lQOfz4gRw7CBokLD',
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
				color : 91,
				background_emoji_id : -1607937166139975027,
			),
			profile_color : $client->peerColor(
				color : 0,
				background_emoji_id : 1965534638358453483,
			),
			bot_active_users : 38,
			bot_verification_icon : 4742935198802821222,
			send_paid_messages_stars : 8769404309448800833,
			linked_community_id : 6102287502261921918,
		),
	),
);
```