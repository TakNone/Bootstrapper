# chatThemeUniqueGift

**Description** : *A chat theme based on a collectible gift &raquo;*

**Layer** : 237

```tl
chatThemeUniqueGift#3458f9c8 gift:StarGift theme_settings:Vector<ThemeSettings> = ChatTheme;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>gift</mark> | [`StarGift`](type/StarGift) | The owned or hosted collectible gift » on which this theme is based, as a starGiftUnique constructor |
| <mark>theme_settings</mark> | [`Vector<ThemeSettings>`](type/ThemeSettings) | Theme settings |

---

## Type

[ChatTheme](type/ChatTheme)

---

## Example

```php
$chatTheme = $client->chatThemeUniqueGift(
	gift : $client->starGift(
		limited : true,
		sold_out : true,
		birthday : true,
		require_premium : true,
		limited_per_user : true,
		peer_color_available : true,
		auction : true,
		new : true,
		id : 5950686423339991980,
		sticker : $client->documentEmpty(
			id : -3886608029031553285,
		),
		stars : -5883852584863542198,
		availability_remains : 76,
		availability_total : 65,
		availability_resale : -6444381155460195140,
		convert_stars : -6437324468709980379,
		first_sale_date : 45,
		last_sale_date : 98,
		upgrade_stars : -26484189874629997,
		resell_min_stars : 8569758594381668741,
		title : 'nj7fZpd8TLQigIRB',
		released_by : $client->peerUser(
			user_id : 3122782052697860487,
		),
		per_user_total : 88,
		per_user_remains : 90,
		locked_until_date : 71,
		auction_slug : 'pdZD97ycwhG1i5MN',
		gifts_per_round : 56,
		auction_start_date : 8,
		upgrade_variants : 68,
		background : $client->starGiftBackground(
			center_color : 8,
			edge_color : 29,
			text_color : 29,
		),
	),
	theme_settings : array(
		$client->themeSettings(
			message_colors_animated : true,
			base_theme : $client->baseThemeClassic(),
			accent_color : 5,
			outbox_accent_color : 24,
			message_colors : array(61),
			wallpaper : $client->wallPaper(
				id : -4251488004728562912,
				creator : true,
				default : true,
				pattern : true,
				dark : true,
				access_hash : -4581839184308739762,
				slug : '5f3Cpy4N2IKbTzkn',
				document : $client->documentEmpty(
					id : 4555318890293248063,
				),
				settings : $client->wallPaperSettings(
					blur : true,
					motion : true,
					background_color : 87,
					second_background_color : 1,
					third_background_color : 0,
					fourth_background_color : 71,
					intensity : 70,
					rotation : 39,
					emoticon : 'n5jls3NXvDRThwcG',
				),
			),
		),
	),
);
```