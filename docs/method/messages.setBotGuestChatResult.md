# messages.setBotGuestChatResult

**Description** : *Bots may use this method to answer a guest mode &raquo; query received via an updateBotGuestChatQuery update, providing the message to post into the chat as a guest, see here &raquo; for more info*

**Layer** : 237

```tl
messages.setBotGuestChatResult#b8f106e3 query_id:long result:InputBotInlineResult = InputBotInlineMessageID;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>query_id</mark> | [`long`](type/long) | Query identifier from the updateBotGuestChatQuery.query_id field |
| <mark>result</mark> | [`InputBotInlineResult`](type/InputBotInlineResult) | The result to send as the answer to the query |

---

## Result

[InputBotInlineMessageID](type/InputBotInlineMessageID)

---

## Possible Errors

| Type | Code | Description |
| :---: | :---: | :--- |
| **USER_BOT_INVALID** | `403` | User accounts must provide the bot method parameter when calling this method. If there is no such method parameter, this method can only be invoked by bot accounts |
| **USER_BOT_REQUIRED** | `400` | This method can only be called by a bot |

---

## Example

```php
$inputBotInlineMessageID = $client->messages->setBotGuestChatResult(
	query_id : 2389786430863974226,
	result : $client->inputBotInlineResult(
		id : 'GA2OgnsNVEh3MuTf',
		type : 'mqhCnwe3kIaKOYut',
		title : 'wl6zfxuCYaeD35Un',
		description : 'eaTfWQSAmMPGY5jx',
		url : 'https://docs.liveproto.dev',
		thumb : $client->inputWebDocument(
			url : 'https://docs.liveproto.dev',
			size : 93,
			mime_type : 'ywiko8dKVnIs63hO',
			attributes : array(
				$client->documentAttributeImageSize(
					w : 1,
					h : 28,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : '908T5nHWfzwyYkIu',
					stickerset : $client->inputStickerSetEmpty(...),
					mask_coords : $client->maskCoords(...),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : -809156.318359375,
					w : 15,
					h : 82,
					preload_prefix_size : 17,
					video_start_ts : -1080328.3486328125,
					video_codec : 'W8FitXCmn0jfZUBA',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 48,
					title : 'ZI5U2pSJWMOqYy9V',
					performer : 'BNGfZ65hCVSc4jFw',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : '8Mb7eJHuvYiE6pBo',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'bMgZveC3GkytQiaX',
					stickerset : $client->inputStickerSetEmpty(...),
				),
			),
		),
		content : $client->inputWebDocument(
			url : 'https://docs.liveproto.dev',
			size : 16,
			mime_type : 'hpIVxHsMLw94QP2l',
			attributes : array(
				$client->documentAttributeImageSize(
					w : 9,
					h : 48,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'eYOc6NFBa2qlj807',
					stickerset : $client->inputStickerSetEmpty(...),
					mask_coords : $client->maskCoords(...),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : 1791007.197265625,
					w : 97,
					h : 52,
					preload_prefix_size : 55,
					video_start_ts : -1678349.373046875,
					video_codec : 'CaPAHE85L4uqkQsl',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 56,
					title : 'EDmxdkvRN8aP7ycZ',
					performer : 'lp4zXh2ERU3uvrPJ',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'QwXZgrTnWpxaMzoc',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'd2vcJOWAYLkPgq0w',
					stickerset : $client->inputStickerSetEmpty(...),
				),
			),
		),
		send_message : $client->inputBotInlineMessageMediaAuto(
			invert_media : true,
			message : 'yeWYrgvahCU4scox',
			entities : array(
				$client->messageEntityUnknown(
					offset : 0,
					length : 20,
				),
				$client->messageEntityMention(
					offset : 0,
					length : 71,
				),
				$client->messageEntityHashtag(
					offset : 0,
					length : 54,
				),
				$client->messageEntityBotCommand(
					offset : 0,
					length : 38,
				),
				$client->messageEntityUrl(
					offset : 0,
					length : 50,
				),
				$client->messageEntityEmail(
					offset : 0,
					length : 82,
				),
				$client->messageEntityBold(
					offset : 0,
					length : 32,
				),
				$client->messageEntityItalic(
					offset : 0,
					length : 89,
				),
				$client->messageEntityCode(
					offset : 0,
					length : 61,
				),
				$client->messageEntityPre(
					offset : 0,
					length : 97,
					language : 'dotHnD4YpN8gRrEL',
				),
				$client->messageEntityTextUrl(
					offset : 0,
					length : 45,
					url : 'https://docs.liveproto.dev',
				),
				$client->messageEntityMentionName(
					offset : 0,
					length : 45,
					user_id : -8162063104511051741,
				),
				$client->inputMessageEntityMentionName(
					offset : 0,
					length : 70,
					user_id : $client->get_input_user(user : '@TakNone'),
				),
				$client->messageEntityPhone(
					offset : 0,
					length : 95,
				),
				$client->messageEntityCashtag(
					offset : 0,
					length : 42,
				),
				$client->messageEntityUnderline(
					offset : 0,
					length : 24,
				),
				$client->messageEntityStrike(
					offset : 0,
					length : 89,
				),
				$client->messageEntityBankCard(
					offset : 0,
					length : 79,
				),
				$client->messageEntitySpoiler(
					offset : 0,
					length : 99,
				),
				$client->messageEntityCustomEmoji(
					offset : 0,
					length : 70,
					document_id : 1760621868364972713,
				),
				$client->messageEntityBlockquote(
					collapsed : true,
					offset : 0,
					length : 12,
				),
				$client->messageEntityFormattedDate(
					relative : true,
					short_time : true,
					long_time : true,
					short_date : true,
					long_date : true,
					day_of_week : true,
					offset : 0,
					length : 92,
					date : 87,
				),
				$client->messageEntityDiffInsert(
					offset : 0,
					length : 48,
				),
				$client->messageEntityDiffReplace(
					offset : 0,
					length : 83,
					old_text : 'U6HA7rX2OCnvgS51',
				),
				$client->messageEntityDiffDelete(
					offset : 0,
					length : 18,
				),
				$client->messageEntityTonAddress(
					offset : 0,
					length : 14,
				),
			),
			reply_markup : $client->replyKeyboardHide(
				selective : true,
			),
		),
	),
);
```