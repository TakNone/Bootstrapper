# webPageAttributeStickerSet

**Description** : *Contains info about a stickerset &raquo;, for a webPage preview of a stickerset deep link &raquo; \(the webPage will have a type of telegram\_stickerset\)*

**Layer** : 237

```tl
webPageAttributeStickerSet#50cc03d3 flags:# emojis:flags.0?true text_color:flags.1?true stickers:Vector<Document> = WebPageAttribute;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **emojis** | [`flags.0?true`](type/true) | Whether this i s a custom emoji stickerset |
| **text_color** | [`flags.1?true`](type/true) | Whether the color of this TGS custom emoji stickerset should be changed to the text color when used in messages, the accent color if used as emoji status, white on chat photos, or another appropriate color based on context |
| <mark>stickers</mark> | [`Vector<Document>`](type/Document) | A subset of the stickerset in the stickerset |

---

## Type

[WebPageAttribute](type/WebPageAttribute)

---

## Example

```php
$webPageAttribute = $client->webPageAttributeStickerSet(
	emojis : true,
	text_color : true,
	stickers : array(
		$client->documentEmpty(
			id : -8907990008228782010,
		),
		$client->document(
			id : 8908771398195971957,
			access_hash : 8436618313451194943,
			file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			date : 13,
			mime_type : 'EZmt6VL7xd1eMOY9',
			size : 674500813967060640,
			thumbs : array(
				$client->photoSizeEmpty(
					type : 'AIR531NX8tsbCxyB',
				),
				$client->photoSize(
					type : 'RzsGwt0hMYgp2rNf',
					w : 96,
					h : 1,
					size : 28,
				),
				$client->photoCachedSize(
					type : 'VgxjE617XoFPGiNc',
					w : 64,
					h : 40,
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoStrippedSize(
					type : 'SbIsDHBWETdc0pnX',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoSizeProgressive(
					type : 'MH9UrEvPF7yqNwKi',
					w : 40,
					h : 12,
					sizes : array(79),
				),
				$client->photoPathSize(
					type : 'KalTtBDw17AqLW42',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
			),
			video_thumbs : array(
				$client->videoSize(
					type : 'lvMK0FbU2f4jHuLZ',
					w : 94,
					h : 80,
					size : 16,
					video_start_ts : -1653083.564453125,
				),
				$client->videoSizeEmojiMarkup(
					emoji_id : 5501266457933492965,
					background_colors : array(43),
				),
				$client->videoSizeStickerMarkup(
					stickerset : $client->inputStickerSetEmpty(),
					sticker_id : -9176987376601041601,
					background_colors : array(49),
				),
			),
			dc_id : 17,
			attributes : array(
				$client->documentAttributeImageSize(
					w : 3,
					h : 23,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'uehsRxC3YK8DTA0E',
					stickerset : $client->inputStickerSetEmpty(),
					mask_coords : $client->maskCoords(
						n : 44,
						x : -1033511.39453125,
						y : -1092646.70703125,
						zoom : -1453219.3125,
					),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : -1958896.3486328125,
					w : 48,
					h : 98,
					preload_prefix_size : 53,
					video_start_ts : -1666454.529296875,
					video_codec : '03iVYWlnx4dsoZcv',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 56,
					title : 'EvJr7BeFKY3iToxX',
					performer : 'PWafzQOSB1EuGqvI',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'bIdvODyN4ZjSoz6g',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : '4aA31WqszYwtnOIP',
					stickerset : $client->inputStickerSetEmpty(),
				),
			),
		),
	),
);
```