# updateNewStickerSet

**Description** : *A new stickerset was installed*

**Layer** : 237

```tl
updateNewStickerSet#688a30aa stickerset:messages.StickerSet = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>stickerset</mark> | [`messages.StickerSet`](type/messages.StickerSet) | The installed stickerset |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateNewStickerSet(
	stickerset : $client->messages->stickerSet(
		set : $client->stickerSet(
			archived : true,
			official : true,
			masks : true,
			emojis : true,
			text_color : true,
			channel_emoji_status : true,
			creator : true,
			installed_date : 37,
			id : -5227879859465855427,
			access_hash : 4937292088908801494,
			title : 'AtPqunN5IBvksSa9',
			short_name : '6c8YwInKvWEeluqR',
			thumbs : array(
				$client->photoSizeEmpty(
					type : 'iH2xjyo0OQEl7Xeh',
				),
				$client->photoSize(
					type : 'N4iokW5H3s1qjLOz',
					w : 68,
					h : 69,
					size : 67,
				),
				$client->photoCachedSize(
					type : 'piD0NaAoFxdEOM1H',
					w : 95,
					h : 99,
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoStrippedSize(
					type : 'meM1jg4zUG9bn6vr',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoSizeProgressive(
					type : 'mHTJfCt1gVp2beBy',
					w : 53,
					h : 21,
					sizes : array(55),
				),
				$client->photoPathSize(
					type : '5O72brztdPZoW6wX',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
			),
			thumb_dc_id : 79,
			thumb_version : 70,
			thumb_document_id : -5280952835212846440,
			count : 38,
			hash : 0,
		),
		packs : array(
			$client->stickerPack(
				emoticon : 'plcD6t52d8CKoazP',
				documents : array(-297635547684389255),
			),
		),
		keywords : array(
			$client->stickerKeyword(
				document_id : -5769776969940059128,
				keyword : array('Z5QOVaTEBzvYIsiG'),
			),
		),
		documents : array(
			$client->documentEmpty(
				id : -1397736943847814647,
			),
			$client->document(
				id : 4687310274194079495,
				access_hash : 2387675526840903377,
				file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				date : 88,
				mime_type : 'RgIJtjMxiqQ173GA',
				size : -2254262070257143409,
				thumbs : array(
					$client->photoSizeEmpty(
						type : 'X651QNOhjS4R2u8B',
					),
					$client->photoSize(
						type : 'vh8RNb9nOklcKtfG',
						w : 74,
						h : 90,
						size : 80,
					),
					$client->photoCachedSize(
						type : '3UYsaAhnWRB2ev8x',
						w : 77,
						h : 46,
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoStrippedSize(
						type : '3WdNTQ1hCLAFDKGg',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoSizeProgressive(
						type : 'bBUQ6JerlZTOxd2q',
						w : 34,
						h : 28,
						sizes : array(87),
					),
					$client->photoPathSize(
						type : 'SHyis8RD1TIkjGdo',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
				),
				video_thumbs : array(
					$client->videoSize(
						type : 'wAhPuGOy0EDe87Tl',
						w : 92,
						h : 53,
						size : 48,
						video_start_ts : -1755007.064453125,
					),
					$client->videoSizeEmojiMarkup(
						emoji_id : -7817565142637683594,
						background_colors : array(17),
					),
					$client->videoSizeStickerMarkup(
						stickerset : $client->inputStickerSetEmpty(...),
						sticker_id : -1713523284307882110,
						background_colors : array(29),
					),
				),
				dc_id : 17,
				attributes : array(
					$client->documentAttributeImageSize(
						w : 89,
						h : 29,
					),
					$client->documentAttributeAnimated(),
					$client->documentAttributeSticker(
						mask : true,
						alt : 'RAQxJ6MZ2F830wVI',
						stickerset : $client->inputStickerSetEmpty(...),
						mask_coords : $client->maskCoords(...),
					),
					$client->documentAttributeVideo(
						round_message : true,
						supports_streaming : true,
						nosound : true,
						duration : -223241.4365234375,
						w : 43,
						h : 97,
						preload_prefix_size : 33,
						video_start_ts : 360770.9892578125,
						video_codec : 'Xz7n0NKVyAOcxt5B',
					),
					$client->documentAttributeAudio(
						voice : true,
						duration : 34,
						title : 'XJZ7upQ8k21eASiz',
						performer : 'WEbRK4VOGpDFrwBP',
						waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->documentAttributeFilename(
						file_name : '1DMPvs7uVgcrCI5h',
					),
					$client->documentAttributeHasStickers(),
					$client->documentAttributeCustomEmoji(
						free : true,
						text_color : true,
						alt : 'D3TUqJ2MIE14tA5X',
						stickerset : $client->inputStickerSetEmpty(...),
					),
				),
			),
		),
	),
);
```