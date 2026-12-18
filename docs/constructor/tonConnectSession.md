# tonConnectSession

**Layer** : 237

```tl
tonConnectSession#126556c6 flags:# pending:flags.0?true closing:flags.1?true closed:flags.2?true id:long dapp_client_id:string client_id:flags.3?string nonce:bytes manifest:flags.4?TonConnectManifest manifest_error:flags.5?int date:int = TonConnectSession;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **pending** | [`flags.0?true`](type/true) | NOTHING |
| **closing** | [`flags.1?true`](type/true) | NOTHING |
| **closed** | [`flags.2?true`](type/true) | NOTHING |
| <mark>id</mark> | [`long`](type/long) | NOTHING |
| <mark>dapp_client_id</mark> | [`string`](type/string) | NOTHING |
| **client_id** | [`flags.3?string`](type/string) | NOTHING |
| <mark>nonce</mark> | [`bytes`](type/bytes) | NOTHING |
| **manifest** | [`flags.4?TonConnectManifest`](type/TonConnectManifest) | NOTHING |
| **manifest_error** | [`flags.5?int`](type/int) | NOTHING |
| <mark>date</mark> | [`int`](type/int) | NOTHING |

---

## Type

[TonConnectSession](type/TonConnectSession)

---

## Example

```php
$tonConnectSession = $client->tonConnectSession(
	pending : true,
	closing : true,
	closed : true,
	id : 6214078996030598798,
	dapp_client_id : 'cf7CYIb2pa0OMNoi',
	client_id : 'M7nebP20TVNgHFc4',
	nonce : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
	manifest : $client->tonConnectManifest(
		url : 'https://docs.liveproto.dev',
		name : 'XAb7hy9KLTrUt85i',
		icon : $client->webDocument(
			url : 'https://docs.liveproto.dev',
			access_hash : 4207021959583825637,
			size : 8,
			mime_type : 'Qceyfbk5KYxJSZdB',
			attributes : array(
				$client->documentAttributeImageSize(
					w : 32,
					h : 27,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'zTmcfXh8BvYZ3or7',
					stickerset : $client->inputStickerSetEmpty(...),
					mask_coords : $client->maskCoords(...),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : 108340.3271484375,
					w : 23,
					h : 0,
					preload_prefix_size : 70,
					video_start_ts : -444998.140625,
					video_codec : 'LUYsCeJdSkpOaxT0',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 16,
					title : 'rIWmsMucde8ikv7S',
					performer : 'COVqTaGsnWuj1DAP',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : '75goA3TGRDwVusUK',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'LCrBMi6sqgFmDIUp',
					stickerset : $client->inputStickerSetEmpty(...),
				),
			),
		),
	),
	manifest_error : 77,
	date : 97,
);
```