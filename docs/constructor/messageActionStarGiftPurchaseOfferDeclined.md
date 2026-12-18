# messageActionStarGiftPurchaseOfferDeclined

**Description** : *A collectible gift purchase offer &raquo; was declined, or the offer expired, see here &raquo; for the full flow*

**Layer** : 237

```tl
messageActionStarGiftPurchaseOfferDeclined#73ada76b flags:# expired:flags.0?true gift:StarGift price:StarsAmount = MessageAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **expired** | [`flags.0?true`](type/true) | If set, the owner didn't act before the messageActionStarGiftPurchaseOffer.expires_at deadline and the offer expired automatically; otherwise, the owner explicitly declined the offer |
| <mark>gift</mark> | [`StarGift`](type/StarGift) | The collectible gift the declined or expired offer was about |
| <mark>price</mark> | [`StarsAmount`](type/StarsAmount) | Offered price that is refunded automatically to the buyer |

---

## Type

[MessageAction](type/MessageAction)

---

## Example

```php
$messageAction = $client->messageActionStarGiftPurchaseOfferDeclined(
	expired : true,
	gift : $client->starGift(
		limited : true,
		sold_out : true,
		birthday : true,
		require_premium : true,
		limited_per_user : true,
		peer_color_available : true,
		auction : true,
		new : true,
		id : 3447995184989629359,
		sticker : $client->documentEmpty(
			id : -8991137504849742584,
		),
		stars : -805779845151488181,
		availability_remains : 68,
		availability_total : 58,
		availability_resale : -6047303412317395898,
		convert_stars : 1584802176374240740,
		first_sale_date : 64,
		last_sale_date : 43,
		upgrade_stars : -5996273708263975992,
		resell_min_stars : -5975476707998881849,
		title : '4jKzYk3dy6bfXgah',
		released_by : $client->peerUser(
			user_id : 4564949136122591726,
		),
		per_user_total : 73,
		per_user_remains : 1,
		locked_until_date : 7,
		auction_slug : 'kZrwU1cOp0Ftn5Pv',
		gifts_per_round : 25,
		auction_start_date : 99,
		upgrade_variants : 33,
		background : $client->starGiftBackground(
			center_color : 24,
			edge_color : 56,
			text_color : 29,
		),
	),
	price : $client->starsAmount(
		amount : 6869885312673258581,
		nanos : 81,
	),
);
```