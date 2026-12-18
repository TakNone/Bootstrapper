# account.getMultiWallPapers

**Description** : *Get info about multiple wallpapers*

**Layer** : 237

```tl
account.getMultiWallPapers#65ad71dc wallpapers:Vector<InputWallPaper> = Vector<WallPaper>;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>wallpapers</mark> | [`Vector<InputWallPaper>`](type/InputWallPaper) | Wallpapers to fetch info about |

---

## Result

[Vector<WallPaper>](type/WallPaper)

---

## Possible Errors

| Type | Code | Description |
| :---: | :---: | :--- |
| **WALLPAPER_INVALID** | `400` | The specified wallpaper is invalid |

---

## Example

```php
$wallPaper = $client->account->getMultiWallPapers(
	wallpapers : array(
		$client->inputWallPaper(
			id : 2069167244805638646,
			access_hash : 415921401674324116,
		),
		$client->inputWallPaperSlug(
			slug : '5VLAOzl0suKkRjSD',
		),
		$client->inputWallPaperNoFile(
			id : -154862756693229731,
		),
	),
);
```