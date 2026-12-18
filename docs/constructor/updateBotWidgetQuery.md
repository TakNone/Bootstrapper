# updateBotWidgetQuery

**Layer** : 237

```tl
updateBotWidgetQuery#b373fe68 flags:# query_id:long query_type:WidgetQueryType user_id:long peer:Peer msg_id:int chat_instance:long chat_type:string data:bytes widget_id:flags.0?long wallet_card:flags.1?wallet.Card = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>query_id</mark> | [`long`](type/long) | NOTHING |
| <mark>query_type</mark> | [`WidgetQueryType`](type/WidgetQueryType) | NOTHING |
| <mark>user_id</mark> | [`long`](type/long) | NOTHING |
| <mark>peer</mark> | [`Peer`](type/Peer) | NOTHING |
| <mark>msg_id</mark> | [`int`](type/int) | NOTHING |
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
$update = $client->updateBotWidgetQuery(
	query_id : 1549049697679287108,
	query_type : $client->widgetQueryTypeData(
		with_wallet : true,
	),
	user_id : -1230146496817953272,
	peer : $client->peerUser(
		user_id : -3913661737790826348,
	),
	msg_id : 49,
	chat_instance : 8885805439855227020,
	chat_type : 'untXvga0I7T3qpmk',
	data : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
	widget_id : -9110799028347390105,
	wallet_card : $client->wallet->card(
		stickers : array(
			$client->wallet->cardSticker(
				coordinates : $client->mediaAreaCoordinates(
					x : 1888049.2294921875,
					y : 842089.4287109375,
					w : -660417.41015625,
					h : 940684.2392578125,
					rotation : -446190.232421875,
					radius : 1377719.9521484375,
				),
				nft : $client->wallet->nftItem(
					collection_address : 'D4msgxe025hZXMkl',
					address : 'DkHgebfchu5dZBUG',
					owner_address : 'ygD9nu4iONdKtovf',
					index : '2Ftk3AGYDcqWLRZn',
					name : 'U6TmtCHefcSO0MZE',
					description : '60inxS9WNG347RLK',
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
			collection_address : 'kMrjodpUtiCYhm7V',
			address : 'BwL60oZTfkhclFmW',
			owner_address : '97w8DhS4jy2sFUNJ',
			index : 'fg1UwSHILhDbBzpN',
			name : 'D534AGrw7giKCm9R',
			description : 'oIxsYQ87LOzGmhjE',
			image : $client->webDocument(
				url : 'https://docs.liveproto.dev',
				access_hash : -6050665937914074824,
				size : 88,
				mime_type : 'mfSUFQMKJWg5vAYX',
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
				access_hash : -1077559711602209671,
				size : 11,
				mime_type : 'dJDHhxCAnp8sEVNM',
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
				access_hash : -4120102961546999619,
				size : 30,
				mime_type : 'hWfZG9k07BvIixFa',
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
				access_hash : -721049093163011198,
				size : 40,
				mime_type : 'FLQ4inaxoWVImGsh',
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
					trait_type : 'W706Up1RxwGciODk',
					value : 'm7rS1Dc9zPCkWeY4',
				),
			),
			extra : $client->dataJSON(
				data : '4PHIK7R5usVOYhzi',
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
				id : -5196665476927517383,
				sticker : $client->documentEmpty(...),
				stars : 3437495693738301883,
				availability_remains : 58,
				availability_total : 8,
				availability_resale : 2299785601146188834,
				convert_stars : -4798085955986222670,
				first_sale_date : 7,
				last_sale_date : 97,
				upgrade_stars : 5919442545743694573,
				resell_min_stars : 4071089607462546742,
				title : 'n15xaJwZ6ASHTRv9',
				released_by : $client->peerUser(...),
				per_user_total : 87,
				per_user_remains : 73,
				locked_until_date : 58,
				auction_slug : '3rVxyR0lDmgNA4hU',
				gifts_per_round : 11,
				auction_start_date : 73,
				upgrade_variants : 8,
				background : $client->starGiftBackground(...),
			),
		),
		address : 'DLZY6zMQqpmGJ2ij',
		balance : 1448086560598273367,
	),
);
```