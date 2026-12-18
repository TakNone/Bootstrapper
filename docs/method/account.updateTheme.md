# account.updateTheme

**Description** : *Update theme*

**Layer** : 237

```tl
account.updateTheme#2bf40ccc flags:# format:string theme:InputTheme slug:flags.0?string title:flags.1?string document:flags.2?InputDocument settings:flags.3?Vector<InputThemeSettings> = Theme;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>format</mark> | [`string`](type/string) | Theme format, a string that identifies the theming engines supported by the client |
| <mark>theme</mark> | [`InputTheme`](type/InputTheme) | Theme to update |
| **slug** | [`flags.0?string`](type/string) | Unique theme ID |
| **title** | [`flags.1?string`](type/string) | Theme name |
| **document** | [`flags.2?InputDocument`](type/InputDocument) | Theme file |
| **settings** | [`flags.3?Vector<InputThemeSettings>`](type/InputThemeSettings) | Theme settings |

---

## Result

[Theme](type/Theme)

---

## Possible Errors

| Type | Code | Description |
| :---: | :---: | :--- |
| **THEME_INVALID** | `400` | Invalid theme provided |

---

## Example

```php
$theme = $client->account->updateTheme(
	format : '15o9Airq34MnUeEf',
	theme : $client->inputTheme(
		id : -2499696891515540975,
		access_hash : -9158879728087778129,
	),
	slug : 'IFu2ZRVQANzchDaq',
	title : 'sQXhtgbuoqeSkxNv',
	document : $client->inputDocumentEmpty(),
	settings : array(
		$client->inputThemeSettings(
			message_colors_animated : true,
			base_theme : $client->baseThemeClassic(),
			accent_color : 79,
			outbox_accent_color : 73,
			message_colors : array(6),
			wallpaper : $client->inputWallPaper(
				id : -4792912801897126529,
				access_hash : 8056839965122327852,
			),
			wallpaper_settings : $client->wallPaperSettings(
				blur : true,
				motion : true,
				background_color : 42,
				second_background_color : 12,
				third_background_color : 76,
				fourth_background_color : 9,
				intensity : 14,
				rotation : 26,
				emoticon : 'g2U8SDMsKPyvCuoA',
			),
		),
	),
);
```