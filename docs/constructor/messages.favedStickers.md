# messages.favedStickers

**Description** : *Favorited stickers*

**Layer** : 237

```tl
messages.favedStickers#2cb51097 hash:long packs:Vector<StickerPack> stickers:Vector<Document> = messages.FavedStickers;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>hash</mark> | [`long`](type/long) | Hash used for caching, for more info click here |
| <mark>packs</mark> | [`Vector<StickerPack>`](type/StickerPack) | Emojis associated to stickers |
| <mark>stickers</mark> | [`Vector<Document>`](type/Document) | Favorited stickers |

---

## Type

[messages.FavedStickers](type/messages.FavedStickers)

---

## Example

```php
$messagesFavedStickers = $client->messages->favedStickers(
	hash : 0,
	packs : array(
		$client->stickerPack(
			emoticon : 'McVFf2v9krTHPAQN',
			documents : array(4726083626718060017),
		),
	),
	stickers : array(
		$client->documentEmpty(
			id : 4650528790723037318,
		),
		$client->document(
			id : 5420020245808161723,
			access_hash : 1193945792382170067,
			file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			date : 56,
			mime_type : '6X5b7IAiDkfBPCm1',
			size : -2536435898594652533,
			thumbs : array(
				$client->photoSizeEmpty(
					type : 'nGgIixaMyOB6qP2N',
				),
				$client->photoSize(
					type : 'TNgAlZfuIHJ9zPnF',
					w : 97,
					h : 53,
					size : 36,
				),
				$client->photoCachedSize(
					type : '61oGTvKDQWlLEwmM',
					w : 74,
					h : 32,
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoStrippedSize(
					type : '126ihSt0wkoYvlZG',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoSizeProgressive(
					type : '4qb6yDd2zfxEi8Ku',
					w : 15,
					h : 35,
					sizes : array(36),
				),
				$client->photoPathSize(
					type : 'F05Qz6IWJ2ZxAEvL',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
			),
			video_thumbs : array(
				$client->videoSize(
					type : 'kTvo53QCjtfcuniL',
					w : 67,
					h : 30,
					size : 80,
					video_start_ts : -289777.2958984375,
				),
				$client->videoSizeEmojiMarkup(
					emoji_id : -1237766516561151258,
					background_colors : array(94),
				),
				$client->videoSizeStickerMarkup(
					stickerset : $client->inputStickerSetEmpty(),
					sticker_id : 6638423813347138798,
					background_colors : array(78),
				),
			),
			dc_id : 26,
			attributes : array(
				$client->documentAttributeImageSize(
					w : 98,
					h : 61,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'yerCav9fEbwZhlqY',
					stickerset : $client->inputStickerSetEmpty(),
					mask_coords : $client->maskCoords(
						n : 88,
						x : 1436477.5771484375,
						y : 250010.37109375,
						zoom : 704719.287109375,
					),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : 1945673.103515625,
					w : 29,
					h : 6,
					preload_prefix_size : 4,
					video_start_ts : 1117872.59765625,
					video_codec : 'iuahFlbcgPotnZLK',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 88,
					title : 'XZMpc3SGqDjkiyK5',
					performer : 'MPVRqCh2zKJpUbue',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : '4NZUmA6ECdIu0nzL',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'D5wIKu71TpekogAi',
					stickerset : $client->inputStickerSetEmpty(),
				),
			),
		),
	),
);
```