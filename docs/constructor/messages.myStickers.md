# messages.myStickers

**Description** : *The list of stickersets owned by the current account &raquo;*

**Layer** : 237

```tl
messages.myStickers#faff629d count:int sets:Vector<StickerSetCovered> = messages.MyStickers;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>count</mark> | [`int`](type/int) | Total number of owned stickersets |
| <mark>sets</mark> | [`Vector<StickerSetCovered>`](type/StickerSetCovered) | Stickersets |

---

## Type

[messages.MyStickers](type/messages.MyStickers)

---

## Example

```php
$messagesMyStickers = $client->messages->myStickers(
	count : 0,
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
				installed_date : 28,
				id : 169079996355692206,
				access_hash : 8304808178991078291,
				title : 'Y5o86NeCcTpIZvlt',
				short_name : 'w45Hbio3Sv10RJPh',
				thumbs : array(
					$client->photoSizeEmpty(
						type : 'F0vD9tQXdWNZyLuP',
					),
					$client->photoSize(
						type : 'Xe4BmxVolFs6Wa7K',
						w : 10,
						h : 26,
						size : 75,
					),
					$client->photoCachedSize(
						type : 'V2L3TwWHhItQEeGF',
						w : 49,
						h : 71,
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoStrippedSize(
						type : 'FzC2EsJORcP4ngIT',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoSizeProgressive(
						type : 'yCxai0mrdXvAlKsU',
						w : 41,
						h : 32,
						sizes : array(43),
					),
					$client->photoPathSize(
						type : 'O4YxXKaMeqA2CNtT',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
				),
				thumb_dc_id : 93,
				thumb_version : 76,
				thumb_document_id : -6866414560140345723,
				count : 44,
				hash : 0,
			),
			cover : $client->documentEmpty(
				id : 3915545128670624081,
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
				installed_date : 66,
				id : 5205294542746886698,
				access_hash : 268882856630853668,
				title : 'yFx4hEdXHPjbtqmB',
				short_name : 'LqZ9lKRBJtsWX305',
				thumbs : array(
					$client->photoSizeEmpty(
						type : 'JaiP2hE8nHAFDGRp',
					),
					$client->photoSize(
						type : '1sGn0fPERXdYJZl9',
						w : 11,
						h : 64,
						size : 84,
					),
					$client->photoCachedSize(
						type : 'zOEC8QPD31jyVYsA',
						w : 83,
						h : 6,
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoStrippedSize(
						type : 'LX1zEICUYMiVuAlh',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoSizeProgressive(
						type : 'dOH9DUEnLTRJwvfF',
						w : 20,
						h : 94,
						sizes : array(21),
					),
					$client->photoPathSize(
						type : '0q6MKY3IezwX8Ndt',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
				),
				thumb_dc_id : 19,
				thumb_version : 68,
				thumb_document_id : 2567011699048160619,
				count : 6,
				hash : 0,
			),
			covers : array(
				$client->documentEmpty(
					id : -8977646102498999101,
				),
				$client->document(
					id : -3699209485730470620,
					access_hash : 1547952043587674942,
					file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					date : 53,
					mime_type : 'ezrt2VToyXdPkIRn',
					size : 2674640062226089637,
					thumbs : array(
						$client->photoSizeEmpty(
							type : 'YV7ktnTW5vdyG1Ex',
						),
						$client->photoSize(
							type : 'zOo9KCqua04bT3HR',
							w : 55,
							h : 92,
							size : 63,
						),
						$client->photoCachedSize(
							type : '7bqrNJxa5e0ouAkI',
							w : 61,
							h : 67,
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->photoStrippedSize(
							type : 'VGgfOhEW2ckyRo3J',
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->photoSizeProgressive(
							type : 'IUwzgFDxjKdasf3T',
							w : 60,
							h : 59,
							sizes : array(46),
						),
						$client->photoPathSize(
							type : 'wzUIABkQ5tuvLDRe',
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
					),
					video_thumbs : array(
						$client->videoSize(
							type : 'n8UgvaOCcrfDmIVl',
							w : 17,
							h : 61,
							size : 20,
							video_start_ts : -681849.490234375,
						),
						$client->videoSizeEmojiMarkup(
							emoji_id : 9200847191364804065,
							background_colors : array(72),
						),
						$client->videoSizeStickerMarkup(
							stickerset : $client->inputStickerSetEmpty(...),
							sticker_id : -3617367619874874924,
							background_colors : array(18),
						),
					),
					dc_id : 59,
					attributes : array(
						$client->documentAttributeImageSize(
							w : 91,
							h : 72,
						),
						$client->documentAttributeAnimated(),
						$client->documentAttributeSticker(
							mask : true,
							alt : 'fXMPlSeZa6Nxw7ov',
							stickerset : $client->inputStickerSetEmpty(...),
							mask_coords : $client->maskCoords(...),
						),
						$client->documentAttributeVideo(
							round_message : true,
							supports_streaming : true,
							nosound : true,
							duration : 1831526.0126953125,
							w : 58,
							h : 23,
							preload_prefix_size : 33,
							video_start_ts : -387146.6572265625,
							video_codec : 'uTqgORoPdFbAvyNk',
						),
						$client->documentAttributeAudio(
							voice : true,
							duration : 77,
							title : 'EhfV7wbaZ9vqUKcX',
							performer : 'v7zXwTHjnUs4VaMd',
							waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->documentAttributeFilename(
							file_name : 'biRP4lAk2HtEYWGD',
						),
						$client->documentAttributeHasStickers(),
						$client->documentAttributeCustomEmoji(
							free : true,
							text_color : true,
							alt : '5t4G1XQkd2RfnO9r',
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
				installed_date : 8,
				id : -6273209596293413593,
				access_hash : -4932573413675235175,
				title : 'm0pMQNhIWqaHxlwj',
				short_name : '5MqZtwyEbBR1OPYJ',
				thumbs : array(
					$client->photoSizeEmpty(
						type : '27pEngz0lCyUjQex',
					),
					$client->photoSize(
						type : 'zL87FbdmXhwnNUtj',
						w : 88,
						h : 64,
						size : 53,
					),
					$client->photoCachedSize(
						type : 'XnYzJLsP7BKGjvuZ',
						w : 73,
						h : 27,
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoStrippedSize(
						type : 'UfLIn0YQ3ECOTupN',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoSizeProgressive(
						type : 'hNetXKHu1370SAdI',
						w : 20,
						h : 8,
						sizes : array(68),
					),
					$client->photoPathSize(
						type : 'YqIJAhnWCpT2w8He',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
				),
				thumb_dc_id : 74,
				thumb_version : 35,
				thumb_document_id : 3265225859765164773,
				count : 67,
				hash : 0,
			),
			packs : array(
				$client->stickerPack(
					emoticon : 'hsHb5dqP62uQUfWn',
					documents : array(-3811820045890677362),
				),
			),
			keywords : array(
				$client->stickerKeyword(
					document_id : 5116662370761836640,
					keyword : array('sdVM9mvGg7zZuPqj'),
				),
			),
			documents : array(
				$client->documentEmpty(
					id : -1337988358665407454,
				),
				$client->document(
					id : 1451665029300160258,
					access_hash : -1893711846954259502,
					file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					date : 60,
					mime_type : 'c01xHu2eaOvXNhLQ',
					size : -2197604953985122178,
					thumbs : array(
						$client->photoSizeEmpty(
							type : 'KnJlkpgHMoyU4EQ6',
						),
						$client->photoSize(
							type : 'c1M2C6TtGWZ8E4sb',
							w : 5,
							h : 73,
							size : 15,
						),
						$client->photoCachedSize(
							type : 'PVlTA5x2KadI74DC',
							w : 53,
							h : 15,
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->photoStrippedSize(
							type : 'TZl952uRGIzANPhw',
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->photoSizeProgressive(
							type : 'VCYNLRfPycKT5otk',
							w : 58,
							h : 71,
							sizes : array(43),
						),
						$client->photoPathSize(
							type : 'UXH1BuYSn6hE0m4y',
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
					),
					video_thumbs : array(
						$client->videoSize(
							type : 'chnrSkTx1zebdNoi',
							w : 59,
							h : 35,
							size : 91,
							video_start_ts : -438821.6474609375,
						),
						$client->videoSizeEmojiMarkup(
							emoji_id : 813518062487525253,
							background_colors : array(70),
						),
						$client->videoSizeStickerMarkup(
							stickerset : $client->inputStickerSetEmpty(...),
							sticker_id : 967900505749386424,
							background_colors : array(81),
						),
					),
					dc_id : 68,
					attributes : array(
						$client->documentAttributeImageSize(
							w : 15,
							h : 53,
						),
						$client->documentAttributeAnimated(),
						$client->documentAttributeSticker(
							mask : true,
							alt : 'FjGukB7Eo3qdnlfM',
							stickerset : $client->inputStickerSetEmpty(...),
							mask_coords : $client->maskCoords(...),
						),
						$client->documentAttributeVideo(
							round_message : true,
							supports_streaming : true,
							nosound : true,
							duration : -1497631.3291015625,
							w : 44,
							h : 74,
							preload_prefix_size : 93,
							video_start_ts : -1358083.6953125,
							video_codec : 'Ep9fKSyXHosBwQm3',
						),
						$client->documentAttributeAudio(
							voice : true,
							duration : 46,
							title : 'fRe067QiFNThAKpm',
							performer : 'L3TDFsGRN4hMcl7V',
							waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->documentAttributeFilename(
							file_name : 'qszxGif76OQPXMeW',
						),
						$client->documentAttributeHasStickers(),
						$client->documentAttributeCustomEmoji(
							free : true,
							text_color : true,
							alt : 'Uz8o3JmAInxsk71c',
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
				installed_date : 82,
				id : 3591920158224040623,
				access_hash : 4899675784335042654,
				title : 'LfnOZSbICVWr301m',
				short_name : '8XZfPBLAq3Or9J1y',
				thumbs : array(
					$client->photoSizeEmpty(
						type : 'enC2RbUv9yW8GthY',
					),
					$client->photoSize(
						type : 'fE8QsjtRB3Y6eFcL',
						w : 19,
						h : 92,
						size : 12,
					),
					$client->photoCachedSize(
						type : 'QzIJfRyqGkAMto2r',
						w : 92,
						h : 31,
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoStrippedSize(
						type : 'EKnldmDZXoSxbUaT',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->photoSizeProgressive(
						type : 'SYQBelCsjInzmGFM',
						w : 9,
						h : 19,
						sizes : array(57),
					),
					$client->photoPathSize(
						type : 'WfOquNLPZaK60n37',
						bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
				),
				thumb_dc_id : 61,
				thumb_version : 32,
				thumb_document_id : -898725814620809898,
				count : 25,
				hash : 0,
			),
		),
	),
);
```