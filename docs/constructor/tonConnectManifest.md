# tonConnectManifest

**Layer** : 237

```tl
tonConnectManifest#12229264 flags:# url:string name:string icon:flags.0?WebDocument = TonConnectManifest;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>url</mark> | [`string`](type/string) | NOTHING |
| <mark>name</mark> | [`string`](type/string) | NOTHING |
| **icon** | [`flags.0?WebDocument`](type/WebDocument) | NOTHING |

---

## Type

[TonConnectManifest](type/TonConnectManifest)

---

## Example

```php
$tonConnectManifest = $client->tonConnectManifest(
	url : 'https://docs.liveproto.dev',
	name : 'qgKXxdv5RjrWFuEQ',
	icon : $client->webDocument(
		url : 'https://docs.liveproto.dev',
		access_hash : 6606240887104203953,
		size : 32,
		mime_type : 'IGeOM58UczhqHQCZ',
		attributes : array(
			$client->documentAttributeImageSize(
				w : 65,
				h : 18,
			),
			$client->documentAttributeAnimated(),
			$client->documentAttributeSticker(
				mask : true,
				alt : 'gNeYWoMfcvEZ2QBO',
				stickerset : $client->inputStickerSetEmpty(),
				mask_coords : $client->maskCoords(
					n : 9,
					x : 1400112.0078125,
					y : -299370.994140625,
					zoom : -185492.5693359375,
				),
			),
			$client->documentAttributeVideo(
				round_message : true,
				supports_streaming : true,
				nosound : true,
				duration : -1903268.00390625,
				w : 23,
				h : 91,
				preload_prefix_size : 81,
				video_start_ts : 1278708.5419921875,
				video_codec : '3zmcUa5NDdlXsnOY',
			),
			$client->documentAttributeAudio(
				voice : true,
				duration : 27,
				title : '27q6GBfueDPdQOAk',
				performer : '06597NdjLlKqWsVM',
				waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->documentAttributeFilename(
				file_name : 'h7l95Vyz3WE2pMTc',
			),
			$client->documentAttributeHasStickers(),
			$client->documentAttributeCustomEmoji(
				free : true,
				text_color : true,
				alt : 'oL82Cflqy7KBkUFN',
				stickerset : $client->inputStickerSetEmpty(),
			),
		),
	),
);
```