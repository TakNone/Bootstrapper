# messages.foundStickerSets

**Description** : *Found stickersets*

**Layer** : 237

```tl
messages.foundStickerSets#8af09dd2 hash:long sets:Vector<StickerSetCovered> = messages.FoundStickerSets;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>hash</mark> | [`long`](type/long) | Hash used for caching, for more info click here |
| <mark>sets</mark> | [`Vector<StickerSetCovered>`](type/StickerSetCovered) | Found stickersets |

---

## Type

[messages.FoundStickerSets](type/messages.FoundStickerSets)

---

## Example

```php
$messagesFoundStickerSets = $client->messages->foundStickerSets(
	hash : 0,
	sets : array(
		$client->stickerSetCovered(
			set : $client->stickerSet(
				archived : true,
				official : true,
				masks : true,
				emojis : true,
				text_color : true,
				channel_emoji_status : true,
				creator : true,
				installed_date : 56,
				id : -350407507928896857,
				access_hash : -6227384924060239433,
				title : 'Q4BTCMtwpVlWcYJS',
				short_name : 'qiUWGZFfOves0wT4',
				thumbs : array(
					$client->photoSizeEmpty(
						type : 'ojeqvygx4OrEINZH',
					),
					$client->photoSize(
						type : 'pbVvLZscEkgTHyOJ',
						w : 64,
						h : 52,
						size : 31,
					),
					$client->photoCachedSize(
						type : 'xSurpeG6oR2mJZwO',
						w : 96,
						h : 32,
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoStrippedSize(
						type : 'lwhJGZ6iuqPdaTyK',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoSizeProgressive(
						type : '5ptklWnP2RDo1cS0',
						w : 92,
						h : 5,
						sizes : array(93),
					),
					$client->photoPathSize(
						type : 'U8QZuyzAshviGfBH',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
				),
				thumb_dc_id : 0,
				thumb_version : 35,
				thumb_document_id : 4811540427169708849,
				count : 18,
				hash : 0,
			),
			cover : $client->documentEmpty(
				id : -1874946471189463109,
			),
		),
		$client->stickerSetMultiCovered(
			set : $client->stickerSet(
				archived : true,
				official : true,
				masks : true,
				emojis : true,
				text_color : true,
				channel_emoji_status : true,
				creator : true,
				installed_date : 15,
				id : 6153656308365565610,
				access_hash : 1645130608459801966,
				title : 'iUn5LQ17eKEv2xIg',
				short_name : 'Hs07O8FNkJ5zc9af',
				thumbs : array(
					$client->photoSizeEmpty(
						type : 'pveXA6Zn7W34UdSt',
					),
					$client->photoSize(
						type : 'ZpxdIGfSzKBQAT2E',
						w : 84,
						h : 89,
						size : 49,
					),
					$client->photoCachedSize(
						type : 'jnB7ZQOFGr9KYexN',
						w : 6,
						h : 15,
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoStrippedSize(
						type : 'oDsan8QVPcgfACO4',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoSizeProgressive(
						type : 'oKmqGRP8nWUAw6lk',
						w : 24,
						h : 75,
						sizes : array(67),
					),
					$client->photoPathSize(
						type : 'ChV65Y3zR4uwBy82',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
				),
				thumb_dc_id : 74,
				thumb_version : 87,
				thumb_document_id : -5898474525290443239,
				count : 69,
				hash : 0,
			),
			covers : array(
				$client->documentEmpty(
					id : -6600982895928638844,
				),
				$client->document(
					id : 3873297199118763597,
					access_hash : -3385068855918973567,
					file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					date : 51,
					mime_type : '81cxeLY4I5GQHjsw',
					size : 2297280111976083821,
					thumbs : array(
						$client->photoSizeEmpty(
							type : 'DGVQvBFdocP5ASRz',
						),
						$client->photoSize(
							type : '1zQO2atvipnDFcB4',
							w : 10,
							h : 98,
							size : 62,
						),
						$client->photoCachedSize(
							type : 'bBGIXnDtJ6PaUuZh',
							w : 31,
							h : 38,
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->photoStrippedSize(
							type : 'g4sjk5PSwX0ZWOiB',
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->photoSizeProgressive(
							type : 'TSCoFwJQ80heU3BE',
							w : 61,
							h : 47,
							sizes : array(90),
						),
						$client->photoPathSize(
							type : 'oms7FRjKx3JqO4ky',
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
					),
					video_thumbs : array(
						$client->videoSize(
							type : '8DXHh6omqLdCaFfM',
							w : 76,
							h : 48,
							size : 36,
							video_start_ts : 35881.2255859375,
						),
						$client->videoSizeEmojiMarkup(
							emoji_id : -109860759646705653,
							background_colors : array(41),
						),
						$client->videoSizeStickerMarkup(
							stickerset : $client->inputStickerSetEmpty(...),
							sticker_id : -3933914004696275285,
							background_colors : array(31),
						),
					),
					dc_id : 66,
					attributes : array(
						$client->documentAttributeImageSize(
							w : 71,
							h : 95,
						),
						$client->documentAttributeAnimated(),
						$client->documentAttributeSticker(
							mask : true,
							alt : 'ToM6j1e0pRsBQuz2',
							stickerset : $client->inputStickerSetEmpty(...),
							mask_coords : $client->maskCoords(...),
						),
						$client->documentAttributeVideo(
							round_message : true,
							supports_streaming : true,
							nosound : true,
							duration : 1970985.41796875,
							w : 52,
							h : 79,
							preload_prefix_size : 23,
							video_start_ts : -52902.271484375,
							video_codec : 'f8M3QbS5q6A2etpL',
						),
						$client->documentAttributeAudio(
							voice : true,
							duration : 21,
							title : 'Z2nTLxsIa0ACiMY7',
							performer : 'mqPKNo0U4ra1Gy8I',
							waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->documentAttributeFilename(
							file_name : 'ck6GAsJQYHBhOrZz',
						),
						$client->documentAttributeHasStickers(),
						$client->documentAttributeCustomEmoji(
							free : true,
							text_color : true,
							alt : 'TSyEX5ZGsvLod49M',
							stickerset : $client->inputStickerSetEmpty(...),
						),
					),
				),
			),
		),
		$client->stickerSetFullCovered(
			set : $client->stickerSet(
				archived : true,
				official : true,
				masks : true,
				emojis : true,
				text_color : true,
				channel_emoji_status : true,
				creator : true,
				installed_date : 56,
				id : -5651276960950529592,
				access_hash : 5771074904437074972,
				title : 'Q9TZw5fxMjO4k6Dq',
				short_name : 'wevbgxfFj8q2Xpzo',
				thumbs : array(
					$client->photoSizeEmpty(
						type : 'boYxnWfHF9UCAlpu',
					),
					$client->photoSize(
						type : 'ka1FnwzKvNsDAS6g',
						w : 67,
						h : 18,
						size : 36,
					),
					$client->photoCachedSize(
						type : 'PQWHFXwCc2Ls75bU',
						w : 10,
						h : 91,
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoStrippedSize(
						type : 'IUkGFQLRdjZbr13h',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoSizeProgressive(
						type : 'piruHChavlNxnmPO',
						w : 17,
						h : 60,
						sizes : array(63),
					),
					$client->photoPathSize(
						type : 'jyUxcfJZFaIuWpsb',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
				),
				thumb_dc_id : 13,
				thumb_version : 52,
				thumb_document_id : -145398499875413995,
				count : 37,
				hash : 0,
			),
			packs : array(
				$client->stickerPack(
					emoticon : 'qYJva34WwKse7EZM',
					documents : array(4912751434300741178),
				),
			),
			keywords : array(
				$client->stickerKeyword(
					document_id : -1029910891061257025,
					keyword : array('LIJwl5MSzTjhp37G'),
				),
			),
			documents : array(
				$client->documentEmpty(
					id : -5048087031974105891,
				),
				$client->document(
					id : 3039413016252856818,
					access_hash : -1938430794777038263,
					file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					date : 81,
					mime_type : 'vDAJeTQF9LCdN07o',
					size : -6613340820894586737,
					thumbs : array(
						$client->photoSizeEmpty(
							type : 'z1BImN0nvFJGaLTx',
						),
						$client->photoSize(
							type : 'ZYxUitwPIWJh19Hb',
							w : 90,
							h : 9,
							size : 6,
						),
						$client->photoCachedSize(
							type : 'ZVhWHsP35RpdNvAu',
							w : 85,
							h : 8,
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->photoStrippedSize(
							type : '20fhMD3lSoW6bZRy',
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->photoSizeProgressive(
							type : '2OgLTMwcQAxertHK',
							w : 79,
							h : 34,
							sizes : array(72),
						),
						$client->photoPathSize(
							type : 'Im0QWC6xighoGSw4',
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
					),
					video_thumbs : array(
						$client->videoSize(
							type : 'JyI8Xr0QZAf2l3pB',
							w : 59,
							h : 81,
							size : 70,
							video_start_ts : -506227.14453125,
						),
						$client->videoSizeEmojiMarkup(
							emoji_id : 3965642205102813370,
							background_colors : array(85),
						),
						$client->videoSizeStickerMarkup(
							stickerset : $client->inputStickerSetEmpty(...),
							sticker_id : 7341569222809589503,
							background_colors : array(95),
						),
					),
					dc_id : 72,
					attributes : array(
						$client->documentAttributeImageSize(
							w : 18,
							h : 57,
						),
						$client->documentAttributeAnimated(),
						$client->documentAttributeSticker(
							mask : true,
							alt : 'irXl5mOjIgbVdnha',
							stickerset : $client->inputStickerSetEmpty(...),
							mask_coords : $client->maskCoords(...),
						),
						$client->documentAttributeVideo(
							round_message : true,
							supports_streaming : true,
							nosound : true,
							duration : 1126985.951171875,
							w : 99,
							h : 83,
							preload_prefix_size : 13,
							video_start_ts : -1290719.2802734375,
							video_codec : '1JqDKzG3a7vg26TX',
						),
						$client->documentAttributeAudio(
							voice : true,
							duration : 81,
							title : 'JA0CnfEzoxLlu29Q',
							performer : 'a6JixD3bwtQFmEKl',
							waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->documentAttributeFilename(
							file_name : 'csrEnuQkqVWhjatY',
						),
						$client->documentAttributeHasStickers(),
						$client->documentAttributeCustomEmoji(
							free : true,
							text_color : true,
							alt : 'Q3l9uXZdjb2fPa0R',
							stickerset : $client->inputStickerSetEmpty(...),
						),
					),
				),
			),
		),
		$client->stickerSetNoCovered(
			set : $client->stickerSet(
				archived : true,
				official : true,
				masks : true,
				emojis : true,
				text_color : true,
				channel_emoji_status : true,
				creator : true,
				installed_date : 22,
				id : -9195584992342356191,
				access_hash : -5452751423250140741,
				title : 'gnWTmzfSUAi83B9V',
				short_name : 'rZpUn2R4futNhmwI',
				thumbs : array(
					$client->photoSizeEmpty(
						type : 'kwfb0n4SoCDgOpAN',
					),
					$client->photoSize(
						type : 'AEko1fT8cvsteJ0K',
						w : 41,
						h : 86,
						size : 81,
					),
					$client->photoCachedSize(
						type : 'IoG2hETj7wmp34C6',
						w : 23,
						h : 56,
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoStrippedSize(
						type : 'Gjg5XCsWaDLhUt9d',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoSizeProgressive(
						type : 'eH7CLfWAQPzEpukq',
						w : 0,
						h : 71,
						sizes : array(91),
					),
					$client->photoPathSize(
						type : 'DJmAf53BvdXWK8SU',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
				),
				thumb_dc_id : 87,
				thumb_version : 83,
				thumb_document_id : 370336170078868505,
				count : 99,
				hash : 0,
			),
		),
	),
);
```