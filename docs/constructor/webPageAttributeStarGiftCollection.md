# webPageAttributeStarGiftCollection

**Description** : *Contains info about a gift collection &raquo; for a webPage preview of a gift collection &raquo; \(the webPage will have a type of telegram\_collection\)*

**Layer** : 237

```tl
webPageAttributeStarGiftCollection#31cad303 icons:Vector<Document> = WebPageAttribute;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>icons</mark> | [`Vector<Document>`](type/Document) | Gifts in the collection |

---

## Type

[WebPageAttribute](type/WebPageAttribute)

---

## Example

```php
$webPageAttribute = $client->webPageAttributeStarGiftCollection(
	icons : array(
		$client->documentEmpty(
			id : 7648076570504840491,
		),
		$client->document(
			id : -7406984078488994412,
			access_hash : -7161003796922889392,
			file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			date : 59,
			mime_type : 'swKaA3MBrNdxL9Co',
			size : 1166913561496618110,
			thumbs : array(
				$client->photoSizeEmpty(
					type : 'F9J1jn6tehpBy0i7',
				),
				$client->photoSize(
					type : '9J7aSo2KQkcRr3OL',
					w : 99,
					h : 10,
					size : 64,
				),
				$client->photoCachedSize(
					type : 'XDAwli2gtI6zKnbG',
					w : 70,
					h : 8,
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoStrippedSize(
					type : 'UO90iXDsld5am1wu',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoSizeProgressive(
					type : '7waHnKxtBmL28X4v',
					w : 8,
					h : 75,
					sizes : array(13),
				),
				$client->photoPathSize(
					type : 'Ome3yZNWqtfIud6l',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
			),
			video_thumbs : array(
				$client->videoSize(
					type : 'balhWjvY9ED2RZ5p',
					w : 39,
					h : 83,
					size : 63,
					video_start_ts : -511691.7080078125,
				),
				$client->videoSizeEmojiMarkup(
					emoji_id : 8997425051101214340,
					background_colors : array(82),
				),
				$client->videoSizeStickerMarkup(
					stickerset : $client->inputStickerSetEmpty(),
					sticker_id : 8990066640950525236,
					background_colors : array(7),
				),
			),
			dc_id : 52,
			attributes : array(
				$client->documentAttributeImageSize(
					w : 57,
					h : 34,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'U4trgmaPbvZcKBiQ',
					stickerset : $client->inputStickerSetEmpty(),
					mask_coords : $client->maskCoords(
						n : 53,
						x : 25890.8671875,
						y : -917061.1396484375,
						zoom : 877434.00390625,
					),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : 113949.044921875,
					w : 42,
					h : 2,
					preload_prefix_size : 49,
					video_start_ts : 999869.015625,
					video_codec : 'R3iKAFcPBd4xpSGf',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 42,
					title : 'gNdRrv9EJPnqXTYe',
					performer : 'TPFjkRocDabfI3qS',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : '0lQqUiO4cfM27dth',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'Rfbd94NurYw2F7LA',
					stickerset : $client->inputStickerSetEmpty(),
				),
			),
		),
	),
);
```