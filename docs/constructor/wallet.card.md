# wallet.card

**Layer** : 237

```tl
wallet.card#8ed043b1 flags:# stickers:flags.0?Vector<wallet.CardSticker> bg_nft_item:flags.1?wallet.NftItem address:string balance:long = wallet.Card;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **stickers** | [`flags.0?Vector<wallet.CardSticker>`](type/wallet.CardSticker) | NOTHING |
| **bg_nft_item** | [`flags.1?wallet.NftItem`](type/wallet.NftItem) | NOTHING |
| <mark>address</mark> | [`string`](type/string) | NOTHING |
| <mark>balance</mark> | [`long`](type/long) | NOTHING |

---

## Type

[wallet.Card](type/wallet.Card)

---

## Example

```php
$walletCard = $client->wallet->card(
	stickers : array(
		$client->wallet->cardSticker(
			coordinates : $client->mediaAreaCoordinates(
				x : -1392307.2568359375,
				y : -443360.5380859375,
				w : -1372788.9638671875,
				h : -970553.4248046875,
				rotation : -1757050.1484375,
				radius : -870142.5966796875,
			),
			nft : $client->wallet->nftItem(
				collection_address : '6CUAPrvVeMHsaZOW',
				address : 'eph8ImMgDOq2rNWB',
				owner_address : 'uHd3F8xyZBXlk2Mw',
				index : 'xUkeXwhjcZlDL85M',
				name : 'R7ukhlEiFs21MxJv',
				description : 'FvPN3D8eQJomGi2l',
				image : $client->webDocument(
					url : 'https://docs.liveproto.dev',
					access_hash : -8544423645689327149,
					size : 13,
					mime_type : 'p3aGJoxSCZRDBMzj',
					attributes : array(
						$client->documentAttributeImageSize(...),
						$client->documentAttributeAnimated(...),
						$client->documentAttributeSticker(...),
						$client->documentAttributeVideo(...),
						$client->documentAttributeAudio(...),
						$client->documentAttributeFilename(...),
						$client->documentAttributeHasStickers(...),
						$client->documentAttributeCustomEmoji(...),
					),
				),
				image_small : $client->webDocument(
					url : 'https://docs.liveproto.dev',
					access_hash : 3643520565953238856,
					size : 29,
					mime_type : 'zQyeGq6FMXf4bk0W',
					attributes : array(
						$client->documentAttributeImageSize(...),
						$client->documentAttributeAnimated(...),
						$client->documentAttributeSticker(...),
						$client->documentAttributeVideo(...),
						$client->documentAttributeAudio(...),
						$client->documentAttributeFilename(...),
						$client->documentAttributeHasStickers(...),
						$client->documentAttributeCustomEmoji(...),
					),
				),
				content_url : $client->webDocument(
					url : 'https://docs.liveproto.dev',
					access_hash : -6241920664306081999,
					size : 14,
					mime_type : '264fetVGhjZ1TKID',
					attributes : array(
						$client->documentAttributeImageSize(...),
						$client->documentAttributeAnimated(...),
						$client->documentAttributeSticker(...),
						$client->documentAttributeVideo(...),
						$client->documentAttributeAudio(...),
						$client->documentAttributeFilename(...),
						$client->documentAttributeHasStickers(...),
						$client->documentAttributeCustomEmoji(...),
					),
				),
				lottie : $client->webDocument(
					url : 'https://docs.liveproto.dev',
					access_hash : 179609990828399095,
					size : 33,
					mime_type : '5Sj4Op27fHGMdPeb',
					attributes : array(
						$client->documentAttributeImageSize(...),
						$client->documentAttributeAnimated(...),
						$client->documentAttributeSticker(...),
						$client->documentAttributeVideo(...),
						$client->documentAttributeAudio(...),
						$client->documentAttributeFilename(...),
						$client->documentAttributeHasStickers(...),
						$client->documentAttributeCustomEmoji(...),
					),
				),
				attributes : array(
					$client->wallet->nftAttribute(
						trait_type : 'BEuWjmxYt8SR3Qyk',
						value : 'fSrj64mN95MLUWeV',
					),
				),
				extra : $client->dataJSON(
					data : 'g27r3UeIbfGk5Xvw',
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
					id : 9202367892736929132,
					sticker : $client->documentEmpty(...),
					stars : 2526736624650887840,
					availability_remains : 45,
					availability_total : 28,
					availability_resale : -2535222293082960668,
					convert_stars : -5100131863403975453,
					first_sale_date : 27,
					last_sale_date : 29,
					upgrade_stars : -4610473796518936683,
					resell_min_stars : 7079839923804839069,
					title : 'laIAOspC20VfykbK',
					released_by : $client->peerUser(...),
					per_user_total : 75,
					per_user_remains : 9,
					locked_until_date : 74,
					auction_slug : 'K1hZFdCwiBRuJH0D',
					gifts_per_round : 83,
					auction_start_date : 97,
					upgrade_variants : 91,
					background : $client->starGiftBackground(...),
				),
			),
		),
	),
	bg_nft_item : $client->wallet->nftItem(
		collection_address : 'dXHj0riS8uyfTLUJ',
		address : 'M23yXg8aKJ1woxsR',
		owner_address : '6yYKpcGLQtqnOP42',
		index : 'MBmtlzK1Jaj2U9PC',
		name : 'SgFsfUIKRxz4eClp',
		description : 'oUOdqAK42gn6Lr89',
		image : $client->webDocument(
			url : 'https://docs.liveproto.dev',
			access_hash : 3917822006340834844,
			size : 41,
			mime_type : 'y546dvc1wFKYjP2m',
			attributes : array(
				$client->documentAttributeImageSize(
					w : 10,
					h : 70,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'TLrVAofqYn5wpab7',
					stickerset : $client->inputStickerSetEmpty(...),
					mask_coords : $client->maskCoords(...),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : 1604249.05078125,
					w : 79,
					h : 93,
					preload_prefix_size : 50,
					video_start_ts : -1531861.33203125,
					video_codec : 'sLhT1CMjX3e0IAiD',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 24,
					title : 'V9E5fIYJNUgBexjD',
					performer : 'xivnkMwRb8a1Q2UV',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'DtLqvn2YAXFTjUpi',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : '0XoYR2LQyNlqvHME',
					stickerset : $client->inputStickerSetEmpty(...),
				),
			),
		),
		image_small : $client->webDocument(
			url : 'https://docs.liveproto.dev',
			access_hash : -6256363809664669180,
			size : 66,
			mime_type : 'GWZOz7QfeT3SlbV6',
			attributes : array(
				$client->documentAttributeImageSize(
					w : 5,
					h : 48,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'VdbUCKanWLwjMRck',
					stickerset : $client->inputStickerSetEmpty(...),
					mask_coords : $client->maskCoords(...),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : -346110.3125,
					w : 25,
					h : 89,
					preload_prefix_size : 12,
					video_start_ts : 670525.3115234375,
					video_codec : 'hcw3MbdpSWlm8G92',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 31,
					title : 'PbykLzjCQYIamwET',
					performer : 'PhrSvQ25aRebUdwC',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'KGe0f3xtFzqAhaIS',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'AnmjIoN8F0HS3VOk',
					stickerset : $client->inputStickerSetEmpty(...),
				),
			),
		),
		content_url : $client->webDocument(
			url : 'https://docs.liveproto.dev',
			access_hash : -651403446000070621,
			size : 18,
			mime_type : 'rQvuOk98gXmHfzwy',
			attributes : array(
				$client->documentAttributeImageSize(
					w : 68,
					h : 28,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'HAqeUrd87lkfzVQC',
					stickerset : $client->inputStickerSetEmpty(...),
					mask_coords : $client->maskCoords(...),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : 777571.1943359375,
					w : 87,
					h : 19,
					preload_prefix_size : 35,
					video_start_ts : -691480.7099609375,
					video_codec : 'Ou10ecNAqgvIhRPS',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 76,
					title : 'zkMpIdOXoQTsHbjD',
					performer : 'RTAMD1vYd6JFPBQj',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'QD3Gqbvjn8EgkKy6',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'OCYFm7Zgh1nE6VjB',
					stickerset : $client->inputStickerSetEmpty(...),
				),
			),
		),
		lottie : $client->webDocument(
			url : 'https://docs.liveproto.dev',
			access_hash : 3986420991936287646,
			size : 56,
			mime_type : 'agH8bGf51i7sFlUc',
			attributes : array(
				$client->documentAttributeImageSize(
					w : 17,
					h : 9,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'l0C4Kc7rEvgDejd9',
					stickerset : $client->inputStickerSetEmpty(...),
					mask_coords : $client->maskCoords(...),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : 1568506.71484375,
					w : 66,
					h : 87,
					preload_prefix_size : 26,
					video_start_ts : -31716.1435546875,
					video_codec : 'U8RYklj1fCH4Ks6I',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 79,
					title : 'QAXGsu7ULMOP64pd',
					performer : 'mqavMIkVptd7wL0u',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'DVbxUHpgS4Zkwz2K',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'nzRaMBPhLKDlC10f',
					stickerset : $client->inputStickerSetEmpty(...),
				),
			),
		),
		attributes : array(
			$client->wallet->nftAttribute(
				trait_type : 'bX1edNjyaJDxqmpn',
				value : 'z8fKm2Op0E5utSQJ',
			),
		),
		extra : $client->dataJSON(
			data : 'UyJwOcfT20P1bnrk',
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
			id : -6561884394404371052,
			sticker : $client->documentEmpty(
				id : -7890141589752748488,
			),
			stars : 1247898216550992885,
			availability_remains : 69,
			availability_total : 9,
			availability_resale : -8542565326604322251,
			convert_stars : 5023280206232229421,
			first_sale_date : 25,
			last_sale_date : 26,
			upgrade_stars : 4725320266838635316,
			resell_min_stars : -2048775308728631025,
			title : 'N1AesvkqzBLjSoft',
			released_by : $client->peerUser(
				user_id : 4240953462664152922,
			),
			per_user_total : 53,
			per_user_remains : 32,
			locked_until_date : 65,
			auction_slug : 'wefMvHAaESrYokJD',
			gifts_per_round : 68,
			auction_start_date : 77,
			upgrade_variants : 78,
			background : $client->starGiftBackground(
				center_color : 76,
				edge_color : 3,
				text_color : 99,
			),
		),
	),
	address : 'uMmiZIkc7y5vEsjA',
	balance : 6403599163577456470,
);
```