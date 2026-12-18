# inputWebDocument

**Description** : *The document*

**Layer** : 237

```tl
inputWebDocument#9bed434d url:string size:int mime_type:string attributes:Vector<DocumentAttribute> = InputWebDocument;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>url</mark> | [`string`](type/string) | Remote document URL to be downloaded using the appropriate method |
| <mark>size</mark> | [`int`](type/int) | Remote file size |
| <mark>mime_type</mark> | [`string`](type/string) | Mime type |
| <mark>attributes</mark> | [`Vector<DocumentAttribute>`](type/DocumentAttribute) | Attributes for media types |

---

## Type

[InputWebDocument](type/InputWebDocument)

---

## Example

```php
$inputWebDocument = $client->inputWebDocument(
	url : 'https://docs.liveproto.dev',
	size : 21,
	mime_type : 'PeqRSWjJFQBZ81in',
	attributes : array(
		$client->documentAttributeImageSize(
			w : 22,
			h : 11,
		),
		$client->documentAttributeAnimated(),
		$client->documentAttributeSticker(
			mask : true,
			alt : 'LSoPEY74GduAr6i3',
			stickerset : $client->inputStickerSetEmpty(),
			mask_coords : $client->maskCoords(
				n : 28,
				x : 462705.82421875,
				y : 1106695.5546875,
				zoom : 9076.48046875,
			),
		),
		$client->documentAttributeVideo(
			round_message : true,
			supports_streaming : true,
			nosound : true,
			duration : 1537101.46484375,
			w : 72,
			h : 99,
			preload_prefix_size : 36,
			video_start_ts : -1823774.353515625,
			video_codec : 'AKYMrnQLjIhwR4Bq',
		),
		$client->documentAttributeAudio(
			voice : true,
			duration : 20,
			title : 'CJUd4prGMk8H9Y6W',
			performer : '8jzyg6qNAO9xIUeX',
			waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
		),
		$client->documentAttributeFilename(
			file_name : 'EYjXIBnk6StUocap',
		),
		$client->documentAttributeHasStickers(),
		$client->documentAttributeCustomEmoji(
			free : true,
			text_color : true,
			alt : 'ZsfyPwzQJ6S0ReK3',
			stickerset : $client->inputStickerSetEmpty(),
		),
	),
);
```