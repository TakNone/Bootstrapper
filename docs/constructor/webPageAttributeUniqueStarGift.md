# webPageAttributeUniqueStarGift

**Description** : *Contains info about collectible gift &raquo; for a webPage preview of a collectible gift &raquo; \(the webPage will have a type of telegram\_nft\)*

**Layer** : 237

```tl
webPageAttributeUniqueStarGift#cf6f6db8 gift:StarGift = WebPageAttribute;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>gift</mark> | [`StarGift`](type/StarGift) | The starGiftUnique constructor |

---

## Type

[WebPageAttribute](type/WebPageAttribute)

---

## Example

```php
$webPageAttribute = $client->webPageAttributeUniqueStarGift(
	gift : $client->starGift(
		limited : true,
		sold_out : true,
		birthday : true,
		require_premium : true,
		limited_per_user : true,
		peer_color_available : true,
		auction : true,
		new : true,
		id : 458553569871987210,
		sticker : $client->documentEmpty(
			id : 3603306261130590240,
		),
		stars : 5525452782129741295,
		availability_remains : 62,
		availability_total : 78,
		availability_resale : 7533185451221074690,
		convert_stars : -6675690453530240998,
		first_sale_date : 20,
		last_sale_date : 1,
		upgrade_stars : 4954420868304964516,
		resell_min_stars : 6304117892994592158,
		title : 'saicx2FtLZ71Veg4',
		released_by : $client->peerUser(
			user_id : -2626806486483445790,
		),
		per_user_total : 3,
		per_user_remains : 37,
		locked_until_date : 6,
		auction_slug : 'JBp4WCsjRQ5DIcnV',
		gifts_per_round : 10,
		auction_start_date : 46,
		upgrade_variants : 69,
		background : $client->starGiftBackground(
			center_color : 24,
			edge_color : 12,
			text_color : 74,
		),
	),
);
```