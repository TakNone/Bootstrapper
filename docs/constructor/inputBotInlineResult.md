# inputBotInlineResult

**Description** : *An inline bot result*

**Layer** : 237

```tl
inputBotInlineResult#88bf9319 flags:# id:string type:string title:flags.1?string description:flags.2?string url:flags.3?string thumb:flags.4?InputWebDocument content:flags.5?InputWebDocument send_message:InputBotInlineMessage = InputBotInlineResult;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>id</mark> | [`string`](type/string) | ID of result |
| <mark>type</mark> | [`string`](type/string) | Result type (see bot API docs) |
| **title** | [`flags.1?string`](type/string) | Result title |
| **description** | [`flags.2?string`](type/string) | Result description |
| **url** | [`flags.3?string`](type/string) | URL of result |
| **thumb** | [`flags.4?InputWebDocument`](type/InputWebDocument) | Thumbnail for result |
| **content** | [`flags.5?InputWebDocument`](type/InputWebDocument) | Result contents |
| <mark>send_message</mark> | [`InputBotInlineMessage`](type/InputBotInlineMessage) | Message to send when the result is selected |

---

## Type

[InputBotInlineResult](type/InputBotInlineResult)

---

## Example

```php
$inputBotInlineResult = $client->inputBotInlineResult(
	id : 'o2hDIQi1rFqMu0Ek',
	type : 'yus0FmM4ZTHp9NPD',
	title : '9RM7uvKq0ELUgOPb',
	description : '0HDzCgA9Wb64hBJa',
	url : 'https://docs.liveproto.dev',
	thumb : $client->inputWebDocument(
		url : 'https://docs.liveproto.dev',
		size : 18,
		mime_type : 'ENg7FlHB0e1CpOSA',
		attributes : array(
			$client->documentAttributeImageSize(
				w : 2,
				h : 14,
			),
			$client->documentAttributeAnimated(),
			$client->documentAttributeSticker(
				mask : true,
				alt : 'oN3bThMzmI0XLZRQ',
				stickerset : $client->inputStickerSetEmpty(),
				mask_coords : $client->maskCoords(
					n : 3,
					x : -152919.3330078125,
					y : -2033350.6064453125,
					zoom : -1020005.275390625,
				),
			),
			$client->documentAttributeVideo(
				round_message : true,
				supports_streaming : true,
				nosound : true,
				duration : 35430.08203125,
				w : 34,
				h : 60,
				preload_prefix_size : 72,
				video_start_ts : -1176683.275390625,
				video_codec : 'BrKIyxgSch4RMib0',
			),
			$client->documentAttributeAudio(
				voice : true,
				duration : 59,
				title : 'j2XPGO6kUsyNEpRV',
				performer : 'GZSwNq7gx3OftTFI',
				waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->documentAttributeFilename(
				file_name : 'dgGU9XTRiepHtE7q',
			),
			$client->documentAttributeHasStickers(),
			$client->documentAttributeCustomEmoji(
				free : true,
				text_color : true,
				alt : 'mEZM312jOzDauCqr',
				stickerset : $client->inputStickerSetEmpty(),
			),
		),
	),
	content : $client->inputWebDocument(
		url : 'https://docs.liveproto.dev',
		size : 14,
		mime_type : '47oUuLPCxc2WRSQh',
		attributes : array(
			$client->documentAttributeImageSize(
				w : 100,
				h : 49,
			),
			$client->documentAttributeAnimated(),
			$client->documentAttributeSticker(
				mask : true,
				alt : 'N5RG1BZh0mgdue2j',
				stickerset : $client->inputStickerSetEmpty(),
				mask_coords : $client->maskCoords(
					n : 86,
					x : -1480655.7900390625,
					y : 329607.62890625,
					zoom : -1517957.537109375,
				),
			),
			$client->documentAttributeVideo(
				round_message : true,
				supports_streaming : true,
				nosound : true,
				duration : 1228819.9892578125,
				w : 49,
				h : 54,
				preload_prefix_size : 83,
				video_start_ts : 1219104.4697265625,
				video_codec : 'Pz7Ra45kogyJsEA0',
			),
			$client->documentAttributeAudio(
				voice : true,
				duration : 36,
				title : 'Sv2qxcXQfeaLRgoP',
				performer : '6BmpSRKxUwbGjLZ0',
				waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->documentAttributeFilename(
				file_name : 'TOhGH8oNlPa73zvg',
			),
			$client->documentAttributeHasStickers(),
			$client->documentAttributeCustomEmoji(
				free : true,
				text_color : true,
				alt : 'CJvFxiDeaINVLjZq',
				stickerset : $client->inputStickerSetEmpty(),
			),
		),
	),
	send_message : $client->inputBotInlineMessageMediaAuto(
		invert_media : true,
		message : 'e7L9QzI8H0xUmi4w',
		entities : array(
			$client->messageEntityUnknown(
				offset : 0,
				length : 52,
			),
			$client->messageEntityMention(
				offset : 0,
				length : 31,
			),
			$client->messageEntityHashtag(
				offset : 0,
				length : 53,
			),
			$client->messageEntityBotCommand(
				offset : 0,
				length : 27,
			),
			$client->messageEntityUrl(
				offset : 0,
				length : 45,
			),
			$client->messageEntityEmail(
				offset : 0,
				length : 61,
			),
			$client->messageEntityBold(
				offset : 0,
				length : 71,
			),
			$client->messageEntityItalic(
				offset : 0,
				length : 100,
			),
			$client->messageEntityCode(
				offset : 0,
				length : 18,
			),
			$client->messageEntityPre(
				offset : 0,
				length : 3,
				language : 'jNclPJLrk3OEeg0X',
			),
			$client->messageEntityTextUrl(
				offset : 0,
				length : 75,
				url : 'https://docs.liveproto.dev',
			),
			$client->messageEntityMentionName(
				offset : 0,
				length : 75,
				user_id : -3092282537010219265,
			),
			$client->inputMessageEntityMentionName(
				offset : 0,
				length : 42,
				user_id : $client->get_input_user(user : '@TakNone'),
			),
			$client->messageEntityPhone(
				offset : 0,
				length : 0,
			),
			$client->messageEntityCashtag(
				offset : 0,
				length : 0,
			),
			$client->messageEntityUnderline(
				offset : 0,
				length : 90,
			),
			$client->messageEntityStrike(
				offset : 0,
				length : 25,
			),
			$client->messageEntityBankCard(
				offset : 0,
				length : 54,
			),
			$client->messageEntitySpoiler(
				offset : 0,
				length : 94,
			),
			$client->messageEntityCustomEmoji(
				offset : 0,
				length : 34,
				document_id : 1359734548126854065,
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
				length : 29,
				date : 8,
			),
			$client->messageEntityDiffInsert(
				offset : 0,
				length : 17,
			),
			$client->messageEntityDiffReplace(
				offset : 0,
				length : 30,
				old_text : 'Ugq6ZWK9e1QnM5Hc',
			),
			$client->messageEntityDiffDelete(
				offset : 0,
				length : 87,
			),
			$client->messageEntityTonAddress(
				offset : 0,
				length : 84,
			),
		),
		reply_markup : $client->replyKeyboardHide(
			selective : true,
		),
	),
);
```