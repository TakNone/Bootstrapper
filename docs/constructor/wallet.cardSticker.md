# wallet.cardSticker

**Layer** : 237

```tl
wallet.cardSticker#f3010cba coordinates:MediaAreaCoordinates nft:wallet.NftItem = wallet.CardSticker;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>coordinates</mark> | [`MediaAreaCoordinates`](type/MediaAreaCoordinates) | NOTHING |
| <mark>nft</mark> | [`wallet.NftItem`](type/wallet.NftItem) | NOTHING |

---

## Type

[wallet.CardSticker](type/wallet.CardSticker)

---

## Example

```php
$walletCardSticker = $client->wallet->cardSticker(
	coordinates : $client->mediaAreaCoordinates(
		x : -1142226.8134765625,
		y : 1286544.37109375,
		w : 1680085.5244140625,
		h : -1271822.3505859375,
		rotation : -620391.82421875,
		radius : -525360.6142578125,
	),
	nft : $client->wallet->nftItem(
		collection_address : 'udIcEwXCyAKemk1M',
		address : 'SAyh5TrewOYmgFoN',
		owner_address : 'VXZi0BP2M1qdH7ma',
		index : 'LZ5kQgseDUPEoiSX',
		name : 'MwkZ7cXL1iVBPmID',
		description : 'lYsfCxXwES1raVJk',
		image : $client->webDocument(
			url : 'https://docs.liveproto.dev',
			access_hash : 913839412004627805,
			size : 85,
			mime_type : 'e1QijG87UYLWDNEP',
			attributes : array(
				$client->documentAttributeImageSize(
					w : 80,
					h : 94,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'EnUtgl8JWLkzyMw2',
					stickerset : $client->inputStickerSetEmpty(...),
					mask_coords : $client->maskCoords(...),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : 1915550.5986328125,
					w : 4,
					h : 23,
					preload_prefix_size : 76,
					video_start_ts : -644296.810546875,
					video_codec : 'HW0OXUoETYqFue4S',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 39,
					title : 'qSLEVbeFiWakjOXB',
					performer : 'p2i3kJHws5nW7YI8',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : '9O1tYoKQF6RrInya',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'SDmh1KTGJbFUAkQ5',
					stickerset : $client->inputStickerSetEmpty(...),
				),
			),
		),
		image_small : $client->webDocument(
			url : 'https://docs.liveproto.dev',
			access_hash : -6672182097858328476,
			size : 65,
			mime_type : '4H3eomxftsI7brMQ',
			attributes : array(
				$client->documentAttributeImageSize(
					w : 49,
					h : 33,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 't9w05jcpelyxPLCW',
					stickerset : $client->inputStickerSetEmpty(...),
					mask_coords : $client->maskCoords(...),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : -186707.9404296875,
					w : 5,
					h : 14,
					preload_prefix_size : 81,
					video_start_ts : -2086882.306640625,
					video_codec : '5ftGhdp0Ln9CroR2',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 71,
					title : 'FdGaUHzYsjkM5BXf',
					performer : 'VbCc0Md9ElZsUzw4',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : '94XRHli7LuhtQ5bx',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'jsag8kYXoIWHJ0hN',
					stickerset : $client->inputStickerSetEmpty(...),
				),
			),
		),
		content_url : $client->webDocument(
			url : 'https://docs.liveproto.dev',
			access_hash : -9098484381473547184,
			size : 19,
			mime_type : 'nhyuNwIDFHTYBiZ4',
			attributes : array(
				$client->documentAttributeImageSize(
					w : 18,
					h : 94,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'lfr04Ext1FP2MgaR',
					stickerset : $client->inputStickerSetEmpty(...),
					mask_coords : $client->maskCoords(...),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : 479015.095703125,
					w : 87,
					h : 93,
					preload_prefix_size : 51,
					video_start_ts : -986250.26171875,
					video_codec : 'KbLwsQhavPpzf2RY',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 75,
					title : 'H49sjmcRhQFvwP3i',
					performer : 'SY0qTifnwK1kZrxL',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : '1ueTkBPRpvcGMgy7',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'tbHp1asDkR4w0clC',
					stickerset : $client->inputStickerSetEmpty(...),
				),
			),
		),
		lottie : $client->webDocument(
			url : 'https://docs.liveproto.dev',
			access_hash : -1999194815010090985,
			size : 85,
			mime_type : 'vS2D6oFBixlWVPrg',
			attributes : array(
				$client->documentAttributeImageSize(
					w : 93,
					h : 29,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'cR6QOPxhDYGpf1oy',
					stickerset : $client->inputStickerSetEmpty(...),
					mask_coords : $client->maskCoords(...),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : 1561291.1298828125,
					w : 73,
					h : 21,
					preload_prefix_size : 47,
					video_start_ts : 790261.4326171875,
					video_codec : 'KYBNp1ivkhJbA3MZ',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 38,
					title : 'R6bhMlyVTcozQk0J',
					performer : 'VIUt8ZLjghFB3HWR',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'i8JprG3xCMcD6oE0',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'zD1uEq2CM4dbjVf3',
					stickerset : $client->inputStickerSetEmpty(...),
				),
			),
		),
		attributes : array(
			$client->wallet->nftAttribute(
				trait_type : 'EacSAzJD6kqjgyCt',
				value : 'sZNJT4AfjK9EFrB3',
			),
		),
		extra : $client->dataJSON(
			data : 'jCc6fXELYnbsGO07',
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
			id : 6813355760511772150,
			sticker : $client->documentEmpty(
				id : -3422321312967401053,
			),
			stars : -3505204308574938505,
			availability_remains : 68,
			availability_total : 60,
			availability_resale : -2813448107170409468,
			convert_stars : -908165416596278096,
			first_sale_date : 40,
			last_sale_date : 44,
			upgrade_stars : 7574020766347811907,
			resell_min_stars : 5266416079302830972,
			title : 'a9J7A8FGReXzcnDC',
			released_by : $client->peerUser(
				user_id : 1870437314639646132,
			),
			per_user_total : 39,
			per_user_remains : 27,
			locked_until_date : 71,
			auction_slug : 'HmuVgB86sEMrANDn',
			gifts_per_round : 34,
			auction_start_date : 91,
			upgrade_variants : 21,
			background : $client->starGiftBackground(
				center_color : 21,
				edge_color : 21,
				text_color : 56,
			),
		),
	),
);
```