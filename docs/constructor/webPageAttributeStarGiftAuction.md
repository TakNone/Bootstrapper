# webPageAttributeStarGiftAuction

**Description** : *Contains info about a collectible gift auction &raquo; for a webPage preview of an auction &raquo; \(the webPage will have a type of telegram\_auction\)*

**Layer** : 237

```tl
webPageAttributeStarGiftAuction#1c641c2 gift:StarGift end_date:int = WebPageAttribute;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>gift</mark> | [`StarGift`](type/StarGift) | The gift linked to the auction |
| <mark>end_date</mark> | [`int`](type/int) | Date when the auction will end (UNIX timestamp) |

---

## Type

[WebPageAttribute](type/WebPageAttribute)

---

## Example

```php
$webPageAttribute = $client->webPageAttributeStarGiftAuction(
	gift : $client->starGift(
		limited : true,
		sold_out : true,
		birthday : true,
		require_premium : true,
		limited_per_user : true,
		peer_color_available : true,
		auction : true,
		new : true,
		id : -6108613899525184266,
		sticker : $client->documentEmpty(
			id : -1285113371093208690,
		),
		stars : 2908960189070987372,
		availability_remains : 40,
		availability_total : 50,
		availability_resale : 5181815411732217092,
		convert_stars : 8736508685953374857,
		first_sale_date : 15,
		last_sale_date : 90,
		upgrade_stars : -7595855803841105389,
		resell_min_stars : -9164145618415492677,
		title : 'M8CBT0K9kAwdvE5x',
		released_by : $client->peerUser(
			user_id : -5228449534446302555,
		),
		per_user_total : 69,
		per_user_remains : 94,
		locked_until_date : 57,
		auction_slug : '8pKdJEGNan6eQAs9',
		gifts_per_round : 49,
		auction_start_date : 73,
		upgrade_variants : 21,
		background : $client->starGiftBackground(
			center_color : 90,
			edge_color : 23,
			text_color : 56,
		),
	),
	end_date : 14,
);
```