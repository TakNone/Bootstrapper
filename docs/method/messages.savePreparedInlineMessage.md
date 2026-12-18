# messages.savePreparedInlineMessage

**Description** : *Save a prepared inline message, to be shared by the user of the mini app using a web\_app\_send\_prepared\_message event*

**Layer** : 237

```tl
messages.savePreparedInlineMessage#f21f7f2f flags:# result:InputBotInlineResult user_id:InputUser peer_types:flags.0?Vector<InlineQueryPeerType> = messages.BotPreparedInlineMessage;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>result</mark> | [`InputBotInlineResult`](type/InputBotInlineResult) | The message |
| <mark>user_id</mark> | [`InputUser`](type/InputUser) | The user to whom the web_app_send_prepared_message event event will be sent |
| **peer_types** | [`flags.0?Vector<InlineQueryPeerType>`](type/InlineQueryPeerType) | Types of chats where this message can be sent |

---

## Result

[messages.BotPreparedInlineMessage](type/messages.BotPreparedInlineMessage)

---

## Possible Errors

| Type | Code | Description |
| :---: | :---: | :--- |
| **RESULT_ID_INVALID** | `400` | One of the specified result IDs is invalid |
| **SEND_MESSAGE_GAME_INVALID** | `400` | An inputBotInlineMessageGame can only be contained in an inputBotInlineResultGame, not in an inputBotInlineResult/inputBotInlineResultPhoto/etc |
| **USER_BOT_REQUIRED** | `400` | This method can only be called by a bot |
| **USER_ID_INVALID** | `400` | The provided user ID is invalid |

---

## Example

```php
$messagesBotPreparedInlineMessage = $client->messages->savePreparedInlineMessage(
	result : $client->inputBotInlineResult(
		id : '3rhkJYHi0z1GI2FK',
		type : 'ftU4uyATjcNzKZCv',
		title : 'IBmteLwi12kcHRzj',
		description : 'qzYPGnRVeM0FSLxh',
		url : 'https://docs.liveproto.dev',
		thumb : $client->inputWebDocument(
			url : 'https://docs.liveproto.dev',
			size : 21,
			mime_type : '2W3V6fFI5Kgwn4x0',
			attributes : array(
				$client->documentAttributeImageSize(
					w : 40,
					h : 46,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'd4WQOCri7vpXf5Vn',
					stickerset : $client->inputStickerSetEmpty(...),
					mask_coords : $client->maskCoords(...),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : 735285.126953125,
					w : 6,
					h : 56,
					preload_prefix_size : 14,
					video_start_ts : 206174.509765625,
					video_codec : 'VO7ongMALwZpNtmK',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 90,
					title : 'fCmzxuw1yieZskDG',
					performer : 'TlQzgt1qfEOwNv8n',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : '0xA5Wkg3m46OonQL',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'di62exPIq4yKGAQb',
					stickerset : $client->inputStickerSetEmpty(...),
				),
			),
		),
		content : $client->inputWebDocument(
			url : 'https://docs.liveproto.dev',
			size : 93,
			mime_type : '0lh2J4Z8PGecLnSC',
			attributes : array(
				$client->documentAttributeImageSize(
					w : 37,
					h : 19,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : '8vE5pP2stfZKGgdN',
					stickerset : $client->inputStickerSetEmpty(...),
					mask_coords : $client->maskCoords(...),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : -100700.8359375,
					w : 78,
					h : 49,
					preload_prefix_size : 89,
					video_start_ts : -491121.3720703125,
					video_codec : 'oVfE8lkw3nazbreZ',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 70,
					title : 'ra3TMYnutW7v8AUf',
					performer : 'FcTX36RqM9528nhw',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'zHPWq3Ev8ugGd2wS',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'QTxNPvnp6oraSuDq',
					stickerset : $client->inputStickerSetEmpty(...),
				),
			),
		),
		send_message : $client->inputBotInlineMessageMediaAuto(
			invert_media : true,
			message : 'uXYbw1mskCnihMjV',
			entities : array(
				$client->messageEntityUnknown(
					offset : 0,
					length : 22,
				),
				$client->messageEntityMention(
					offset : 0,
					length : 9,
				),
				$client->messageEntityHashtag(
					offset : 0,
					length : 11,
				),
				$client->messageEntityBotCommand(
					offset : 0,
					length : 74,
				),
				$client->messageEntityUrl(
					offset : 0,
					length : 3,
				),
				$client->messageEntityEmail(
					offset : 0,
					length : 73,
				),
				$client->messageEntityBold(
					offset : 0,
					length : 92,
				),
				$client->messageEntityItalic(
					offset : 0,
					length : 77,
				),
				$client->messageEntityCode(
					offset : 0,
					length : 33,
				),
				$client->messageEntityPre(
					offset : 0,
					length : 23,
					language : 'nPCSoMuLlZQiBeEf',
				),
				$client->messageEntityTextUrl(
					offset : 0,
					length : 1,
					url : 'https://docs.liveproto.dev',
				),
				$client->messageEntityMentionName(
					offset : 0,
					length : 65,
					user_id : 6707961427402362406,
				),
				$client->inputMessageEntityMentionName(
					offset : 0,
					length : 57,
					user_id : $client->get_input_user(user : '@TakNone'),
				),
				$client->messageEntityPhone(
					offset : 0,
					length : 32,
				),
				$client->messageEntityCashtag(
					offset : 0,
					length : 13,
				),
				$client->messageEntityUnderline(
					offset : 0,
					length : 81,
				),
				$client->messageEntityStrike(
					offset : 0,
					length : 58,
				),
				$client->messageEntityBankCard(
					offset : 0,
					length : 94,
				),
				$client->messageEntitySpoiler(
					offset : 0,
					length : 77,
				),
				$client->messageEntityCustomEmoji(
					offset : 0,
					length : 62,
					document_id : 507937782777860324,
				),
				$client->messageEntityBlockquote(
					collapsed : true,
					offset : 0,
					length : 77,
				),
				$client->messageEntityFormattedDate(
					relative : true,
					short_time : true,
					long_time : true,
					short_date : true,
					long_date : true,
					day_of_week : true,
					offset : 0,
					length : 14,
					date : 89,
				),
				$client->messageEntityDiffInsert(
					offset : 0,
					length : 40,
				),
				$client->messageEntityDiffReplace(
					offset : 0,
					length : 19,
					old_text : '6kaRFIjycV74mAhi',
				),
				$client->messageEntityDiffDelete(
					offset : 0,
					length : 47,
				),
				$client->messageEntityTonAddress(
					offset : 0,
					length : 9,
				),
			),
			reply_markup : $client->replyKeyboardHide(
				selective : true,
			),
		),
	),
	user_id : $client->get_input_user(user : '@TakNone'),
	peer_types : array(
		$client->inlineQueryPeerTypeSameBotPM(),
		$client->inlineQueryPeerTypePM(),
		$client->inlineQueryPeerTypeChat(),
		$client->inlineQueryPeerTypeMegagroup(),
		$client->inlineQueryPeerTypeBroadcast(),
		$client->inlineQueryPeerTypeBotPM(),
	),
);
```