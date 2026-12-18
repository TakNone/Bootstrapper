# updateBotProfileWidgetQuery

**Layer** : 237

```tl
updateBotProfileWidgetQuery#a9e0f526 flags:# query_id:long query_type:WidgetQueryType user_id:long data:bytes wallet_card:flags.0?wallet.Card = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>query_id</mark> | [`long`](type/long) | NOTHING |
| <mark>query_type</mark> | [`WidgetQueryType`](type/WidgetQueryType) | NOTHING |
| <mark>user_id</mark> | [`long`](type/long) | NOTHING |
| <mark>data</mark> | [`bytes`](type/bytes) | NOTHING |
| **wallet_card** | [`flags.0?wallet.Card`](type/wallet.Card) | NOTHING |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateBotProfileWidgetQuery(
	query_id : 3251563681594500214,
	query_type : $client->widgetQueryTypeData(
		with_wallet : true,
	),
	user_id : 4241354678708587760,
	data : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
	wallet_card : $client->wallet->card(
		stickers : array(
			$client->wallet->cardSticker(
				coordinates : $client->mediaAreaCoordinates(
					x : 1341699.8828125,
					y : -627857.56640625,
					w : -175779.8076171875,
					h : 1399945.0791015625,
					rotation : 622978.4482421875,
					radius : -1870869.2431640625,
				),
				nft : $client->wallet->nftItem(
					collection_address : 'xeCTjJNVIEZKLq7m',
					address : 'v01HWhOrADGJBaLi',
					owner_address : 'UsB4ymJFTqdoIE7b',
					index : 'FUA6q82G4MjYh9Zs',
					name : 'ubNfUDPATJt1EwG7',
					description : 'jIMdJfvPwZGptiDB',
					image : $client->webDocument(...),
					image_small : $client->webDocument(...),
					content_url : $client->webDocument(...),
					lottie : $client->webDocument(...),
					attributes : array(
						$client->wallet->nftAttribute(...),
					),
					extra : $client->dataJSON(...),
					gift : $client->starGift(...),
				),
			),
		),
		bg_nft_item : $client->wallet->nftItem(
			collection_address : 'yuqYQjtf6FU3BJOL',
			address : 'q05nrodHZzvTl8VR',
			owner_address : 'gw30EWUVvlKSCARm',
			index : 'lA0fz3iUTDP5pXBL',
			name : 'rZoi2PAOn8mS1lfE',
			description : 'kMUbiI4nEAuveXqF',
			image : $client->webDocument(
				url : 'https://docs.liveproto.dev',
				access_hash : 256722153127930742,
				size : 31,
				mime_type : 'Wy74pDHc8uhYTQfX',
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
				access_hash : 471806875587398940,
				size : 16,
				mime_type : 'QyEXe3Mw871ZYtlf',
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
				access_hash : 406008412820854650,
				size : 31,
				mime_type : 'klgaXtSbijPQ1pxf',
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
				access_hash : -4687419724333225843,
				size : 89,
				mime_type : 'l947MWSLbOIq1zNE',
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
					trait_type : 'dZTjcxqNsmXJSQ0G',
					value : 'hFHRXVu2ePUDMvpt',
				),
			),
			extra : $client->dataJSON(
				data : 'l0dnj7XqSTeBkzwO',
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
				id : 1537084825474887797,
				sticker : $client->documentEmpty(...),
				stars : 2604234683536271385,
				availability_remains : 25,
				availability_total : 65,
				availability_resale : 4975904287585161687,
				convert_stars : -7873862633034185128,
				first_sale_date : 92,
				last_sale_date : 78,
				upgrade_stars : 4167254970262528757,
				resell_min_stars : 2966783622144636956,
				title : 'sk04bwujRXmxfBEG',
				released_by : $client->peerUser(...),
				per_user_total : 30,
				per_user_remains : 10,
				locked_until_date : 77,
				auction_slug : 'FwRqXJtYpTjAE2Ha',
				gifts_per_round : 33,
				auction_start_date : 88,
				upgrade_variants : 69,
				background : $client->starGiftBackground(...),
			),
		),
		address : 'GAHvJKpD9RbEr5Vz',
		balance : -6271071496496302960,
	),
);
```