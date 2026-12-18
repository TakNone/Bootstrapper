# updateTheme

**Description** : *A cloud theme was updated*

**Layer** : 237

```tl
updateTheme#8216fba3 theme:Theme = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>theme</mark> | [`Theme`](type/Theme) | Theme |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateTheme(
	theme : $client->theme(
		creator : true,
		default : true,
		for_chat : true,
		id : -4173133640070995098,
		access_hash : -167378102968474963,
		slug : 'shfYZP3BolMv2q0a',
		title : 'a0Bv7WOXGUSEfMep',
		document : $client->documentEmpty(
			id : -4844677903231275344,
		),
		settings : array(
			$client->themeSettings(
				message_colors_animated : true,
				base_theme : $client->baseThemeClassic(),
				accent_color : 49,
				outbox_accent_color : 67,
				message_colors : array(26),
				wallpaper : $client->wallPaper(
					id : -5679913450412511278,
					creator : true,
					default : true,
					pattern : true,
					dark : true,
					access_hash : 2096299308664472329,
					slug : '72iA1VoYJQIGkWT9',
					document : $client->documentEmpty(...),
					settings : $client->wallPaperSettings(...),
				),
			),
		),
		emoticon : '3bDiFgK1dXarNYCE',
		installs_count : 70,
	),
);
```