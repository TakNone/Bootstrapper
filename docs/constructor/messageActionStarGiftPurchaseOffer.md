# messageActionStarGiftPurchaseOffer

**Description** : *Contains an offer to purchase a collectible gift &raquo;, see here &raquo; for the full flow*

**Layer** : 237

```tl
messageActionStarGiftPurchaseOffer#774278d4 flags:# accepted:flags.0?true declined:flags.1?true gift:StarGift price:StarsAmount expires_at:int = MessageAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **accepted** | [`flags.0?true`](type/true) | If set, the gift owner accepted this offer |
| **declined** | [`flags.1?true`](type/true) | If set, the gift owner declined this offer |
| <mark>gift</mark> | [`StarGift`](type/StarGift) | The collectible gift the offer is about |
| <mark>price</mark> | [`StarsAmount`](type/StarsAmount) | Offered price |
| <mark>expires_at</mark> | [`int`](type/int) | Offer expiration date (UNIX timestamp): if the owner doesn't act before this date, the offer will expire and the buyer will be refunded automatically |

---

## Type

[MessageAction](type/MessageAction)

---

## Example

```php
$messageAction = $client->messageActionStarGiftPurchaseOffer(
	accepted : true,
	declined : true,
	gift : $client->starGift(
		limited : true,
		sold_out : true,
		birthday : true,
		require_premium : true,
		limited_per_user : true,
		peer_color_available : true,
		auction : true,
		new : true,
		id : 3867269906448199217,
		sticker : $client->documentEmpty(
			id : -8315682618573540147,
		),
		stars : -7049936972735898415,
		availability_remains : 13,
		availability_total : 68,
		availability_resale : 8202251573468744725,
		convert_stars : 4346096233789091176,
		first_sale_date : 46,
		last_sale_date : 0,
		upgrade_stars : 1260500528030643375,
		resell_min_stars : 1411070617430109420,
		title : 'awICZqeFuWhA891n',
		released_by : $client->peerUser(
			user_id : 3393524191795669497,
		),
		per_user_total : 77,
		per_user_remains : 4,
		locked_until_date : 0,
		auction_slug : 'FjnAqlJDyL0O9h7i',
		gifts_per_round : 29,
		auction_start_date : 36,
		upgrade_variants : 15,
		background : $client->starGiftBackground(
			center_color : 1,
			edge_color : 58,
			text_color : 15,
		),
	),
	price : $client->starsAmount(
		amount : 7683842655899967571,
		nanos : 1,
	),
	expires_at : 69,
);
```