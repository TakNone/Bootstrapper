# messages.stickerSet

**Description** : *Stickerset and stickers inside it*

**Layer** : 237

```tl
messages.stickerSet#6e153f16 set:StickerSet packs:Vector<StickerPack> keywords:Vector<StickerKeyword> documents:Vector<Document> = messages.StickerSet;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>set</mark> | [`StickerSet`](type/StickerSet) | The stickerset |
| <mark>packs</mark> | [`Vector<StickerPack>`](type/StickerPack) | Emoji info for stickers |
| <mark>keywords</mark> | [`Vector<StickerKeyword>`](type/StickerKeyword) | Keywords for some or every sticker in the stickerset |
| <mark>documents</mark> | [`Vector<Document>`](type/Document) | Stickers in stickerset |

---

## Type

[messages.StickerSet](type/messages.StickerSet)

---

## Example

```php
$messagesStickerSet = $client->messages->stickerSet(
	set : $client->stickerSet(
		archived : true,
		official : true,
		masks : true,
		emojis : true,
		text_color : true,
		channel_emoji_status : true,
		creator : true,
		installed_date : 0,
		id : -2556679453990503838,
		access_hash : 3211819867091488078,
		title : 'fbeXrBMEhZNulc9V',
		short_name : 'YKBhJ9EgTSINOGtp',
		thumbs : array(
			$client->photoSizeEmpty(
				type : 'cDtyqYXeZFI2lTMp',
			),
			$client->photoSize(
				type : 'd7spGgHFX5SDf2mR',
				w : 3,
				h : 26,
				size : 80,
			),
			$client->photoCachedSize(
				type : 'bNyjCS5GHdPlFhwf',
				w : 89,
				h : 42,
				bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->photoStrippedSize(
				type : 'LnVWKNf2i7mdo4xF',
				bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->photoSizeProgressive(
				type : 'uKaqYS5F1LXAPkCI',
				w : 55,
				h : 57,
				sizes : array(30),
			),
			$client->photoPathSize(
				type : 'SXbyHGtju3Qx0dUr',
				bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
		),
		thumb_dc_id : 3,
		thumb_version : 90,
		thumb_document_id : -2807586427239045685,
		count : 85,
		hash : 0,
	),
	packs : array(
		$client->stickerPack(
			emoticon : 'DhmskTHnoUF4QRWK',
			documents : array(5188651793245730302),
		),
	),
	keywords : array(
		$client->stickerKeyword(
			document_id : 3058019658785010703,
			keyword : array('AuzBMVdO2rDGIWYn'),
		),
	),
	documents : array(
		$client->documentEmpty(
			id : 2055339131973452681,
		),
		$client->document(
			id : 3183723695513451308,
			access_hash : 2837896464808701932,
			file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			date : 18,
			mime_type : 'W1DpVtcsaXB6vGSM',
			size : 7194943067773467669,
			thumbs : array(
				$client->photoSizeEmpty(
					type : 'IWjtmsf8J1X4hNyp',
				),
				$client->photoSize(
					type : '2SfNPFbKn06RjvL4',
					w : 26,
					h : 17,
					size : 22,
				),
				$client->photoCachedSize(
					type : 'abRAVeO2JGkYfIjQ',
					w : 83,
					h : 41,
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoStrippedSize(
					type : 'UE3ZIN75CeocLzXW',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoSizeProgressive(
					type : 'q6cKou9BVTbDHIsZ',
					w : 68,
					h : 2,
					sizes : array(100),
				),
				$client->photoPathSize(
					type : 'kgodaYxMnLhrj7IO',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
			),
			video_thumbs : array(
				$client->videoSize(
					type : 'J0ZOvqP9BFj1SfoD',
					w : 50,
					h : 39,
					size : 60,
					video_start_ts : -1524348.271484375,
				),
				$client->videoSizeEmojiMarkup(
					emoji_id : -2422259237031855518,
					background_colors : array(52),
				),
				$client->videoSizeStickerMarkup(
					stickerset : $client->inputStickerSetEmpty(),
					sticker_id : 4244656061772156934,
					background_colors : array(80),
				),
			),
			dc_id : 21,
			attributes : array(
				$client->documentAttributeImageSize(
					w : 80,
					h : 28,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : '0zoW5dhQiKCrT4Zu',
					stickerset : $client->inputStickerSetEmpty(),
					mask_coords : $client->maskCoords(
						n : 61,
						x : -600972.62109375,
						y : 1345937.8505859375,
						zoom : 488575.5009765625,
					),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : 1177615.25390625,
					w : 44,
					h : 96,
					preload_prefix_size : 89,
					video_start_ts : 1416004.9599609375,
					video_codec : 'QIGRfjiw0xK3ADEL',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 29,
					title : 'MTA3QpaJLb6RfH5I',
					performer : 'xL3zr6c7f1gYyo8v',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'RDdtXAHZe5Ku1SWo',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'SQHWUoAYl9uvceC4',
					stickerset : $client->inputStickerSetEmpty(),
				),
			),
		),
	),
);
```