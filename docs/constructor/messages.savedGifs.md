# messages.savedGifs

**Description** : *Saved gifs*

**Layer** : 237

```tl
messages.savedGifs#84a02a0d hash:long gifs:Vector<Document> = messages.SavedGifs;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>hash</mark> | [`long`](type/long) | Hash used for caching, for more info click here |
| <mark>gifs</mark> | [`Vector<Document>`](type/Document) | List of saved gifs |

---

## Type

[messages.SavedGifs](type/messages.SavedGifs)

---

## Example

```php
$messagesSavedGifs = $client->messages->savedGifs(
	hash : 0,
	gifs : array(
		$client->documentEmpty(
			id : -6806701589889696969,
		),
		$client->document(
			id : -4925658011782571312,
			access_hash : 6756554539425885703,
			file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			date : 32,
			mime_type : 'KgwFdXbtSyeT7L8A',
			size : 5820165287618378908,
			thumbs : array(
				$client->photoSizeEmpty(
					type : 'lk7zB2TmXUHFdWcu',
				),
				$client->photoSize(
					type : '3GIgYHrOsn5tvCMS',
					w : 14,
					h : 73,
					size : 96,
				),
				$client->photoCachedSize(
					type : 'vDegMjO6kruPUBq8',
					w : 77,
					h : 41,
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoStrippedSize(
					type : 'cR7jsKqaHQD5WTIB',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoSizeProgressive(
					type : 'r9M8mtViRWkDfpqB',
					w : 17,
					h : 17,
					sizes : array(72),
				),
				$client->photoPathSize(
					type : 'gisKNt8o4jqBGz0F',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
			),
			video_thumbs : array(
				$client->videoSize(
					type : 'ThJOpNqwgbxvBLms',
					w : 49,
					h : 90,
					size : 8,
					video_start_ts : -847400.6357421875,
				),
				$client->videoSizeEmojiMarkup(
					emoji_id : -627329151605663664,
					background_colors : array(77),
				),
				$client->videoSizeStickerMarkup(
					stickerset : $client->inputStickerSetEmpty(),
					sticker_id : -8238084365614048903,
					background_colors : array(3),
				),
			),
			dc_id : 72,
			attributes : array(
				$client->documentAttributeImageSize(
					w : 76,
					h : 40,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'DJRvkB14NlQe5KCW',
					stickerset : $client->inputStickerSetEmpty(),
					mask_coords : $client->maskCoords(
						n : 50,
						x : 1275977.45703125,
						y : 1824692.6591796875,
						zoom : 191947.0654296875,
					),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : 910279.00390625,
					w : 49,
					h : 51,
					preload_prefix_size : 0,
					video_start_ts : 965028.1162109375,
					video_codec : 'zbdIQDiPVL6whfOA',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 3,
					title : 'VH47qOERuNBmojGT',
					performer : 'knOEXvzgMf46RYDF',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'ow5hfBWztr9xaLnd',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'DPy3A6zelSgYfX21',
					stickerset : $client->inputStickerSetEmpty(),
				),
			),
		),
	),
);
```