# updateInlineBotWidgetQuery

**Layer** : 237

```tl
updateInlineBotWidgetQuery#a5f07e08 flags:# query_id:long query_type:WidgetQueryType user_id:long inline_message_id:InputBotInlineMessageID chat_instance:long chat_type:string data:bytes widget_id:flags.0?long wallet_card:flags.1?wallet.Card = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>query_id</mark> | [`long`](type/long) | NOTHING |
| <mark>query_type</mark> | [`WidgetQueryType`](type/WidgetQueryType) | NOTHING |
| <mark>user_id</mark> | [`long`](type/long) | NOTHING |
| <mark>inline_message_id</mark> | [`InputBotInlineMessageID`](type/InputBotInlineMessageID) | NOTHING |
| <mark>chat_instance</mark> | [`long`](type/long) | NOTHING |
| <mark>chat_type</mark> | [`string`](type/string) | NOTHING |
| <mark>data</mark> | [`bytes`](type/bytes) | NOTHING |
| **widget_id** | [`flags.0?long`](type/long) | NOTHING |
| **wallet_card** | [`flags.1?wallet.Card`](type/wallet.Card) | NOTHING |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateInlineBotWidgetQuery(
	query_id : -4675447038715064001,
	query_type : $client->widgetQueryTypeData(
		with_wallet : true,
	),
	user_id : 2529999539718732084,
	inline_message_id : $client->inputBotInlineMessageID(
		dc_id : 24,
		id : -7066817485694026720,
		access_hash : 3416336951749025863,
	),
	chat_instance : -1316102077890225768,
	chat_type : 'UsMwB7eTOyIrDk2c',
	data : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
	widget_id : 9218242549295321578,
	wallet_card : $client->wallet->card(
		stickers : array(
			$client->wallet->cardSticker(
				coordinates : $client->mediaAreaCoordinates(
					x : 991524.44140625,
					y : -652344.8037109375,
					w : -1511337.1015625,
					h : 1767407.5087890625,
					rotation : -80219.787109375,
					radius : 1191422.9677734375,
				),
				nft : $client->wallet->nftItem(
					collection_address : '1X5hpaRD9xj6v7mP',
					address : '6wa3nzNZfVdE2vbX',
					owner_address : 'RzwMvJoUNyDjpdbC',
					index : 'ndg9j3U70fwqXEl6',
					name : 'AyUo2kif3uq5CVWN',
					description : '2UDbEuAy9fBXh1Lq',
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
			collection_address : 'glt5zkSuXbKYeGZ4',
			address : 'dEkA6zHLfQrvVu0T',
			owner_address : 'JcxjOi5SD4s2F8R1',
			index : 'WsXTKn0wHfM2iU5x',
			name : '0sMJkLiQPo1Sfurh',
			description : '7sGIHJFbkYrpNQm9',
			image : $client->webDocument(
				url : 'https://docs.liveproto.dev',
				access_hash : -1916367260482555161,
				size : 72,
				mime_type : '1RBDg48aW6KwYkux',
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
				access_hash : -6474429544743857612,
				size : 23,
				mime_type : 'MWyziTxvwFCZjnEo',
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
				access_hash : -2501067721877928367,
				size : 22,
				mime_type : 'zMOu6eg7URHdq9wG',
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
				access_hash : -4192029054956495271,
				size : 69,
				mime_type : 'bdZS2KGyo7XEsapV',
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
					trait_type : 'jG8UkJ3smRvDoZgd',
					value : 'ZkbWDQcN9lTGwJy2',
				),
			),
			extra : $client->dataJSON(
				data : 'uvrRsIeTNOfXSQ7H',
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
				id : -1554353138601107095,
				sticker : $client->documentEmpty(...),
				stars : -614432929574925991,
				availability_remains : 41,
				availability_total : 34,
				availability_resale : -7103739455476558123,
				convert_stars : -1335623300200581102,
				first_sale_date : 0,
				last_sale_date : 92,
				upgrade_stars : 346884549780317975,
				resell_min_stars : 3708413132322202791,
				title : 'kMupgUmb0XKHQIPr',
				released_by : $client->peerUser(...),
				per_user_total : 0,
				per_user_remains : 65,
				locked_until_date : 83,
				auction_slug : 'NHDFmZvzG4Ph8W1n',
				gifts_per_round : 44,
				auction_start_date : 45,
				upgrade_variants : 27,
				background : $client->starGiftBackground(...),
			),
		),
		address : 'lEzwATO3I8KgaiQh',
		balance : -4119480287025367238,
	),
);
```