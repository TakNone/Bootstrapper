# account.installWallPaper

**Description** : *Install wallpaper*

**Layer** : 237

```tl
account.installWallPaper#feed5769 wallpaper:InputWallPaper settings:WallPaperSettings = Bool;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>wallpaper</mark> | [`InputWallPaper`](type/InputWallPaper) | Wallpaper to install |
| <mark>settings</mark> | [`WallPaperSettings`](type/WallPaperSettings) | Wallpaper settings |

---

## Result

[Bool](type/Bool)

---

## Possible Errors

| Type | Code | Description |
| :---: | :---: | :--- |
| **WALLPAPER_INVALID** | `400` | The specified wallpaper is invalid |

---

## Example

```php
$bool = $client->account->installWallPaper(
	wallpaper : $client->inputWallPaper(
		id : 7551621035256436286,
		access_hash : -4084324306358342622,
	),
	settings : $client->wallPaperSettings(
		blur : true,
		motion : true,
		background_color : 24,
		second_background_color : 41,
		third_background_color : 100,
		fourth_background_color : 10,
		intensity : 6,
		rotation : 78,
		emoticon : 'gQ5Trxjky2BV3Dvl',
	),
);
```