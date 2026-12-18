# account.themes

**Description** : *Installed themes*

**Layer** : 237

```tl
account.themes#9a3d8c6d hash:long themes:Vector<Theme> = account.Themes;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>hash</mark> | [`long`](type/long) | Hash used for caching, for more info click here |
| <mark>themes</mark> | [`Vector<Theme>`](type/Theme) | Themes |

---

## Type

[account.Themes](type/account.Themes)

---

## Example

```php
$accountThemes = $client->account->themes(
	hash : 0,
	themes : array(
		$client->theme(
			creator : true,
			default : true,
			for_chat : true,
			id : -9101651045542957283,
			access_hash : -1161719252254196139,
			slug : 'o8EmjWBJqupQPrFx',
			title : 'e54mcDQz9TkA0WXv',
			document : $client->documentEmpty(
				id : 4983409687599680885,
			),
			settings : array(
				$client->themeSettings(
					message_colors_animated : true,
					base_theme : $client->baseThemeClassic(),
					accent_color : 22,
					outbox_accent_color : 40,
					message_colors : array(51),
					wallpaper : $client->wallPaper(
						id : -843335191112050074,
						creator : true,
						default : true,
						pattern : true,
						dark : true,
						access_hash : -682864331061389021,
						slug : 'n3MbHvyShdj4O7mp',
						document : $client->documentEmpty(...),
						settings : $client->wallPaperSettings(...),
					),
				),
			),
			emoticon : 'QezLikBOWux0wCJt',
			installs_count : 18,
		),
	),
);
```