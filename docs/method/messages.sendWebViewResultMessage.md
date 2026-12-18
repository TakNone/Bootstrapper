# messages.sendWebViewResultMessage

**Description** : *Terminate webview interaction started with messages\.requestWebView, sending the specified message to the chat on behalf of the user*

**Layer** : 237

```tl
messages.sendWebViewResultMessage#a4314f5 bot_query_id:string result:InputBotInlineResult = WebViewMessageSent;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>bot_query_id</mark> | [`string`](type/string) | Webview interaction ID obtained from messages.requestWebView |
| <mark>result</mark> | [`InputBotInlineResult`](type/InputBotInlineResult) | Message to send |

---

## Result

[WebViewMessageSent](type/WebViewMessageSent)

---

## Possible Errors

| Type | Code | Description |
| :---: | :---: | :--- |
| **QUERY_ID_INVALID** | `400` | The query ID is invalid |
| **USER_BOT_REQUIRED** | `400` | This method can only be called by a bot |

---

## Example

```php
$webViewMessageSent = $client->messages->sendWebViewResultMessage(
	bot_query_id : 'G17QaqPtVjzYUy4f',
	result : $client->inputBotInlineResult(
		id : '0ruQRIsf8N6jMvxJ',
		type : 'aKDPUV0NIvcdSYZ9',
		title : 'wJSzf0AVPmIxBln9',
		description : 'ApYxEZiP9rVRQ0C4',
		url : 'https://docs.liveproto.dev',
		thumb : $client->inputWebDocument(
			url : 'https://docs.liveproto.dev',
			size : 25,
			mime_type : 'ETiAzF9OjlyJHw5I',
			attributes : array(
				$client->documentAttributeImageSize(
					w : 72,
					h : 19,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'bInWDY95LytsOFZ2',
					stickerset : $client->inputStickerSetEmpty(...),
					mask_coords : $client->maskCoords(...),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : -554867.5400390625,
					w : 38,
					h : 77,
					preload_prefix_size : 94,
					video_start_ts : -1451769.2373046875,
					video_codec : 'f9ljTGIMOkoYpH0a',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 58,
					title : 'PAesM85DNJYkaZTq',
					performer : 'BSuxRPAqgFs7IYCz',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'FTCLlQhdcmi27N0e',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'szKIWFvGgp4bXNf8',
					stickerset : $client->inputStickerSetEmpty(...),
				),
			),
		),
		content : $client->inputWebDocument(
			url : 'https://docs.liveproto.dev',
			size : 77,
			mime_type : 'JiHksU6fmhAuNC2q',
			attributes : array(
				$client->documentAttributeImageSize(
					w : 22,
					h : 11,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'guW1ZaKHJ7IwYQA4',
					stickerset : $client->inputStickerSetEmpty(...),
					mask_coords : $client->maskCoords(...),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : 1369036.8486328125,
					w : 35,
					h : 31,
					preload_prefix_size : 27,
					video_start_ts : 847975.19921875,
					video_codec : 'wDz3pnV9GFBYOhgx',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 10,
					title : 'UaKBkz0TcWIpxdEQ',
					performer : 'YMNElBGT4Fb5XDop',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'drgSRHncelwpu53X',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'yVNkK3CmZ0p41iMU',
					stickerset : $client->inputStickerSetEmpty(...),
				),
			),
		),
		send_message : $client->inputBotInlineMessageMediaAuto(
			invert_media : true,
			message : 'vUxyjhYHb8rLDJkg',
			entities : array(
				$client->messageEntityUnknown(
					offset : 0,
					length : 56,
				),
				$client->messageEntityMention(
					offset : 0,
					length : 3,
				),
				$client->messageEntityHashtag(
					offset : 0,
					length : 13,
				),
				$client->messageEntityBotCommand(
					offset : 0,
					length : 50,
				),
				$client->messageEntityUrl(
					offset : 0,
					length : 49,
				),
				$client->messageEntityEmail(
					offset : 0,
					length : 15,
				),
				$client->messageEntityBold(
					offset : 0,
					length : 22,
				),
				$client->messageEntityItalic(
					offset : 0,
					length : 46,
				),
				$client->messageEntityCode(
					offset : 0,
					length : 34,
				),
				$client->messageEntityPre(
					offset : 0,
					length : 32,
					language : 'YJbnZ45sXd987Utw',
				),
				$client->messageEntityTextUrl(
					offset : 0,
					length : 65,
					url : 'https://docs.liveproto.dev',
				),
				$client->messageEntityMentionName(
					offset : 0,
					length : 90,
					user_id : -6607148840409161185,
				),
				$client->inputMessageEntityMentionName(
					offset : 0,
					length : 9,
					user_id : $client->get_input_user(user : '@TakNone'),
				),
				$client->messageEntityPhone(
					offset : 0,
					length : 31,
				),
				$client->messageEntityCashtag(
					offset : 0,
					length : 31,
				),
				$client->messageEntityUnderline(
					offset : 0,
					length : 24,
				),
				$client->messageEntityStrike(
					offset : 0,
					length : 17,
				),
				$client->messageEntityBankCard(
					offset : 0,
					length : 50,
				),
				$client->messageEntitySpoiler(
					offset : 0,
					length : 74,
				),
				$client->messageEntityCustomEmoji(
					offset : 0,
					length : 83,
					document_id : -5699622630000561068,
				),
				$client->messageEntityBlockquote(
					collapsed : true,
					offset : 0,
					length : 26,
				),
				$client->messageEntityFormattedDate(
					relative : true,
					short_time : true,
					long_time : true,
					short_date : true,
					long_date : true,
					day_of_week : true,
					offset : 0,
					length : 18,
					date : 24,
				),
				$client->messageEntityDiffInsert(
					offset : 0,
					length : 45,
				),
				$client->messageEntityDiffReplace(
					offset : 0,
					length : 98,
					old_text : 'WmxbaIzSTP1lQrD3',
				),
				$client->messageEntityDiffDelete(
					offset : 0,
					length : 72,
				),
				$client->messageEntityTonAddress(
					offset : 0,
					length : 29,
				),
			),
			reply_markup : $client->replyKeyboardHide(
				selective : true,
			),
		),
	),
);
```