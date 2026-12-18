# wallet.nftItem

**Layer** : 237

```tl
wallet.nftItem#173dfaf3 flags:# collection_address:flags.0?string address:string owner_address:string index:string name:flags.1?string description:flags.2?string image:flags.3?WebDocument image_small:flags.4?WebDocument content_url:flags.5?WebDocument lottie:flags.6?WebDocument attributes:flags.7?Vector<wallet.NftAttribute> extra:flags.8?DataJSON gift:flags.9?StarGift = wallet.NftItem;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **collection_address** | [`flags.0?string`](type/string) | NOTHING |
| <mark>address</mark> | [`string`](type/string) | NOTHING |
| <mark>owner_address</mark> | [`string`](type/string) | NOTHING |
| <mark>index</mark> | [`string`](type/string) | NOTHING |
| **name** | [`flags.1?string`](type/string) | NOTHING |
| **description** | [`flags.2?string`](type/string) | NOTHING |
| **image** | [`flags.3?WebDocument`](type/WebDocument) | NOTHING |
| **image_small** | [`flags.4?WebDocument`](type/WebDocument) | NOTHING |
| **content_url** | [`flags.5?WebDocument`](type/WebDocument) | NOTHING |
| **lottie** | [`flags.6?WebDocument`](type/WebDocument) | NOTHING |
| **attributes** | [`flags.7?Vector<wallet.NftAttribute>`](type/wallet.NftAttribute) | NOTHING |
| **extra** | [`flags.8?DataJSON`](type/DataJSON) | NOTHING |
| **gift** | [`flags.9?StarGift`](type/StarGift) | NOTHING |

---

## Type

[wallet.NftItem](type/wallet.NftItem)

---

## Example

```php
$walletNftItem = $client->wallet->nftItem(
	collection_address : '4pOiA9fxrXMulQYs',
	address : 'KUcumD3vOXfN4j0b',
	owner_address : 's3lnmHxy7CkXcpNS',
	index : 'itFJjnCYQhRHZovf',
	name : '2gksMEXmthpFbjGN',
	description : '1FrPmNIBMwheg6i4',
	image : $client->webDocument(
		url : 'https://docs.liveproto.dev',
		access_hash : -7757495952316205233,
		size : 56,
		mime_type : '4tLylpoEYIzTsaZF',
		attributes : array(
			$client->documentAttributeImageSize(
				w : 62,
				h : 46,
			),
			$client->documentAttributeAnimated(),
			$client->documentAttributeSticker(
				mask : true,
				alt : 'NOVRS0gayF13YDPt',
				stickerset : $client->inputStickerSetEmpty(),
				mask_coords : $client->maskCoords(
					n : 38,
					x : 1216654.046875,
					y : -286373.150390625,
					zoom : -854586.1708984375,
				),
			),
			$client->documentAttributeVideo(
				round_message : true,
				supports_streaming : true,
				nosound : true,
				duration : -1898181.07421875,
				w : 8,
				h : 13,
				preload_prefix_size : 67,
				video_start_ts : -999099.240234375,
				video_codec : 'Yng5E8HFcAvpJtqk',
			),
			$client->documentAttributeAudio(
				voice : true,
				duration : 65,
				title : 'tw280ZASupmgoFLR',
				performer : '5F3CK4LeHmacRNz7',
				waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->documentAttributeFilename(
				file_name : 'TgfO0yIYd7pREivl',
			),
			$client->documentAttributeHasStickers(),
			$client->documentAttributeCustomEmoji(
				free : true,
				text_color : true,
				alt : 'pf3xikKPIDh2at8Y',
				stickerset : $client->inputStickerSetEmpty(),
			),
		),
	),
	image_small : $client->webDocument(
		url : 'https://docs.liveproto.dev',
		access_hash : 8015946816312896760,
		size : 30,
		mime_type : 'ezsBRKf58SLq2yxk',
		attributes : array(
			$client->documentAttributeImageSize(
				w : 6,
				h : 7,
			),
			$client->documentAttributeAnimated(),
			$client->documentAttributeSticker(
				mask : true,
				alt : 'xHkzGmhvPENuCLre',
				stickerset : $client->inputStickerSetEmpty(),
				mask_coords : $client->maskCoords(
					n : 39,
					x : 92187.24609375,
					y : 717762.8662109375,
					zoom : 1445995.798828125,
				),
			),
			$client->documentAttributeVideo(
				round_message : true,
				supports_streaming : true,
				nosound : true,
				duration : -113015.8564453125,
				w : 16,
				h : 22,
				preload_prefix_size : 94,
				video_start_ts : -1487964.9619140625,
				video_codec : 'skjbGSuHEN15Rxpt',
			),
			$client->documentAttributeAudio(
				voice : true,
				duration : 88,
				title : 'HXF6rEQqsN84KGLv',
				performer : '4UaRxqr5HA03PGvE',
				waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->documentAttributeFilename(
				file_name : 'd5wuFKWRpHIqrsZD',
			),
			$client->documentAttributeHasStickers(),
			$client->documentAttributeCustomEmoji(
				free : true,
				text_color : true,
				alt : 'Ac32N7KxGglqVRMY',
				stickerset : $client->inputStickerSetEmpty(),
			),
		),
	),
	content_url : $client->webDocument(
		url : 'https://docs.liveproto.dev',
		access_hash : -8694210967129526407,
		size : 69,
		mime_type : 'LbZpwa6Y4rnNi0DE',
		attributes : array(
			$client->documentAttributeImageSize(
				w : 29,
				h : 14,
			),
			$client->documentAttributeAnimated(),
			$client->documentAttributeSticker(
				mask : true,
				alt : 'ZmnfNYws5duIe9p0',
				stickerset : $client->inputStickerSetEmpty(),
				mask_coords : $client->maskCoords(
					n : 14,
					x : 362282.8427734375,
					y : 498752.7099609375,
					zoom : -1368324.2314453125,
				),
			),
			$client->documentAttributeVideo(
				round_message : true,
				supports_streaming : true,
				nosound : true,
				duration : 1522704.2099609375,
				w : 4,
				h : 30,
				preload_prefix_size : 44,
				video_start_ts : 233461.4404296875,
				video_codec : 'ZbaUgFAc9ni0hCsL',
			),
			$client->documentAttributeAudio(
				voice : true,
				duration : 23,
				title : 'IXzoN4dmwq0JleTH',
				performer : 'r0fg3Aey8oRViDja',
				waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->documentAttributeFilename(
				file_name : 'XHMSTpeIuzOfwKlP',
			),
			$client->documentAttributeHasStickers(),
			$client->documentAttributeCustomEmoji(
				free : true,
				text_color : true,
				alt : 'W6MF4RAvfUSIigO9',
				stickerset : $client->inputStickerSetEmpty(),
			),
		),
	),
	lottie : $client->webDocument(
		url : 'https://docs.liveproto.dev',
		access_hash : -2982195185007737722,
		size : 100,
		mime_type : 'TdjHPJLR8N5yBe0A',
		attributes : array(
			$client->documentAttributeImageSize(
				w : 22,
				h : 44,
			),
			$client->documentAttributeAnimated(),
			$client->documentAttributeSticker(
				mask : true,
				alt : 'bHRno7stZYLTrSjz',
				stickerset : $client->inputStickerSetEmpty(),
				mask_coords : $client->maskCoords(
					n : 59,
					x : -1663962.2880859375,
					y : -2021975.494140625,
					zoom : 287311.2470703125,
				),
			),
			$client->documentAttributeVideo(
				round_message : true,
				supports_streaming : true,
				nosound : true,
				duration : 889213.9755859375,
				w : 57,
				h : 7,
				preload_prefix_size : 84,
				video_start_ts : 71049.2421875,
				video_codec : 'XqMDUOxFn1LKyeJt',
			),
			$client->documentAttributeAudio(
				voice : true,
				duration : 49,
				title : 'xt7fIZjgqP81Bdlc',
				performer : 'V4Gxby7aeflOp9RF',
				waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->documentAttributeFilename(
				file_name : 'fB28Xzh4Jn3cHWuC',
			),
			$client->documentAttributeHasStickers(),
			$client->documentAttributeCustomEmoji(
				free : true,
				text_color : true,
				alt : 'NVpD4x3uwJetXMvd',
				stickerset : $client->inputStickerSetEmpty(),
			),
		),
	),
	attributes : array(
		$client->wallet->nftAttribute(
			trait_type : 'j5For0zaqAOkltub',
			value : 'GLzBTOy4dkAK7plX',
		),
	),
	extra : $client->dataJSON(
		data : 'Gm4XSyAK2iofUtxh',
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
		id : -6176865034511494825,
		sticker : $client->documentEmpty(
			id : -1615688518335501697,
		),
		stars : 5523590121321592197,
		availability_remains : 57,
		availability_total : 80,
		availability_resale : 5482522315819303692,
		convert_stars : 6069433294424361816,
		first_sale_date : 23,
		last_sale_date : 82,
		upgrade_stars : -1137441488112304312,
		resell_min_stars : 2369934617828866813,
		title : 'vmiAhno8W615ElRu',
		released_by : $client->peerUser(
			user_id : 8674466339843234072,
		),
		per_user_total : 92,
		per_user_remains : 52,
		locked_until_date : 13,
		auction_slug : 'VF7INBfGMU9etALr',
		gifts_per_round : 63,
		auction_start_date : 49,
		upgrade_variants : 9,
		background : $client->starGiftBackground(
			center_color : 66,
			edge_color : 74,
			text_color : 79,
		),
	),
);
```