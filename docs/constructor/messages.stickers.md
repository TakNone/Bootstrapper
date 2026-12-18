# messages.stickers

**Description** : *Found stickers*

**Layer** : 237

```tl
messages.stickers#30a6ec7e hash:long stickers:Vector<Document> = messages.Stickers;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>hash</mark> | [`long`](type/long) | Hash used for caching, for more info click here |
| <mark>stickers</mark> | [`Vector<Document>`](type/Document) | Stickers |

---

## Type

[messages.Stickers](type/messages.Stickers)

---

## Example

```php
$messagesStickers = $client->messages->stickers(
	hash : 0,
	stickers : array(
		$client->documentEmpty(
			id : -2977923844109018949,
		),
		$client->document(
			id : 1287355067607778503,
			access_hash : 4880135135351993638,
			file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			date : 99,
			mime_type : '134jFGVgM6QPpYvI',
			size : 1612009601364973843,
			thumbs : array(
				$client->photoSizeEmpty(
					type : 'UXmbdrBAEGNkT48Y',
				),
				$client->photoSize(
					type : 'eySKGV16wvqC0zOW',
					w : 63,
					h : 82,
					size : 26,
				),
				$client->photoCachedSize(
					type : 'yC7TYz32jgXOV4lU',
					w : 88,
					h : 67,
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoStrippedSize(
					type : 'K7Gr2YTWtnDfzuQX',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoSizeProgressive(
					type : 'UP2y9BNFwCjeDdbS',
					w : 58,
					h : 72,
					sizes : array(38),
				),
				$client->photoPathSize(
					type : '73rzMKJ9Hcw6nYE4',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
			),
			video_thumbs : array(
				$client->videoSize(
					type : 'rzsp8ciPkLl6BIwg',
					w : 99,
					h : 89,
					size : 100,
					video_start_ts : 573191.4970703125,
				),
				$client->videoSizeEmojiMarkup(
					emoji_id : -3414761119228916001,
					background_colors : array(3),
				),
				$client->videoSizeStickerMarkup(
					stickerset : $client->inputStickerSetEmpty(),
					sticker_id : -6203660259269937040,
					background_colors : array(0),
				),
			),
			dc_id : 4,
			attributes : array(
				$client->documentAttributeImageSize(
					w : 59,
					h : 13,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'ZA6DR0QHLvVGT1dq',
					stickerset : $client->inputStickerSetEmpty(),
					mask_coords : $client->maskCoords(
						n : 91,
						x : -1285042.88671875,
						y : 1687483.638671875,
						zoom : 594846.634765625,
					),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : 2045551.234375,
					w : 39,
					h : 83,
					preload_prefix_size : 61,
					video_start_ts : 1327865.8037109375,
					video_codec : 'e5wNxyIYaoOZ0BdQ',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 26,
					title : 'WIoPTwfKNAMjDER1',
					performer : 'frYhGS8Vv5buijCX',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : '4UACTsEg92PLRqM7',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'iGKYyRckDsQ9p7JN',
					stickerset : $client->inputStickerSetEmpty(),
				),
			),
		),
	),
);
```