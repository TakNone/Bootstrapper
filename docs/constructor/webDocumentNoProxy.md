# webDocumentNoProxy

**Description** : *Remote document that can be downloaded without proxying through telegram*

**Layer** : 237

```tl
webDocumentNoProxy#f9c8bcc6 url:string size:int mime_type:string attributes:Vector<DocumentAttribute> = WebDocument;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>url</mark> | [`string`](type/string) | Document URL |
| <mark>size</mark> | [`int`](type/int) | File size |
| <mark>mime_type</mark> | [`string`](type/string) | MIME type |
| <mark>attributes</mark> | [`Vector<DocumentAttribute>`](type/DocumentAttribute) | Attributes for media types |

---

## Type

[WebDocument](type/WebDocument)

---

## Example

```php
$webDocument = $client->webDocumentNoProxy(
	url : 'https://docs.liveproto.dev',
	size : 4,
	mime_type : 'xYWAg74LdnHiI8GT',
	attributes : array(
		$client->documentAttributeImageSize(
			w : 18,
			h : 10,
		),
		$client->documentAttributeAnimated(),
		$client->documentAttributeSticker(
			mask : true,
			alt : 'OG5ruml0Vte7P4QS',
			stickerset : $client->inputStickerSetEmpty(),
			mask_coords : $client->maskCoords(
				n : 16,
				x : 427126.3564453125,
				y : -168824.8310546875,
				zoom : -1003440.302734375,
			),
		),
		$client->documentAttributeVideo(
			round_message : true,
			supports_streaming : true,
			nosound : true,
			duration : 639806.2255859375,
			w : 30,
			h : 85,
			preload_prefix_size : 99,
			video_start_ts : 1483133.111328125,
			video_codec : 'UAcJ7rvTRZ8VQ5m3',
		),
		$client->documentAttributeAudio(
			voice : true,
			duration : 52,
			title : 'z1WdENck9VtngqCU',
			performer : 'tx6Wb7QPB48hXSkK',
			waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
		),
		$client->documentAttributeFilename(
			file_name : '4tqz9KkPvcSJwEQI',
		),
		$client->documentAttributeHasStickers(),
		$client->documentAttributeCustomEmoji(
			free : true,
			text_color : true,
			alt : 'Hnku6pZFlxPMtJLD',
			stickerset : $client->inputStickerSetEmpty(),
		),
	),
);
```