# wallet.nftItems

**Layer** : 237

```tl
wallet.nftItems#794d486f flags:# items:Vector<wallet.NftItem> next_offset:flags.0?string = wallet.NftItems;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>items</mark> | [`Vector<wallet.NftItem>`](type/wallet.NftItem) | NOTHING |
| **next_offset** | [`flags.0?string`](type/string) | NOTHING |

---

## Type

[wallet.NftItems](type/wallet.NftItems)

---

## Example

```php
$walletNftItems = $client->wallet->nftItems(
	items : array(
		$client->wallet->nftItem(
			collection_address : 'qvdXT46u8oneiVF7',
			address : 'ic1YuGHLVIF32DzZ',
			owner_address : 'fGsVmKXZdrWoLEwa',
			index : 'mwMi5QyXPq86GsdD',
			name : 'RqGulKX4zHD936ep',
			description : 'ZlcmqybYHaTXetOI',
			image : $client->webDocument(
				url : 'https://docs.liveproto.dev',
				access_hash : -5407347895615693852,
				size : 16,
				mime_type : 'tVJskm6bwTYn0xrK',
				attributes : array(
					$client->documentAttributeImageSize(
						w : 39,
						h : 32,
					),
					$client->documentAttributeAnimated(),
					$client->documentAttributeSticker(
						mask : true,
						alt : 'yeI0tpkF59S2Olog',
						stickerset : $client->inputStickerSetEmpty(...),
						mask_coords : $client->maskCoords(...),
					),
					$client->documentAttributeVideo(
						round_message : true,
						supports_streaming : true,
						nosound : true,
						duration : -605780.4931640625,
						w : 35,
						h : 52,
						preload_prefix_size : 56,
						video_start_ts : 1149670.154296875,
						video_codec : 'N2SfWE0OUcJjz7CB',
					),
					$client->documentAttributeAudio(
						voice : true,
						duration : 65,
						title : 'WGLa58YKIqTdpJH9',
						performer : 'zQ96lo4efHJXhmtC',
						waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->documentAttributeFilename(
						file_name : 'jpxt7UdCYgzm8Vvh',
					),
					$client->documentAttributeHasStickers(),
					$client->documentAttributeCustomEmoji(
						free : true,
						text_color : true,
						alt : 'cYwMPUIR7tVuX2zQ',
						stickerset : $client->inputStickerSetEmpty(...),
					),
				),
			),
			image_small : $client->webDocument(
				url : 'https://docs.liveproto.dev',
				access_hash : 8688201615788048127,
				size : 40,
				mime_type : 'rfmMjpS2IO7VyWdi',
				attributes : array(
					$client->documentAttributeImageSize(
						w : 52,
						h : 93,
					),
					$client->documentAttributeAnimated(),
					$client->documentAttributeSticker(
						mask : true,
						alt : 'rHnF7Wf9zEsB5hDU',
						stickerset : $client->inputStickerSetEmpty(...),
						mask_coords : $client->maskCoords(...),
					),
					$client->documentAttributeVideo(
						round_message : true,
						supports_streaming : true,
						nosound : true,
						duration : -1946103.4091796875,
						w : 31,
						h : 9,
						preload_prefix_size : 42,
						video_start_ts : 998284.2109375,
						video_codec : 'lsSYE0tzbNyBoq9g',
					),
					$client->documentAttributeAudio(
						voice : true,
						duration : 30,
						title : '6DYMNbVuJkWnCPXz',
						performer : '6ej1RtVNvzA2S7pZ',
						waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->documentAttributeFilename(
						file_name : 'i7L1kO3cJoABDsTz',
					),
					$client->documentAttributeHasStickers(),
					$client->documentAttributeCustomEmoji(
						free : true,
						text_color : true,
						alt : 'WGZEyh2V5vBUctzq',
						stickerset : $client->inputStickerSetEmpty(...),
					),
				),
			),
			content_url : $client->webDocument(
				url : 'https://docs.liveproto.dev',
				access_hash : 8778157243185848454,
				size : 65,
				mime_type : 'kz6E9SoR04Zwpbmj',
				attributes : array(
					$client->documentAttributeImageSize(
						w : 84,
						h : 57,
					),
					$client->documentAttributeAnimated(),
					$client->documentAttributeSticker(
						mask : true,
						alt : 'kOtKF3MmEnoRd8zg',
						stickerset : $client->inputStickerSetEmpty(...),
						mask_coords : $client->maskCoords(...),
					),
					$client->documentAttributeVideo(
						round_message : true,
						supports_streaming : true,
						nosound : true,
						duration : -1218481.5986328125,
						w : 21,
						h : 72,
						preload_prefix_size : 17,
						video_start_ts : -245186.3056640625,
						video_codec : 'UrCKb6pIQ0sDF4yZ',
					),
					$client->documentAttributeAudio(
						voice : true,
						duration : 28,
						title : 'wMKl6aQFiNOyZJDY',
						performer : 'AbTPdKo4Lgc9JwtD',
						waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->documentAttributeFilename(
						file_name : 'Ppmoa6VgfICOM4Wt',
					),
					$client->documentAttributeHasStickers(),
					$client->documentAttributeCustomEmoji(
						free : true,
						text_color : true,
						alt : '9WR54qa1XEvlb3gf',
						stickerset : $client->inputStickerSetEmpty(...),
					),
				),
			),
			lottie : $client->webDocument(
				url : 'https://docs.liveproto.dev',
				access_hash : 6109016583262579964,
				size : 63,
				mime_type : '6Nw8mA2ceJCLIgXW',
				attributes : array(
					$client->documentAttributeImageSize(
						w : 88,
						h : 24,
					),
					$client->documentAttributeAnimated(),
					$client->documentAttributeSticker(
						mask : true,
						alt : 'NPirc2DLMTKq8fgB',
						stickerset : $client->inputStickerSetEmpty(...),
						mask_coords : $client->maskCoords(...),
					),
					$client->documentAttributeVideo(
						round_message : true,
						supports_streaming : true,
						nosound : true,
						duration : 1093573.3505859375,
						w : 89,
						h : 18,
						preload_prefix_size : 4,
						video_start_ts : -1301203.2626953125,
						video_codec : 'QWNmshHnXoYEZeiw',
					),
					$client->documentAttributeAudio(
						voice : true,
						duration : 14,
						title : 'gWcyVAKXGpH5P2iC',
						performer : 'NyIQSDJF80B3ZfdT',
						waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->documentAttributeFilename(
						file_name : 'sbgKej5qYMlm3GzT',
					),
					$client->documentAttributeHasStickers(),
					$client->documentAttributeCustomEmoji(
						free : true,
						text_color : true,
						alt : '7Lebujz2VysR9XqP',
						stickerset : $client->inputStickerSetEmpty(...),
					),
				),
			),
			attributes : array(
				$client->wallet->nftAttribute(
					trait_type : 'oMvhZiEGAwLDzWjp',
					value : 'oEGLwDmFbCMScVtU',
				),
			),
			extra : $client->dataJSON(
				data : '02En7S3OskNzJDYR',
			),
			gift : $client->starGift(
				limited : true,
				sold_out : true,
				birthday : true,
				require_premium : true,
				limited_per_user : true,
				peer_color_available : true,
				auction : true,
				new : true,
				id : -4093248693830014229,
				sticker : $client->documentEmpty(
					id : -3880770189601525151,
				),
				stars : -6238550663050779056,
				availability_remains : 37,
				availability_total : 37,
				availability_resale : -2686212747977920157,
				convert_stars : -2058999819113331546,
				first_sale_date : 28,
				last_sale_date : 94,
				upgrade_stars : -7501900851094130217,
				resell_min_stars : 7754333132179763065,
				title : '8m5AKcEvosTzDLup',
				released_by : $client->peerUser(
					user_id : -9208221275291016746,
				),
				per_user_total : 5,
				per_user_remains : 60,
				locked_until_date : 9,
				auction_slug : 'ndO0DzlMUtaryi32',
				gifts_per_round : 67,
				auction_start_date : 18,
				upgrade_variants : 57,
				background : $client->starGiftBackground(
					center_color : 88,
					edge_color : 22,
					text_color : 35,
				),
			),
		),
	),
	next_offset : 'PY9rfL6jgzuaZAiC',
);
```