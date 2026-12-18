# messages.archivedStickers

**Description** : *Archived stickersets*

**Layer** : 237

```tl
messages.archivedStickers#4fcba9c8 count:int sets:Vector<StickerSetCovered> = messages.ArchivedStickers;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>count</mark> | [`int`](type/int) | Number of archived stickers |
| <mark>sets</mark> | [`Vector<StickerSetCovered>`](type/StickerSetCovered) | Archived stickersets |

---

## Type

[messages.ArchivedStickers](type/messages.ArchivedStickers)

---

## Example

```php
$messagesArchivedStickers = $client->messages->archivedStickers(
	count : 53,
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
				installed_date : 41,
				id : -1476504834242262129,
				access_hash : -875362341280602292,
				title : 'GwqgmIRPnlzWM9ai',
				short_name : '9rEYl47jz60TvKnL',
				thumbs : array(
					$client->photoSizeEmpty(
						type : 'IKR8kGd13jbrwLsN',
					),
					$client->photoSize(
						type : 'sxgF7I8ZPUDcj1B5',
						w : 61,
						h : 4,
						size : 26,
					),
					$client->photoCachedSize(
						type : 'Gq5rJQo2pRHvdNeF',
						w : 51,
						h : 82,
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoStrippedSize(
						type : 'TYKojm1OxHt4ndsB',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoSizeProgressive(
						type : 'LMdOybNS4ZnC7BzV',
						w : 8,
						h : 0,
						sizes : array(64),
					),
					$client->photoPathSize(
						type : 'XvVpuD3jU9cQChIw',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
				),
				thumb_dc_id : 10,
				thumb_version : 28,
				thumb_document_id : -3057849966185265367,
				count : 17,
				hash : 0,
			),
			cover : $client->documentEmpty(
				id : -799031012031896632,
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
				installed_date : 23,
				id : -8624389800752609342,
				access_hash : -1478492953982965332,
				title : 'kJupcRzYwfe34ymX',
				short_name : 'KUmMwVl34idNFrGR',
				thumbs : array(
					$client->photoSizeEmpty(
						type : 'pgGDTJRk1Q7sXjdV',
					),
					$client->photoSize(
						type : 'sjxXHUcDz61PRVy9',
						w : 80,
						h : 37,
						size : 36,
					),
					$client->photoCachedSize(
						type : 'mS3gpwRV4iHz80N6',
						w : 97,
						h : 53,
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoStrippedSize(
						type : 'SXnQAbLdvymzYjqO',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoSizeProgressive(
						type : 'm98LfuyJBdxvHIp1',
						w : 17,
						h : 95,
						sizes : array(41),
					),
					$client->photoPathSize(
						type : 'eFnT5yz3NCroWY4q',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
				),
				thumb_dc_id : 74,
				thumb_version : 58,
				thumb_document_id : 4909226413131644292,
				count : 35,
				hash : 0,
			),
			covers : array(
				$client->documentEmpty(
					id : -7377841152642081837,
				),
				$client->document(
					id : -3672856414873129519,
					access_hash : 5600743133482935031,
					file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					date : 71,
					mime_type : 'U60tCRfE1DHiS4cj',
					size : 3552328867606868329,
					thumbs : array(
						$client->photoSizeEmpty(
							type : 'Bvmt0HujML3ZxswW',
						),
						$client->photoSize(
							type : 'UdNzXPnsGOCLqr5p',
							w : 95,
							h : 63,
							size : 60,
						),
						$client->photoCachedSize(
							type : 'yxoqhBe8KDzmbIU7',
							w : 14,
							h : 65,
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->photoStrippedSize(
							type : '25MfQgyXtAVqPc0x',
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->photoSizeProgressive(
							type : 'qmHpK8NTOSYZVULE',
							w : 14,
							h : 64,
							sizes : array(39),
						),
						$client->photoPathSize(
							type : 'qPkdcHOjmLaJS4UK',
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
					),
					video_thumbs : array(
						$client->videoSize(
							type : 'Tx3bEZuom2jfv7h5',
							w : 0,
							h : 20,
							size : 74,
							video_start_ts : 303810.5068359375,
						),
						$client->videoSizeEmojiMarkup(
							emoji_id : -838806712878687829,
							background_colors : array(21),
						),
						$client->videoSizeStickerMarkup(
							stickerset : $client->inputStickerSetEmpty(...),
							sticker_id : 2620247868006778799,
							background_colors : array(77),
						),
					),
					dc_id : 88,
					attributes : array(
						$client->documentAttributeImageSize(
							w : 5,
							h : 35,
						),
						$client->documentAttributeAnimated(),
						$client->documentAttributeSticker(
							mask : true,
							alt : 'I5oMzQsy7LhWn1ct',
							stickerset : $client->inputStickerSetEmpty(...),
							mask_coords : $client->maskCoords(...),
						),
						$client->documentAttributeVideo(
							round_message : true,
							supports_streaming : true,
							nosound : true,
							duration : 684600.1396484375,
							w : 74,
							h : 66,
							preload_prefix_size : 0,
							video_start_ts : 454515.84375,
							video_codec : 'mFWCoghGLZD7nMiP',
						),
						$client->documentAttributeAudio(
							voice : true,
							duration : 15,
							title : 'wkU4KSiBIjyhlFWJ',
							performer : 'tpsMbg241fK3uClW',
							waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->documentAttributeFilename(
							file_name : '5BqVtTwbfvJCjzKa',
						),
						$client->documentAttributeHasStickers(),
						$client->documentAttributeCustomEmoji(
							free : true,
							text_color : true,
							alt : 'MKGhz1qHIYJSc8rv',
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
				installed_date : 95,
				id : 3857241583058885482,
				access_hash : -3735003438003127211,
				title : 'eCFBMrmxz0QobpYf',
				short_name : 'dsu8aKQxF05oBlA2',
				thumbs : array(
					$client->photoSizeEmpty(
						type : 'rQ2Fyp9kUnLea5D0',
					),
					$client->photoSize(
						type : 'JaYREgeh5its0fT4',
						w : 83,
						h : 48,
						size : 65,
					),
					$client->photoCachedSize(
						type : 'G5nJWgDyCtcVIYHT',
						w : 4,
						h : 16,
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoStrippedSize(
						type : 'Jvus15LwBeXC3zoi',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoSizeProgressive(
						type : 'vVFEgLK9l6xNpBrC',
						w : 16,
						h : 31,
						sizes : array(12),
					),
					$client->photoPathSize(
						type : 'UaRCA8wHJymdTfBg',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
				),
				thumb_dc_id : 56,
				thumb_version : 72,
				thumb_document_id : 5784237625268916426,
				count : 58,
				hash : 0,
			),
			packs : array(
				$client->stickerPack(
					emoticon : 'nJPeFCQLZxzVE4p8',
					documents : array(-3156772406967843857),
				),
			),
			keywords : array(
				$client->stickerKeyword(
					document_id : -2088515054827814939,
					keyword : array('jJExb3URoQWDyvuG'),
				),
			),
			documents : array(
				$client->documentEmpty(
					id : 8304966491636781653,
				),
				$client->document(
					id : 4795266922359390845,
					access_hash : 9032615830380082957,
					file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					date : 5,
					mime_type : 'jJY3fwKZMhXsxnFL',
					size : 3317318344683662913,
					thumbs : array(
						$client->photoSizeEmpty(
							type : 'fuSERvsAijcoZ4Km',
						),
						$client->photoSize(
							type : '0nq7cXaAVHv4B13j',
							w : 37,
							h : 36,
							size : 94,
						),
						$client->photoCachedSize(
							type : 'HSqbGEXmk3KD4UzY',
							w : 62,
							h : 64,
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->photoStrippedSize(
							type : '4SMzRrLhIP01eCTi',
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->photoSizeProgressive(
							type : 'BpVPfjNcXRqrgU5v',
							w : 82,
							h : 50,
							sizes : array(39),
						),
						$client->photoPathSize(
							type : 'P8JC4cTfFIjV1pDZ',
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
					),
					video_thumbs : array(
						$client->videoSize(
							type : 'URSNxqZmiGhTneb4',
							w : 15,
							h : 72,
							size : 42,
							video_start_ts : -909617.7265625,
						),
						$client->videoSizeEmojiMarkup(
							emoji_id : -5948139856711347075,
							background_colors : array(47),
						),
						$client->videoSizeStickerMarkup(
							stickerset : $client->inputStickerSetEmpty(...),
							sticker_id : 7678300896065724024,
							background_colors : array(77),
						),
					),
					dc_id : 69,
					attributes : array(
						$client->documentAttributeImageSize(
							w : 0,
							h : 53,
						),
						$client->documentAttributeAnimated(),
						$client->documentAttributeSticker(
							mask : true,
							alt : '1X36PIhU9mercGxA',
							stickerset : $client->inputStickerSetEmpty(...),
							mask_coords : $client->maskCoords(...),
						),
						$client->documentAttributeVideo(
							round_message : true,
							supports_streaming : true,
							nosound : true,
							duration : -1030898.0224609375,
							w : 58,
							h : 16,
							preload_prefix_size : 6,
							video_start_ts : 225186.5087890625,
							video_codec : 'TU9u6Gvoc40WSrlQ',
						),
						$client->documentAttributeAudio(
							voice : true,
							duration : 96,
							title : 'visGhoD4POK1VYNp',
							performer : 'Ab5dQmUHozNJriKt',
							waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->documentAttributeFilename(
							file_name : '2CjwMUW3PoEmkD1Z',
						),
						$client->documentAttributeHasStickers(),
						$client->documentAttributeCustomEmoji(
							free : true,
							text_color : true,
							alt : 'RwmIox2T8BlZ3uiU',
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
				installed_date : 19,
				id : -3520999589579246286,
				access_hash : -6004801869125781509,
				title : '324ZjdkMbmxpS6Qu',
				short_name : 'vKfdjDUAraGlPcOh',
				thumbs : array(
					$client->photoSizeEmpty(
						type : 'eDpaTPxIGOUZmnFo',
					),
					$client->photoSize(
						type : 'MgRdTAhsiLW5qC3E',
						w : 17,
						h : 10,
						size : 85,
					),
					$client->photoCachedSize(
						type : 'ziL9kr5psOj2ShVT',
						w : 32,
						h : 3,
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoStrippedSize(
						type : 'awUZ3YKEoufT1cjC',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoSizeProgressive(
						type : 'YSTq9RIPLWV8MC3b',
						w : 73,
						h : 4,
						sizes : array(69),
					),
					$client->photoPathSize(
						type : 'lEWrxhbZ42fazVij',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
				),
				thumb_dc_id : 34,
				thumb_version : 45,
				thumb_document_id : 7405750921246738761,
				count : 21,
				hash : 0,
			),
		),
	),
);
```