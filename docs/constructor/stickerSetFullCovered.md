# stickerSetFullCovered

**Description** : *Stickerset preview with all stickers of the stickerset included\.
Currently used only for custom emoji stickersets, to avoid a further call to messages\.getStickerSet*

**Layer** : 237

```tl
stickerSetFullCovered#40d13c0e set:StickerSet packs:Vector<StickerPack> keywords:Vector<StickerKeyword> documents:Vector<Document> = StickerSetCovered;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>set</mark> | [`StickerSet`](type/StickerSet) | Stickerset |
| <mark>packs</mark> | [`Vector<StickerPack>`](type/StickerPack) | Emoji information about every sticker in the stickerset |
| <mark>keywords</mark> | [`Vector<StickerKeyword>`](type/StickerKeyword) | Keywords for some or every sticker in the stickerset |
| <mark>documents</mark> | [`Vector<Document>`](type/Document) | Stickers |

---

## Type

[StickerSetCovered](type/StickerSetCovered)

---

## Example

```php
$stickerSetCovered = $client->stickerSetFullCovered(
	set : $client->stickerSet(
		archived : true,
		official : true,
		masks : true,
		emojis : true,
		text_color : true,
		channel_emoji_status : true,
		creator : true,
		installed_date : 67,
		id : 759181091037693001,
		access_hash : -6380119321735033604,
		title : '20Nu9kofCZASps3L',
		short_name : '9yWtrkiumOocCBVH',
		thumbs : array(
			$client->photoSizeEmpty(
				type : 'KvEnm1fkrQ62wpJx',
			),
			$client->photoSize(
				type : 's7KnOj5By1EwvbPq',
				w : 54,
				h : 87,
				size : 1,
			),
			$client->photoCachedSize(
				type : 'VsjfDW7yZv3Oiuag',
				w : 42,
				h : 19,
				bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->photoStrippedSize(
				type : '7c15ZFUpfbKDIxuS',
				bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->photoSizeProgressive(
				type : '4iTawWrsp5G8fJtB',
				w : 24,
				h : 87,
				sizes : array(52),
			),
			$client->photoPathSize(
				type : 'IW9JveFDyzMhaOUg',
				bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
		),
		thumb_dc_id : 100,
		thumb_version : 84,
		thumb_document_id : 7639240716476437687,
		count : 9,
		hash : 0,
	),
	packs : array(
		$client->stickerPack(
			emoticon : 'kZPOVd9045xp7BMl',
			documents : array(-442814011141315422),
		),
	),
	keywords : array(
		$client->stickerKeyword(
			document_id : -7577217691453936932,
			keyword : array('H2mDlpFOET5yjKn9'),
		),
	),
	documents : array(
		$client->documentEmpty(
			id : -3130119046280279194,
		),
		$client->document(
			id : 7297602241181987429,
			access_hash : -5899103266499505523,
			file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			date : 33,
			mime_type : '5VifgmbAyRE4YGTh',
			size : 7657491177629775021,
			thumbs : array(
				$client->photoSizeEmpty(
					type : 'YBe5qoXDFVx6w0jE',
				),
				$client->photoSize(
					type : '46HRO5ZzjfIuFvUo',
					w : 0,
					h : 34,
					size : 18,
				),
				$client->photoCachedSize(
					type : 'fcJGY0lpiuKOoSwq',
					w : 92,
					h : 95,
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoStrippedSize(
					type : 'lydf1ob7hQP6jTx9',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoSizeProgressive(
					type : 'I28MaD3HX5WLAu6O',
					w : 86,
					h : 72,
					sizes : array(15),
				),
				$client->photoPathSize(
					type : 'WiKRSbgZ6P9XfG8h',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
			),
			video_thumbs : array(
				$client->videoSize(
					type : 'Xy5UASYuH7kqlETg',
					w : 14,
					h : 30,
					size : 4,
					video_start_ts : -1333620.603515625,
				),
				$client->videoSizeEmojiMarkup(
					emoji_id : 3846897657285586503,
					background_colors : array(11),
				),
				$client->videoSizeStickerMarkup(
					stickerset : $client->inputStickerSetEmpty(),
					sticker_id : 5018958072376566024,
					background_colors : array(96),
				),
			),
			dc_id : 78,
			attributes : array(
				$client->documentAttributeImageSize(
					w : 87,
					h : 17,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'F3VDH4kCPU8lWch6',
					stickerset : $client->inputStickerSetEmpty(),
					mask_coords : $client->maskCoords(
						n : 83,
						x : 85048.888671875,
						y : -749217.7255859375,
						zoom : -1876619.333984375,
					),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : 1436293.79296875,
					w : 42,
					h : 95,
					preload_prefix_size : 66,
					video_start_ts : -1376872.3154296875,
					video_codec : 'HdpWZAR6J7IXhCnx',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 78,
					title : 'drCtcOBIvlQkmF0N',
					performer : 'zBwVUYE5lKkp9MFv',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : '0dU6sp4yrPlOfZbV',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 't1Yg0SrRp2dWNlD7',
					stickerset : $client->inputStickerSetEmpty(),
				),
			),
		),
	),
);
```