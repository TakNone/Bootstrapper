# users.savedMusic

**Description** : *List of songs currently pinned on a user&#039;s profile, see here &raquo; for more info*

**Layer** : 237

```tl
users.savedMusic#34a2f297 count:int documents:Vector<Document> = users.SavedMusic;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>count</mark> | [`int`](type/int) | Total number of songs (can be bigger than documents depending on the passed limit, and the default maximum limit in which case pagination is required) |
| <mark>documents</mark> | [`Vector<Document>`](type/Document) | Songs |

---

## Type

[users.SavedMusic](type/users.SavedMusic)

---

## Example

```php
$usersSavedMusic = $client->users->savedMusic(
	count : 94,
	documents : array(
		$client->documentEmpty(
			id : -2275196447868943912,
		),
		$client->document(
			id : -1063546280846059841,
			access_hash : 6419492721411225294,
			file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			date : 43,
			mime_type : '5wpMASo7NIOTQfun',
			size : 2668581040995231760,
			thumbs : array(
				$client->photoSizeEmpty(
					type : 'gAumV3pQCf0OnZlJ',
				),
				$client->photoSize(
					type : 'xaJo64H8wcyDO70v',
					w : 99,
					h : 53,
					size : 55,
				),
				$client->photoCachedSize(
					type : 'XTDiM72V5H39hbBE',
					w : 15,
					h : 75,
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoStrippedSize(
					type : 'F7p4PyXZYvQARdJn',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoSizeProgressive(
					type : 'tLgJ48pkKC5mbZ6T',
					w : 69,
					h : 74,
					sizes : array(57),
				),
				$client->photoPathSize(
					type : 'tV2e0lNm8rPDSGjs',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
			),
			video_thumbs : array(
				$client->videoSize(
					type : '98s4kYwj03Z2BeDp',
					w : 98,
					h : 17,
					size : 91,
					video_start_ts : 1958904.9326171875,
				),
				$client->videoSizeEmojiMarkup(
					emoji_id : 1709513424435547997,
					background_colors : array(24),
				),
				$client->videoSizeStickerMarkup(
					stickerset : $client->inputStickerSetEmpty(),
					sticker_id : -7758123755352001079,
					background_colors : array(71),
				),
			),
			dc_id : 98,
			attributes : array(
				$client->documentAttributeImageSize(
					w : 21,
					h : 66,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'FoXN3g4M706S9K5R',
					stickerset : $client->inputStickerSetEmpty(),
					mask_coords : $client->maskCoords(
						n : 60,
						x : -365170.171875,
						y : -840426.998046875,
						zoom : 1556421.375,
					),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : -158340.99609375,
					w : 23,
					h : 37,
					preload_prefix_size : 46,
					video_start_ts : -897832.353515625,
					video_codec : 'OIqgrnldJiNas7Bz',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 81,
					title : 'xIgY29ZVDPNtcHRG',
					performer : 'F7NmIKJQ6P4ZOTCA',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'vXKxliPIZgbtkhSV',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : '2WX1Q0w8TFxcOLIl',
					stickerset : $client->inputStickerSetEmpty(),
				),
			),
		),
	),
);
```