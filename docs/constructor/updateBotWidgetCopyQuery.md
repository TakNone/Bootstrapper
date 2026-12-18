# updateBotWidgetCopyQuery

**Layer** : 237

```tl
updateBotWidgetCopyQuery#fa89bef7 flags:# query_id:long query_type:WidgetQueryType user_id:long data:bytes widget_id:long wallet_card:flags.1?wallet.Card = Update;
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
| <mark>widget_id</mark> | [`long`](type/long) | NOTHING |
| **wallet_card** | [`flags.1?wallet.Card`](type/wallet.Card) | NOTHING |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateBotWidgetCopyQuery(
	query_id : 7176018341449182392,
	query_type : $client->widgetQueryTypeData(
		with_wallet : true,
	),
	user_id : 1772090204269859516,
	data : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
	widget_id : -3304993776693031312,
	wallet_card : $client->wallet->card(
		stickers : array(
			$client->wallet->cardSticker(
				coordinates : $client->mediaAreaCoordinates(
					x : -793802.4541015625,
					y : -257004.0849609375,
					w : 485190.09375,
					h : -1181227.140625,
					rotation : -726968.6025390625,
					radius : -896678.8740234375,
				),
				nft : $client->wallet->nftItem(
					collection_address : 'YTrEi7bG5QCj8uOz',
					address : '8eylI930xm2DtZLj',
					owner_address : 'GLkQTmKDVzAlIr5J',
					index : 'lvSDcICp1QVEdgqi',
					name : '3s6DF5jqdZPKinNw',
					description : 'tilURZp37u5aN82n',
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
			collection_address : 'A7drQmJ3hITkqSuK',
			address : 'rykU9e5SDzohPR6a',
			owner_address : 'QX82IsqpLRbdPOyZ',
			index : 'hd9Z0v45wQfNrMm2',
			name : 'W9Xmj1KqTRwSeAhc',
			description : 'mZ8vkdL4ewJrRGtM',
			image : $client->webDocument(
				url : 'https://docs.liveproto.dev',
				access_hash : 815342187680661898,
				size : 93,
				mime_type : 'X8PkV4HQBriRjamb',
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
				access_hash : -8154882370342237085,
				size : 39,
				mime_type : 'gKA1zdqtRkDSceuH',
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
				access_hash : -6786525871321133974,
				size : 21,
				mime_type : 'rs0qX2Dc4ZEo6jum',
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
				access_hash : 4842882557303044845,
				size : 100,
				mime_type : '0BIFSikX3acUCRyJ',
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
					trait_type : 'W5ZAgICFDx47EBPi',
					value : 'qkHJSh62KEBoOCy0',
				),
			),
			extra : $client->dataJSON(
				data : '3Uzr7ut0IjfiMlys',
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
				id : 1296942703363792750,
				sticker : $client->documentEmpty(...),
				stars : -7022728108381886832,
				availability_remains : 7,
				availability_total : 97,
				availability_resale : 3850761821862639777,
				convert_stars : -5988320875131544502,
				first_sale_date : 29,
				last_sale_date : 22,
				upgrade_stars : 1773618481786745583,
				resell_min_stars : -7672231642966678371,
				title : 'XdGDbkIYe3ul8Trp',
				released_by : $client->peerUser(...),
				per_user_total : 20,
				per_user_remains : 17,
				locked_until_date : 80,
				auction_slug : 'x6vRQgOFuGl3k9hr',
				gifts_per_round : 87,
				auction_start_date : 78,
				upgrade_variants : 26,
				background : $client->starGiftBackground(...),
			),
		),
		address : 'nhYZJp4qTSjr2PL5',
		balance : 3212899670864334674,
	),
);
```