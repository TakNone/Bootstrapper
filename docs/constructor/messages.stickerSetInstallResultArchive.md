# messages.stickerSetInstallResultArchive

**Description** : *The stickerset was installed, but since there are too many stickersets some were archived*

**Layer** : 237

```tl
messages.stickerSetInstallResultArchive#35e410a8 sets:Vector<StickerSetCovered> = messages.StickerSetInstallResult;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>sets</mark> | [`Vector<StickerSetCovered>`](type/StickerSetCovered) | Archived stickersets |

---

## Type

[messages.StickerSetInstallResult](type/messages.StickerSetInstallResult)

---

## Example

```php
$messagesStickerSetInstallResult = $client->messages->stickerSetInstallResultArchive(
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
				installed_date : 30,
				id : -6694835010826113682,
				access_hash : 2568668162810101422,
				title : 'fbVLdhvs8yA2qaFg',
				short_name : '1jLQxpevZI49gG2S',
				thumbs : array(
					$client->photoSizeEmpty(
						type : 'veL2HzMSmrIuloUt',
					),
					$client->photoSize(
						type : 'UmGZK2hX3WEIBkrF',
						w : 99,
						h : 0,
						size : 39,
					),
					$client->photoCachedSize(
						type : '1Ws7VIkZ9RHyvnK2',
						w : 31,
						h : 98,
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoStrippedSize(
						type : 'pFkOIhL70VqijEvS',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoSizeProgressive(
						type : '1ARnhMfvYeigOlI4',
						w : 64,
						h : 35,
						sizes : array(27),
					),
					$client->photoPathSize(
						type : 'Kns3r8mzCVBlgkxv',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
				),
				thumb_dc_id : 48,
				thumb_version : 64,
				thumb_document_id : -5186591550246739472,
				count : 99,
				hash : 0,
			),
			cover : $client->documentEmpty(
				id : 6947107150745192249,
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
				installed_date : 40,
				id : 4078833012656776673,
				access_hash : 4676098651521050256,
				title : 'v85ztYG1DI7u0ABV',
				short_name : '8Cy5xurGq3kMphiS',
				thumbs : array(
					$client->photoSizeEmpty(
						type : 'qZmJvuYhSEFW57wb',
					),
					$client->photoSize(
						type : '6H2QpeBLsFoDXi3r',
						w : 25,
						h : 5,
						size : 11,
					),
					$client->photoCachedSize(
						type : 'rk6EK4GQ10psznoA',
						w : 48,
						h : 66,
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoStrippedSize(
						type : 'rsgL1O3QqhUWtB7w',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoSizeProgressive(
						type : 'OzYJbqtGZgkFD1d4',
						w : 3,
						h : 50,
						sizes : array(79),
					),
					$client->photoPathSize(
						type : 'Tx8SMj0amIF9pq2g',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
				),
				thumb_dc_id : 27,
				thumb_version : 36,
				thumb_document_id : 7757396155936317310,
				count : 50,
				hash : 0,
			),
			covers : array(
				$client->documentEmpty(
					id : 8203812033414239207,
				),
				$client->document(
					id : 1101341827912023607,
					access_hash : 1539833183979977463,
					file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					date : 70,
					mime_type : 'bqT8SWZ162kuAMEf',
					size : 5698533693248596572,
					thumbs : array(
						$client->photoSizeEmpty(
							type : 'vHzIS9YM3nAid6ug',
						),
						$client->photoSize(
							type : 't8zduy34jnR6rF0g',
							w : 69,
							h : 81,
							size : 36,
						),
						$client->photoCachedSize(
							type : 'g5uo6hJmy9YjQ7La',
							w : 86,
							h : 50,
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->photoStrippedSize(
							type : '5nNUKBGpSymvbH1z',
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->photoSizeProgressive(
							type : 'hTtASaR38eIuc7NK',
							w : 94,
							h : 14,
							sizes : array(35),
						),
						$client->photoPathSize(
							type : '4icZYdxtf9meqJpz',
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
					),
					video_thumbs : array(
						$client->videoSize(
							type : 'HF1h3xctGQAqOoXC',
							w : 16,
							h : 15,
							size : 41,
							video_start_ts : 1595696.1962890625,
						),
						$client->videoSizeEmojiMarkup(
							emoji_id : 7452042523319648601,
							background_colors : array(81),
						),
						$client->videoSizeStickerMarkup(
							stickerset : $client->inputStickerSetEmpty(...),
							sticker_id : -884951792376502552,
							background_colors : array(19),
						),
					),
					dc_id : 98,
					attributes : array(
						$client->documentAttributeImageSize(
							w : 50,
							h : 92,
						),
						$client->documentAttributeAnimated(),
						$client->documentAttributeSticker(
							mask : true,
							alt : 'lnLWiRHtVFeA3xPv',
							stickerset : $client->inputStickerSetEmpty(...),
							mask_coords : $client->maskCoords(...),
						),
						$client->documentAttributeVideo(
							round_message : true,
							supports_streaming : true,
							nosound : true,
							duration : -1134002.255859375,
							w : 29,
							h : 70,
							preload_prefix_size : 90,
							video_start_ts : -729508.2119140625,
							video_codec : 'rWUFhAmIlTz1PNcX',
						),
						$client->documentAttributeAudio(
							voice : true,
							duration : 54,
							title : 'tV143bgH5FfWCXA7',
							performer : '5s6H8fVwtdDu34vQ',
							waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->documentAttributeFilename(
							file_name : 'eVvqPBQosYGxNIRK',
						),
						$client->documentAttributeHasStickers(),
						$client->documentAttributeCustomEmoji(
							free : true,
							text_color : true,
							alt : 'BAeYGa8VdS1wNJWH',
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
				installed_date : 20,
				id : 6160748288723626354,
				access_hash : 7547422619366077373,
				title : 'RNkEBH2olbKn75CV',
				short_name : 'o3eIrYO0V9Glja4s',
				thumbs : array(
					$client->photoSizeEmpty(
						type : '4AW2Uf1hEmjgT90B',
					),
					$client->photoSize(
						type : '0OLwsc2I6pKhZUTk',
						w : 13,
						h : 15,
						size : 22,
					),
					$client->photoCachedSize(
						type : 'VjyQWKktZzSBY5v8',
						w : 74,
						h : 0,
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoStrippedSize(
						type : 'CTBjzsJnkAYbSrfe',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoSizeProgressive(
						type : 'dOineExZ0qpjtMBL',
						w : 38,
						h : 75,
						sizes : array(15),
					),
					$client->photoPathSize(
						type : 'uDXRSqCcP5y92wGL',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
				),
				thumb_dc_id : 41,
				thumb_version : 78,
				thumb_document_id : 5545963550095599089,
				count : 86,
				hash : 0,
			),
			packs : array(
				$client->stickerPack(
					emoticon : 'FzLXjDMvmnJkoASN',
					documents : array(2128439888376716808),
				),
			),
			keywords : array(
				$client->stickerKeyword(
					document_id : 9193282515469715474,
					keyword : array('VrLpA8xqj6547iE9'),
				),
			),
			documents : array(
				$client->documentEmpty(
					id : -4723857507826801566,
				),
				$client->document(
					id : -5432495391314298334,
					access_hash : 3646219212094095893,
					file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					date : 81,
					mime_type : 'npK3OUAMag5kbXDN',
					size : -4040064796022445897,
					thumbs : array(
						$client->photoSizeEmpty(
							type : 'fLm7d6vpO12XIrPB',
						),
						$client->photoSize(
							type : 'eXfQS57hB416igN9',
							w : 98,
							h : 69,
							size : 4,
						),
						$client->photoCachedSize(
							type : 'TCLwle9N4UOcasb3',
							w : 23,
							h : 64,
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->photoStrippedSize(
							type : 'ID2pCzREOjyVT5St',
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->photoSizeProgressive(
							type : 'LBJX8S9hj5cPdWIq',
							w : 16,
							h : 33,
							sizes : array(66),
						),
						$client->photoPathSize(
							type : 'J4Zu6LTiBa8WlDPy',
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
					),
					video_thumbs : array(
						$client->videoSize(
							type : 'letC64VuBXFxYriN',
							w : 7,
							h : 4,
							size : 14,
							video_start_ts : -1864627.041015625,
						),
						$client->videoSizeEmojiMarkup(
							emoji_id : -1221108448399596705,
							background_colors : array(50),
						),
						$client->videoSizeStickerMarkup(
							stickerset : $client->inputStickerSetEmpty(...),
							sticker_id : 4578126585897394231,
							background_colors : array(51),
						),
					),
					dc_id : 32,
					attributes : array(
						$client->documentAttributeImageSize(
							w : 99,
							h : 70,
						),
						$client->documentAttributeAnimated(),
						$client->documentAttributeSticker(
							mask : true,
							alt : 'ZTvV1ek0p8caEAFD',
							stickerset : $client->inputStickerSetEmpty(...),
							mask_coords : $client->maskCoords(...),
						),
						$client->documentAttributeVideo(
							round_message : true,
							supports_streaming : true,
							nosound : true,
							duration : 1749393.9912109375,
							w : 34,
							h : 97,
							preload_prefix_size : 31,
							video_start_ts : -1182554.8154296875,
							video_codec : 'unvJL5iSNM0sTre4',
						),
						$client->documentAttributeAudio(
							voice : true,
							duration : 16,
							title : 'yO3TVPh59cDJtELe',
							performer : 'EWD47Kho3BpcaMJx',
							waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->documentAttributeFilename(
							file_name : 'H39wFpibvKLgWMNo',
						),
						$client->documentAttributeHasStickers(),
						$client->documentAttributeCustomEmoji(
							free : true,
							text_color : true,
							alt : 'vN2GPjULiHruVf4K',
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
				installed_date : 97,
				id : 2715665744548685880,
				access_hash : 4701876942765074082,
				title : 'FnaNW5GKzurfjP7y',
				short_name : 'l3IE9RJDmtUaSyBM',
				thumbs : array(
					$client->photoSizeEmpty(
						type : 'GuztXsy20Eb6fcV8',
					),
					$client->photoSize(
						type : 'FVs5IyH3r2RmuJ1p',
						w : 0,
						h : 79,
						size : 40,
					),
					$client->photoCachedSize(
						type : 'RAK4rOZn6JxsBg0p',
						w : 59,
						h : 90,
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoStrippedSize(
						type : '3OIxu2jfKbR9tHdl',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoSizeProgressive(
						type : 'qpU4Z28vxXiFTkSN',
						w : 19,
						h : 6,
						sizes : array(6),
					),
					$client->photoPathSize(
						type : 'eh1fn9cYdmNTOWzI',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
				),
				thumb_dc_id : 91,
				thumb_version : 76,
				thumb_document_id : -4069154745744076714,
				count : 88,
				hash : 0,
			),
		),
	),
);
```