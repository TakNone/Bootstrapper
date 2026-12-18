# botInlineResult

**Description** : *Generic result*

**Layer** : 237

```tl
botInlineResult#11965f3a flags:# id:string type:string title:flags.1?string description:flags.2?string url:flags.3?string thumb:flags.4?WebDocument content:flags.5?WebDocument send_message:BotInlineMessage = BotInlineResult;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>id</mark> | [`string`](type/string) | Result ID |
| <mark>type</mark> | [`string`](type/string) | Result type (see bot API docs) |
| **title** | [`flags.1?string`](type/string) | Result title |
| **description** | [`flags.2?string`](type/string) | Result description |
| **url** | [`flags.3?string`](type/string) | URL of article or webpage |
| **thumb** | [`flags.4?WebDocument`](type/WebDocument) | Thumbnail for the result |
| **content** | [`flags.5?WebDocument`](type/WebDocument) | Content of the result |
| <mark>send_message</mark> | [`BotInlineMessage`](type/BotInlineMessage) | Message to send |

---

## Type

[BotInlineResult](type/BotInlineResult)

---

## Example

```php
$botInlineResult = $client->botInlineResult(
	id : 'XtVWJGjqUFblQsmN',
	type : 'HrCE3BuLabW4z9iK',
	title : 'lS7pURe86IHatbJn',
	description : 'RVEf4gBMKN7HXtse',
	url : 'https://docs.liveproto.dev',
	thumb : $client->webDocument(
		url : 'https://docs.liveproto.dev',
		access_hash : -5175577962274715246,
		size : 3,
		mime_type : 'CzmYWLc0klvpIowe',
		attributes : array(
			$client->documentAttributeImageSize(
				w : 57,
				h : 18,
			),
			$client->documentAttributeAnimated(),
			$client->documentAttributeSticker(
				mask : true,
				alt : 'jYmBPGfr1alybKXV',
				stickerset : $client->inputStickerSetEmpty(),
				mask_coords : $client->maskCoords(
					n : 18,
					x : -90987.044921875,
					y : -294997.4208984375,
					zoom : -1598448.55078125,
				),
			),
			$client->documentAttributeVideo(
				round_message : true,
				supports_streaming : true,
				nosound : true,
				duration : 1708798.041015625,
				w : 78,
				h : 26,
				preload_prefix_size : 35,
				video_start_ts : -46623.4169921875,
				video_codec : '9yuZRGYk4nmNiOwB',
			),
			$client->documentAttributeAudio(
				voice : true,
				duration : 97,
				title : 'NdwH0sctJa3uxOeL',
				performer : 'KAr12o3Cl8kEM6S4',
				waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->documentAttributeFilename(
				file_name : 'PmdrloSIBi6cLyf3',
			),
			$client->documentAttributeHasStickers(),
			$client->documentAttributeCustomEmoji(
				free : true,
				text_color : true,
				alt : 'aP05TKmHRgdoSJ2i',
				stickerset : $client->inputStickerSetEmpty(),
			),
		),
	),
	content : $client->webDocument(
		url : 'https://docs.liveproto.dev',
		access_hash : -1423266498230281358,
		size : 81,
		mime_type : 'Atmh8PSNfiXTO27L',
		attributes : array(
			$client->documentAttributeImageSize(
				w : 0,
				h : 47,
			),
			$client->documentAttributeAnimated(),
			$client->documentAttributeSticker(
				mask : true,
				alt : 'Lq96DhBQtHTjcsA4',
				stickerset : $client->inputStickerSetEmpty(),
				mask_coords : $client->maskCoords(
					n : 36,
					x : 1501414.2705078125,
					y : 767643.2470703125,
					zoom : 1996547.146484375,
				),
			),
			$client->documentAttributeVideo(
				round_message : true,
				supports_streaming : true,
				nosound : true,
				duration : 1295021.5927734375,
				w : 39,
				h : 75,
				preload_prefix_size : 96,
				video_start_ts : -1290345.4677734375,
				video_codec : 'dIqvGO6SZUf03tyb',
			),
			$client->documentAttributeAudio(
				voice : true,
				duration : 92,
				title : '6RTvZt5W0271uUiM',
				performer : 'xr8wYtosbq59SDQd',
				waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->documentAttributeFilename(
				file_name : 'b9r0g6M3RIqc25HA',
			),
			$client->documentAttributeHasStickers(),
			$client->documentAttributeCustomEmoji(
				free : true,
				text_color : true,
				alt : 'nJKXwg5bVa3zhr7t',
				stickerset : $client->inputStickerSetEmpty(),
			),
		),
	),
	send_message : $client->botInlineMessageMediaAuto(
		invert_media : true,
		message : 'dZJclDn1ysFWN6SE',
		entities : array(
			$client->messageEntityUnknown(
				offset : 0,
				length : 89,
			),
			$client->messageEntityMention(
				offset : 0,
				length : 4,
			),
			$client->messageEntityHashtag(
				offset : 0,
				length : 26,
			),
			$client->messageEntityBotCommand(
				offset : 0,
				length : 77,
			),
			$client->messageEntityUrl(
				offset : 0,
				length : 95,
			),
			$client->messageEntityEmail(
				offset : 0,
				length : 66,
			),
			$client->messageEntityBold(
				offset : 0,
				length : 17,
			),
			$client->messageEntityItalic(
				offset : 0,
				length : 10,
			),
			$client->messageEntityCode(
				offset : 0,
				length : 36,
			),
			$client->messageEntityPre(
				offset : 0,
				length : 76,
				language : '4n1IOGRcKSFT8j7P',
			),
			$client->messageEntityTextUrl(
				offset : 0,
				length : 51,
				url : 'https://docs.liveproto.dev',
			),
			$client->messageEntityMentionName(
				offset : 0,
				length : 17,
				user_id : 4883172475512617228,
			),
			$client->inputMessageEntityMentionName(
				offset : 0,
				length : 22,
				user_id : $client->get_input_user(user : '@TakNone'),
			),
			$client->messageEntityPhone(
				offset : 0,
				length : 37,
			),
			$client->messageEntityCashtag(
				offset : 0,
				length : 86,
			),
			$client->messageEntityUnderline(
				offset : 0,
				length : 87,
			),
			$client->messageEntityStrike(
				offset : 0,
				length : 51,
			),
			$client->messageEntityBankCard(
				offset : 0,
				length : 7,
			),
			$client->messageEntitySpoiler(
				offset : 0,
				length : 2,
			),
			$client->messageEntityCustomEmoji(
				offset : 0,
				length : 28,
				document_id : -3135294272229093639,
			),
			$client->messageEntityBlockquote(
				collapsed : true,
				offset : 0,
				length : 33,
			),
			$client->messageEntityFormattedDate(
				relative : true,
				short_time : true,
				long_time : true,
				short_date : true,
				long_date : true,
				day_of_week : true,
				offset : 0,
				length : 50,
				date : 91,
			),
			$client->messageEntityDiffInsert(
				offset : 0,
				length : 54,
			),
			$client->messageEntityDiffReplace(
				offset : 0,
				length : 49,
				old_text : 'zMaijlXk5IUmBWcD',
			),
			$client->messageEntityDiffDelete(
				offset : 0,
				length : 63,
			),
			$client->messageEntityTonAddress(
				offset : 0,
				length : 99,
			),
		),
		reply_markup : $client->replyKeyboardHide(
			selective : true,
		),
	),
);
```