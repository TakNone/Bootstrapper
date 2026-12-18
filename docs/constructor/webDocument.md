# webDocument

**Description** : *Remote document*

**Layer** : 237

```tl
webDocument#1c570ed1 url:string access_hash:long size:int mime_type:string attributes:Vector<DocumentAttribute> = WebDocument;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>url</mark> | [`string`](type/string) | Document URL |
| <mark>access_hash</mark> | [`long`](type/long) | Access hash |
| <mark>size</mark> | [`int`](type/int) | File size |
| <mark>mime_type</mark> | [`string`](type/string) | MIME type |
| <mark>attributes</mark> | [`Vector<DocumentAttribute>`](type/DocumentAttribute) | Attributes for media types |

---

## Type

[WebDocument](type/WebDocument)

---

## Example

```php
$webDocument = $client->webDocument(
	url : 'https://docs.liveproto.dev',
	access_hash : 8291433221763576447,
	size : 48,
	mime_type : 'wWH3LnGKe6OxqPQC',
	attributes : array(
		$client->documentAttributeImageSize(
			w : 47,
			h : 35,
		),
		$client->documentAttributeAnimated(),
		$client->documentAttributeSticker(
			mask : true,
			alt : 'bWYCH1kZcdXl3LFK',
			stickerset : $client->inputStickerSetEmpty(),
			mask_coords : $client->maskCoords(
				n : 87,
				x : -500852.8203125,
				y : -1875226.7421875,
				zoom : 1810816.4638671875,
			),
		),
		$client->documentAttributeVideo(
			round_message : true,
			supports_streaming : true,
			nosound : true,
			duration : -134318.166015625,
			w : 56,
			h : 12,
			preload_prefix_size : 52,
			video_start_ts : 1538278.2578125,
			video_codec : 'sKMBRUalTutIxkON',
		),
		$client->documentAttributeAudio(
			voice : true,
			duration : 60,
			title : 'W3k6J2BqMZb8pm75',
			performer : 'yjrReCGEHNnlbJwY',
			waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
		),
		$client->documentAttributeFilename(
			file_name : 'B0eq4RmfN2oTAzkV',
		),
		$client->documentAttributeHasStickers(),
		$client->documentAttributeCustomEmoji(
			free : true,
			text_color : true,
			alt : '2khZI4Ve5NJFlu0C',
			stickerset : $client->inputStickerSetEmpty(),
		),
	),
);
```