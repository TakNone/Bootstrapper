# messages.featuredStickers

**Description** : *Featured stickersets*

**Layer** : 237

```tl
messages.featuredStickers#be382906 flags:# premium:flags.0?true hash:long count:int sets:Vector<StickerSetCovered> unread:Vector<long> = messages.FeaturedStickers;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **premium** | [`flags.0?true`](type/true) | Whether this is a premium stickerset |
| <mark>hash</mark> | [`long`](type/long) | Hash used for caching, for more info click here |
| <mark>count</mark> | [`int`](type/int) | Total number of featured stickers |
| <mark>sets</mark> | [`Vector<StickerSetCovered>`](type/StickerSetCovered) | Featured stickersets |
| <mark>unread</mark> | [`Vector<long>`](type/long) | IDs of new featured stickersets |

---

## Type

[messages.FeaturedStickers](type/messages.FeaturedStickers)

---

## Example

```php
$messagesFeaturedStickers = $client->messages->featuredStickers(
	premium : true,
	hash : 0,
	count : 75,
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
				installed_date : 61,
				id : -7112516959343143561,
				access_hash : -9101208462196351685,
				title : 'aTdnImOcoxGFMPQS',
				short_name : '0xjfIRDCl8A5qY1V',
				thumbs : array(
					$client->photoSizeEmpty(
						type : '937PGNEvnYj5Of0p',
					),
					$client->photoSize(
						type : 'UruRHX5n3GSbPsvc',
						w : 94,
						h : 25,
						size : 4,
					),
					$client->photoCachedSize(
						type : 'BZgnMDer9wVW7dHq',
						w : 6,
						h : 54,
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoStrippedSize(
						type : 'm0BO3zuLCWNpAq1S',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoSizeProgressive(
						type : 'nPv8gmKjSVTOEI7N',
						w : 16,
						h : 5,
						sizes : array(93),
					),
					$client->photoPathSize(
						type : 'Ma3Pr7vtmeQcsu5b',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
				),
				thumb_dc_id : 70,
				thumb_version : 88,
				thumb_document_id : 3100393924165082362,
				count : 58,
				hash : 0,
			),
			cover : $client->documentEmpty(
				id : -6943914899385512830,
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
				installed_date : 16,
				id : 8152223720436569075,
				access_hash : -6706343576608623915,
				title : 'WNeA7mj0uoigcRzF',
				short_name : 'es3kSyHFbYwji4Df',
				thumbs : array(
					$client->photoSizeEmpty(
						type : 'zcksZLCX8lUmn2bx',
					),
					$client->photoSize(
						type : 'eSih5WOaYNAbvmMy',
						w : 0,
						h : 67,
						size : 5,
					),
					$client->photoCachedSize(
						type : 'wIvmsWMilJpARPjc',
						w : 48,
						h : 44,
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoStrippedSize(
						type : 'spXNfznHu82GvlUb',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoSizeProgressive(
						type : 'ZEx4uCtK0bghJozM',
						w : 37,
						h : 52,
						sizes : array(13),
					),
					$client->photoPathSize(
						type : 'An3Pd4hmwH2VUJsf',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
				),
				thumb_dc_id : 72,
				thumb_version : 22,
				thumb_document_id : 849695340489440956,
				count : 1,
				hash : 0,
			),
			covers : array(
				$client->documentEmpty(
					id : 8206743330943752640,
				),
				$client->document(
					id : 1894065008344793329,
					access_hash : 6451958668381829896,
					file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					date : 78,
					mime_type : '8WI9Spdrkmcy570q',
					size : -6183785405794983364,
					thumbs : array(
						$client->photoSizeEmpty(
							type : 'P7NeSvxinB1mu9Vb',
						),
						$client->photoSize(
							type : 'dIMskxNW6XGF0TSc',
							w : 44,
							h : 67,
							size : 96,
						),
						$client->photoCachedSize(
							type : 'bTMRZheLaxlEwNFy',
							w : 87,
							h : 23,
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->photoStrippedSize(
							type : 'dgPZOXJeymlWqxFz',
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->photoSizeProgressive(
							type : 'PdKovFSQrfT2piWG',
							w : 55,
							h : 54,
							sizes : array(72),
						),
						$client->photoPathSize(
							type : 'MTBxqvibn4Q8e7mN',
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
					),
					video_thumbs : array(
						$client->videoSize(
							type : '7qthTsdbOgGSEYVK',
							w : 90,
							h : 96,
							size : 42,
							video_start_ts : 566647.1025390625,
						),
						$client->videoSizeEmojiMarkup(
							emoji_id : -6514932371612580514,
							background_colors : array(35),
						),
						$client->videoSizeStickerMarkup(
							stickerset : $client->inputStickerSetEmpty(...),
							sticker_id : -5828045094106021444,
							background_colors : array(37),
						),
					),
					dc_id : 24,
					attributes : array(
						$client->documentAttributeImageSize(
							w : 93,
							h : 48,
						),
						$client->documentAttributeAnimated(),
						$client->documentAttributeSticker(
							mask : true,
							alt : 'xUHel5gqXdZhIaMT',
							stickerset : $client->inputStickerSetEmpty(...),
							mask_coords : $client->maskCoords(...),
						),
						$client->documentAttributeVideo(
							round_message : true,
							supports_streaming : true,
							nosound : true,
							duration : 1266859.4677734375,
							w : 91,
							h : 79,
							preload_prefix_size : 92,
							video_start_ts : -1517652.8837890625,
							video_codec : 'XhHFA0RkJiWOfUDL',
						),
						$client->documentAttributeAudio(
							voice : true,
							duration : 37,
							title : 'ZkDiTn6b5L7m3ejU',
							performer : 'HSX7AoFw81fqDaPv',
							waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->documentAttributeFilename(
							file_name : 'z5oqFvPRBKlTfdiI',
						),
						$client->documentAttributeHasStickers(),
						$client->documentAttributeCustomEmoji(
							free : true,
							text_color : true,
							alt : 'zV10rwoRILhOE7lf',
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
				installed_date : 18,
				id : -6459328200193332237,
				access_hash : -7425911751982780349,
				title : 'XLSaevHAkWPCOBQy',
				short_name : '6tTgV7hkAGe1En3x',
				thumbs : array(
					$client->photoSizeEmpty(
						type : 'oxPaNb2KqrTZkvLt',
					),
					$client->photoSize(
						type : 'efpC30OgEXHJ64ab',
						w : 89,
						h : 64,
						size : 74,
					),
					$client->photoCachedSize(
						type : 'bvRg4xl0uatZUDMw',
						w : 87,
						h : 9,
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoStrippedSize(
						type : 'GhHtNQk0853ePq14',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoSizeProgressive(
						type : 'cxCrJPw2Wej0tznu',
						w : 60,
						h : 94,
						sizes : array(50),
					),
					$client->photoPathSize(
						type : 'f5dxcJ4uF2RihwvY',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
				),
				thumb_dc_id : 95,
				thumb_version : 52,
				thumb_document_id : -4795841999864670854,
				count : 91,
				hash : 0,
			),
			packs : array(
				$client->stickerPack(
					emoticon : 'JMQR6xBogYvmGI9N',
					documents : array(8510608896331761495),
				),
			),
			keywords : array(
				$client->stickerKeyword(
					document_id : 5951964284010398690,
					keyword : array('B6KwoIUZk9cNMlD4'),
				),
			),
			documents : array(
				$client->documentEmpty(
					id : 6212209434252053748,
				),
				$client->document(
					id : -357532472905438281,
					access_hash : -4266883699153317142,
					file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					date : 56,
					mime_type : '1EXoyWOmUR9fLVJC',
					size : 5985395471493862795,
					thumbs : array(
						$client->photoSizeEmpty(
							type : 'uW4jSriAUbEgvwK2',
						),
						$client->photoSize(
							type : 'SpZ7nWxBIkjDR9db',
							w : 90,
							h : 78,
							size : 46,
						),
						$client->photoCachedSize(
							type : 'UIyeAYBRWd1XMVf6',
							w : 88,
							h : 63,
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->photoStrippedSize(
							type : 'xYVtmi0pSvwBFZM9',
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->photoSizeProgressive(
							type : 'mOK47ZkCVi3Jhg5w',
							w : 45,
							h : 77,
							sizes : array(9),
						),
						$client->photoPathSize(
							type : 'oim0IDJGd38tP5aZ',
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
					),
					video_thumbs : array(
						$client->videoSize(
							type : 'tbQLJfk1POn3Zcym',
							w : 55,
							h : 49,
							size : 43,
							video_start_ts : -42807.8017578125,
						),
						$client->videoSizeEmojiMarkup(
							emoji_id : 6562058560126520268,
							background_colors : array(82),
						),
						$client->videoSizeStickerMarkup(
							stickerset : $client->inputStickerSetEmpty(...),
							sticker_id : -5322828851853916580,
							background_colors : array(78),
						),
					),
					dc_id : 63,
					attributes : array(
						$client->documentAttributeImageSize(
							w : 19,
							h : 14,
						),
						$client->documentAttributeAnimated(),
						$client->documentAttributeSticker(
							mask : true,
							alt : 'TctBnXAkO9qu8wyp',
							stickerset : $client->inputStickerSetEmpty(...),
							mask_coords : $client->maskCoords(...),
						),
						$client->documentAttributeVideo(
							round_message : true,
							supports_streaming : true,
							nosound : true,
							duration : 519193.6103515625,
							w : 95,
							h : 89,
							preload_prefix_size : 26,
							video_start_ts : -19977.05859375,
							video_codec : 'clXJEAq5d3Mi1FZP',
						),
						$client->documentAttributeAudio(
							voice : true,
							duration : 0,
							title : 'cKzlGFEmdkRjBZUe',
							performer : 'IhUAlubGV7OoN4PC',
							waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->documentAttributeFilename(
							file_name : 'mqs7dZuwIRxvTUYz',
						),
						$client->documentAttributeHasStickers(),
						$client->documentAttributeCustomEmoji(
							free : true,
							text_color : true,
							alt : 'ZmneLbc6kIaKz3l4',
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
				installed_date : 78,
				id : 1654256099833726246,
				access_hash : 1493448011921950024,
				title : '5S8qgyKRCrjw3UlX',
				short_name : 'A9pP3kVdvNJFtMsy',
				thumbs : array(
					$client->photoSizeEmpty(
						type : 'qfi0L96V5g4zxScu',
					),
					$client->photoSize(
						type : 'BfEvrJZgW7pK9C23',
						w : 65,
						h : 48,
						size : 50,
					),
					$client->photoCachedSize(
						type : 'azVg0i9ZjAX4OGtW',
						w : 93,
						h : 19,
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoStrippedSize(
						type : 'Uu6c5Rle0vWZqCJP',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoSizeProgressive(
						type : '3zsS7PR5xQNgCnXr',
						w : 48,
						h : 32,
						sizes : array(32),
					),
					$client->photoPathSize(
						type : 'M50ltDmoeurLXdha',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
				),
				thumb_dc_id : 68,
				thumb_version : 44,
				thumb_document_id : -8564065631511072149,
				count : 28,
				hash : 0,
			),
		),
	),
	unread : array(-8374646485808699122),
);
```