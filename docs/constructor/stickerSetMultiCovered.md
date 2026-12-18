# stickerSetMultiCovered

**Description** : *Stickerset, with multiple stickers as preview*

**Layer** : 237

```tl
stickerSetMultiCovered#3407e51b set:StickerSet covers:Vector<Document> = StickerSetCovered;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>set</mark> | [`StickerSet`](type/StickerSet) | Stickerset |
| <mark>covers</mark> | [`Vector<Document>`](type/Document) | Preview stickers |

---

## Type

[StickerSetCovered](type/StickerSetCovered)

---

## Example

```php
$stickerSetCovered = $client->stickerSetMultiCovered(
	set : $client->stickerSet(
		archived : true,
		official : true,
		masks : true,
		emojis : true,
		text_color : true,
		channel_emoji_status : true,
		creator : true,
		installed_date : 20,
		id : -7593889560668757448,
		access_hash : -303017283618193116,
		title : 'DqUEpkwArfSP2meM',
		short_name : 'lVEWSCLRzsaBHofZ',
		thumbs : array(
			$client->photoSizeEmpty(
				type : '9phTja72bGAwe8xH',
			),
			$client->photoSize(
				type : '3h7cFZYmQvtlsHDV',
				w : 87,
				h : 98,
				size : 85,
			),
			$client->photoCachedSize(
				type : 'XrGp3uamQLRbNMYW',
				w : 56,
				h : 15,
				bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->photoStrippedSize(
				type : 'uGtC3VdTWlsQUZYX',
				bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->photoSizeProgressive(
				type : 'XaHzRhFAUIDxCgn8',
				w : 7,
				h : 68,
				sizes : array(33),
			),
			$client->photoPathSize(
				type : 'QTAFMrqLbHjEPBZO',
				bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
		),
		thumb_dc_id : 6,
		thumb_version : 31,
		thumb_document_id : -7067723477594491667,
		count : 30,
		hash : 0,
	),
	covers : array(
		$client->documentEmpty(
			id : -672572892463645678,
		),
		$client->document(
			id : 3917675065090513487,
			access_hash : 4033756169589269685,
			file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			date : 0,
			mime_type : 'mFEoRQSCJDlNi2jx',
			size : 5914917056872935866,
			thumbs : array(
				$client->photoSizeEmpty(
					type : 'oU4ZRuNMeX0Acrnw',
				),
				$client->photoSize(
					type : 'cKlzE80eAPot2G9B',
					w : 85,
					h : 36,
					size : 50,
				),
				$client->photoCachedSize(
					type : 'IPqRsulBz9fF2QEh',
					w : 98,
					h : 2,
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoStrippedSize(
					type : 'Zc3SPWEH46kdUBxw',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoSizeProgressive(
					type : 'TLhmrutIoQ4Xw3za',
					w : 18,
					h : 39,
					sizes : array(51),
				),
				$client->photoPathSize(
					type : 'Ku8aZYmJL6r92DUv',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
			),
			video_thumbs : array(
				$client->videoSize(
					type : '5m6bYMzCnoOxAld0',
					w : 32,
					h : 72,
					size : 79,
					video_start_ts : -1552207.7646484375,
				),
				$client->videoSizeEmojiMarkup(
					emoji_id : -8070739488808227424,
					background_colors : array(78),
				),
				$client->videoSizeStickerMarkup(
					stickerset : $client->inputStickerSetEmpty(),
					sticker_id : 2951134092496575054,
					background_colors : array(91),
				),
			),
			dc_id : 54,
			attributes : array(
				$client->documentAttributeImageSize(
					w : 40,
					h : 91,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : '9iZkDSzVwHRUotL8',
					stickerset : $client->inputStickerSetEmpty(),
					mask_coords : $client->maskCoords(
						n : 6,
						x : 1968380.92578125,
						y : -673829.9111328125,
						zoom : -1694291.5,
					),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : -1357374.2109375,
					w : 85,
					h : 5,
					preload_prefix_size : 75,
					video_start_ts : -353956.3828125,
					video_codec : 'Bg5x4aXHnFofvW38',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 24,
					title : 'CUesXm4KOb0RPn1V',
					performer : 'IakZuXtOjb8EAzMm',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'XUkxofmnGgVEcIS0',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'qRn5j3bUAViICvla',
					stickerset : $client->inputStickerSetEmpty(),
				),
			),
		),
	),
);
```