# shareThemeGift

**Layer** : 237

```tl
shareThemeGift#ebece66d stargift:StarGift = ShareTheme;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>stargift</mark> | [`StarGift`](type/StarGift) | NOTHING |

---

## Type

[ShareTheme](type/ShareTheme)

---

## Example

```php
$shareTheme = $client->shareThemeGift(
	stargift : $client->starGift(
		limited : true,
		sold_out : true,
		birthday : true,
		require_premium : true,
		limited_per_user : true,
		peer_color_available : true,
		auction : true,
		new : true,
		id : -8868001523099747368,
		sticker : $client->documentEmpty(
			id : 8787117048121005215,
		),
		stars : 740670428785695803,
		availability_remains : 32,
		availability_total : 10,
		availability_resale : -513807653737363047,
		convert_stars : -2584066699763977812,
		first_sale_date : 100,
		last_sale_date : 54,
		upgrade_stars : 1754820192022162613,
		resell_min_stars : -5309048204443492743,
		title : '0AebyZQD6pJafwvc',
		released_by : $client->peerUser(
			user_id : -2041295797389747854,
		),
		per_user_total : 49,
		per_user_remains : 25,
		locked_until_date : 50,
		auction_slug : 'q4OVMn3S5IBeRgbU',
		gifts_per_round : 74,
		auction_start_date : 100,
		upgrade_variants : 9,
		background : $client->starGiftBackground(
			center_color : 7,
			edge_color : 97,
			text_color : 61,
		),
	),
);
```