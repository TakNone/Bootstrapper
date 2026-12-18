# messages.foundStickers

**Description** : *Found stickers*

**Layer** : 237

```tl
messages.foundStickers#82c9e290 flags:# next_offset:flags.0?int hash:long stickers:Vector<Document> = messages.FoundStickers;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **next_offset** | [`flags.0?int`](type/int) | Offset for pagination |
| <mark>hash</mark> | [`long`](type/long) | Hash used for caching, for more info click here |
| <mark>stickers</mark> | [`Vector<Document>`](type/Document) | Found stickers |

---

## Type

[messages.FoundStickers](type/messages.FoundStickers)

---

## Example

```php
$messagesFoundStickers = $client->messages->foundStickers(
	next_offset : 62,
	hash : 0,
	stickers : array(
		$client->documentEmpty(
			id : 168185501676286906,
		),
		$client->document(
			id : 2273424723810763416,
			access_hash : -53021318690971548,
			file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			date : 20,
			mime_type : 'XPpmJGzt8oNa1cFe',
			size : 5429861283923293195,
			thumbs : array(
				$client->photoSizeEmpty(
					type : '72O8ojp4dDiQxyv6',
				),
				$client->photoSize(
					type : 'AnqtJErZxKvlcfBg',
					w : 43,
					h : 41,
					size : 80,
				),
				$client->photoCachedSize(
					type : 'SsAigcOq3l2hUCZv',
					w : 61,
					h : 79,
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoStrippedSize(
					type : 'BmZIdjnsMvF6TlkH',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoSizeProgressive(
					type : 'rohIdbvACgMmeJL7',
					w : 84,
					h : 90,
					sizes : array(71),
				),
				$client->photoPathSize(
					type : 'scb7la9xrDwGj3nv',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
			),
			video_thumbs : array(
				$client->videoSize(
					type : 'cXIVT5OK7PlDU2zv',
					w : 47,
					h : 54,
					size : 96,
					video_start_ts : -1208839.0185546875,
				),
				$client->videoSizeEmojiMarkup(
					emoji_id : 564552253129706406,
					background_colors : array(5),
				),
				$client->videoSizeStickerMarkup(
					stickerset : $client->inputStickerSetEmpty(),
					sticker_id : 3859178911684946623,
					background_colors : array(54),
				),
			),
			dc_id : 66,
			attributes : array(
				$client->documentAttributeImageSize(
					w : 91,
					h : 54,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'x6rJIejVqdoAKCS3',
					stickerset : $client->inputStickerSetEmpty(),
					mask_coords : $client->maskCoords(
						n : 68,
						x : 1526959.8505859375,
						y : -1023518.6162109375,
						zoom : 1779759.7626953125,
					),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : -1622547.8076171875,
					w : 71,
					h : 99,
					preload_prefix_size : 9,
					video_start_ts : 1715365.3603515625,
					video_codec : 'EpC6yMnQuzTlkRYi',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 42,
					title : '2VPNwmDH5sdo4xnC',
					performer : '6JNKdLoSzRG3Aabc',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'PwVim5O9hsoBJS6d',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'J0In7VjSLCgyzQhY',
					stickerset : $client->inputStickerSetEmpty(),
				),
			),
		),
	),
);
```