# updateSentWalletTransaction

**Layer** : 237

```tl
updateSentWalletTransaction#b1434d4a flags:# gasless:flags.0?true msg_hash:string transaction:flags.1?WalletTransaction = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **gasless** | [`flags.0?true`](type/true) | NOTHING |
| <mark>msg_hash</mark> | [`string`](type/string) | NOTHING |
| **transaction** | [`flags.1?WalletTransaction`](type/WalletTransaction) | NOTHING |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateSentWalletTransaction(
	gasless : true,
	msg_hash : 'KYsHJeS831kTG7mu',
	transaction : $client->walletTransaction(
		incoming : true,
		gasless : true,
		failed : true,
		key_change : true,
		comment_encrypted : true,
		suspected_spam : true,
		id : '6yHfJrNSkBXq7ZKO',
		amount : -5510444519565595665,
		fee : -727859896551240920,
		date : 10,
		peer : $client->walletTransactionPeerUser(
			user_id : -1270788035617837458,
			address : '0oJwHDLlq3j5hM7k',
			domain : 'BseWA4qJ7NYSvTpb',
		),
		comment : 'S72Cbizhd8K6puF5',
		tx_hash : 'MEZoaLJmnRqPYWv5',
		nft : $client->wallet->nftItem(
			collection_address : 'pKvVn1ZmdSyu4riW',
			address : 'wQbYHsJjvyd7TqfI',
			owner_address : 'hCjYFp9GzAlBwfJa',
			index : 'yh8lYBxZV6L5XJ23',
			name : 'qlTOcZuS9VjBwy8z',
			description : 'h1z27mcyaPOLIvwX',
			image : $client->webDocument(
				url : 'https://docs.liveproto.dev',
				access_hash : -5393040289356176020,
				size : 0,
				mime_type : 'JYysKMgzPwnlr8WI',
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
				access_hash : 3001782325478775905,
				size : 16,
				mime_type : 'UkTB6opwzni3NfCj',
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
				access_hash : 1515538410872119294,
				size : 30,
				mime_type : 'srIXW7cvjVYSGM6b',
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
				access_hash : -918891981540606183,
				size : 12,
				mime_type : 'CNvPuL0wMWBKArTl',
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
					trait_type : 'jy8F6zDcVw35dotY',
					value : 'Ctb7KWMPYa6v2TOu',
				),
			),
			extra : $client->dataJSON(
				data : 'trEqyoJH0bxae32M',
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
				id : -3297563922428254025,
				sticker : $client->documentEmpty(...),
				stars : 5168058397699843684,
				availability_remains : 24,
				availability_total : 60,
				availability_resale : -8938721931868470483,
				convert_stars : -3837624746369579225,
				first_sale_date : 47,
				last_sale_date : 59,
				upgrade_stars : -2811913870533638575,
				resell_min_stars : -2087186388195001282,
				title : 'm9Xn4taFAJTRN1dk',
				released_by : $client->peerUser(...),
				per_user_total : 44,
				per_user_remains : 11,
				locked_until_date : 2,
				auction_slug : 'EMfXshOTLkiUZAlJ',
				gifts_per_round : 94,
				auction_start_date : 63,
				upgrade_variants : 30,
				background : $client->starGiftBackground(...),
			),
		),
	),
);
```