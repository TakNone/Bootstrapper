# walletTransaction

**Layer** : 237

```tl
walletTransaction#952dc143 flags:# incoming:flags.0?true gasless:flags.1?true failed:flags.2?true key_change:flags.5?true comment_encrypted:flags.6?true suspected_spam:flags.8?true id:string amount:long fee:long date:int peer:WalletTransactionPeer comment:flags.3?string tx_hash:flags.4?string nft:flags.7?wallet.NftItem = WalletTransaction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **incoming** | [`flags.0?true`](type/true) | NOTHING |
| **gasless** | [`flags.1?true`](type/true) | NOTHING |
| **failed** | [`flags.2?true`](type/true) | NOTHING |
| **key_change** | [`flags.5?true`](type/true) | NOTHING |
| **comment_encrypted** | [`flags.6?true`](type/true) | NOTHING |
| **suspected_spam** | [`flags.8?true`](type/true) | NOTHING |
| <mark>id</mark> | [`string`](type/string) | NOTHING |
| <mark>amount</mark> | [`long`](type/long) | NOTHING |
| <mark>fee</mark> | [`long`](type/long) | NOTHING |
| <mark>date</mark> | [`int`](type/int) | NOTHING |
| <mark>peer</mark> | [`WalletTransactionPeer`](type/WalletTransactionPeer) | NOTHING |
| **comment** | [`flags.3?string`](type/string) | NOTHING |
| **tx_hash** | [`flags.4?string`](type/string) | NOTHING |
| **nft** | [`flags.7?wallet.NftItem`](type/wallet.NftItem) | NOTHING |

---

## Type

[WalletTransaction](type/WalletTransaction)

---

## Example

```php
$walletTransaction = $client->walletTransaction(
	incoming : true,
	gasless : true,
	failed : true,
	key_change : true,
	comment_encrypted : true,
	suspected_spam : true,
	id : 'zoOPkq3b5pLHGNJZ',
	amount : -191779910053810553,
	fee : 1364276648090744110,
	date : 13,
	peer : $client->walletTransactionPeerUser(
		user_id : -5095117755230598315,
		address : 'C8YTAFkfHGNXp9iv',
		domain : 'cQI5hKrunFHSG1zx',
	),
	comment : '2wuKoaTjHMDbAUev',
	tx_hash : 'yosc1Y3ZpBVwtrqC',
	nft : $client->wallet->nftItem(
		collection_address : 'R7uCsUroWDw5LqPV',
		address : 'fcYbwRl09XDTCvyB',
		owner_address : 'k2QFtHlARSn8mxNb',
		index : 'F6fZsUia7AxRpvJC',
		name : 'k8o6PKMTulO1yZBw',
		description : 'HyJXgehKpfOmN4t9',
		image : $client->webDocument(
			url : 'https://docs.liveproto.dev',
			access_hash : 4814435390537392078,
			size : 15,
			mime_type : 'czr5kw7WtsIRxS1e',
			attributes : array(
				$client->documentAttributeImageSize(
					w : 40,
					h : 30,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'qzCymijE65cXHFxY',
					stickerset : $client->inputStickerSetEmpty(...),
					mask_coords : $client->maskCoords(...),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : 1653971.9482421875,
					w : 8,
					h : 52,
					preload_prefix_size : 98,
					video_start_ts : -1722915.943359375,
					video_codec : '1vEHRWhCVG5NIZ4s',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 45,
					title : 'lNwOtzGVCYoSLb42',
					performer : 'NAEFJ42SoHMcR0rI',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'Ly9NUQwHRAGizKF4',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'mNfJFWxXZbPKtLps',
					stickerset : $client->inputStickerSetEmpty(...),
				),
			),
		),
		image_small : $client->webDocument(
			url : 'https://docs.liveproto.dev',
			access_hash : -7648719414259293865,
			size : 44,
			mime_type : '3LucQNvKHs9bGW8x',
			attributes : array(
				$client->documentAttributeImageSize(
					w : 31,
					h : 33,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'LWPIxS6DTlv71sNc',
					stickerset : $client->inputStickerSetEmpty(...),
					mask_coords : $client->maskCoords(...),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : 282272.76171875,
					w : 84,
					h : 7,
					preload_prefix_size : 96,
					video_start_ts : 1419604.126953125,
					video_codec : '1Tb7nHvyOehR4arG',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 71,
					title : 'duQKfh6Hk7IPeO4m',
					performer : 'CIu6UwXGKlM5SgJv',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'SrzMWBQwcji93aNU',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : '3fB1AaYGEqoQJ2kH',
					stickerset : $client->inputStickerSetEmpty(...),
				),
			),
		),
		content_url : $client->webDocument(
			url : 'https://docs.liveproto.dev',
			access_hash : 1847785665547220851,
			size : 94,
			mime_type : '4TSbGKJLY9Ra2ocD',
			attributes : array(
				$client->documentAttributeImageSize(
					w : 62,
					h : 31,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'NMrotjK7eAvGm0d2',
					stickerset : $client->inputStickerSetEmpty(...),
					mask_coords : $client->maskCoords(...),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : -1269851.390625,
					w : 87,
					h : 83,
					preload_prefix_size : 74,
					video_start_ts : -1882336.5732421875,
					video_codec : 'ljT7Io9Fn8Y1R4G5',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 66,
					title : '5uGDi8bxlLPjEozW',
					performer : '2JyBxzsH6eblOu5t',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'NYigVSrc8dR3stv6',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'ozCpiLWHdlRy1D83',
					stickerset : $client->inputStickerSetEmpty(...),
				),
			),
		),
		lottie : $client->webDocument(
			url : 'https://docs.liveproto.dev',
			access_hash : 4522396808559404767,
			size : 15,
			mime_type : 'WKmqBf5a17hTJr9Y',
			attributes : array(
				$client->documentAttributeImageSize(
					w : 1,
					h : 28,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'bjACzJhT2U4oiFc7',
					stickerset : $client->inputStickerSetEmpty(...),
					mask_coords : $client->maskCoords(...),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : -518689.294921875,
					w : 85,
					h : 7,
					preload_prefix_size : 76,
					video_start_ts : -1592095.0341796875,
					video_codec : 'l7wv9SRhVk2OAqPC',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 1,
					title : 'H03tsvQRGI9bXANJ',
					performer : 'tajIc3YmG2WMz8wL',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'dVCLbENsKBQPazJc',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'Z1CSyxqAvF6mB0bw',
					stickerset : $client->inputStickerSetEmpty(...),
				),
			),
		),
		attributes : array(
			$client->wallet->nftAttribute(
				trait_type : 'RpLKfklIJ3WgAwo7',
				value : 'cuxaMPFCLkw10RX7',
			),
		),
		extra : $client->dataJSON(
			data : '7B2SF0opLa4tZKeV',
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
			id : 1160866832369617201,
			sticker : $client->documentEmpty(
				id : -8256035854919337032,
			),
			stars : -5056743146043109355,
			availability_remains : 41,
			availability_total : 93,
			availability_resale : -8026196615596372929,
			convert_stars : 8625194461193438452,
			first_sale_date : 26,
			last_sale_date : 41,
			upgrade_stars : 6434478143378302210,
			resell_min_stars : 1333583512130651019,
			title : 'mni9GgjPLDap2u4H',
			released_by : $client->peerUser(
				user_id : 7384203231175474598,
			),
			per_user_total : 90,
			per_user_remains : 11,
			locked_until_date : 13,
			auction_slug : 'YnUB5yRglcIGMz28',
			gifts_per_round : 1,
			auction_start_date : 39,
			upgrade_variants : 20,
			background : $client->starGiftBackground(
				center_color : 31,
				edge_color : 47,
				text_color : 81,
			),
		),
	),
);
```