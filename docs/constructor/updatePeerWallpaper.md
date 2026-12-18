# updatePeerWallpaper

**Description** : *The wallpaper &raquo; of a given peer has changed*

**Layer** : 237

```tl
updatePeerWallpaper#ae3f101d flags:# wallpaper_overridden:flags.1?true peer:Peer wallpaper:flags.0?WallPaper = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **wallpaper_overridden** | [`flags.1?true`](type/true) | Whether the other user has chosen a custom wallpaper for us using messages.setChatWallPaper and the for_both flag, see here » for more info |
| <mark>peer</mark> | [`Peer`](type/Peer) | The peer where the wallpaper has changed |
| **wallpaper** | [`flags.0?WallPaper`](type/WallPaper) | The new wallpaper, if none the wallpaper was removed and the default wallpaper should be used |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updatePeerWallpaper(
	wallpaper_overridden : true,
	peer : $client->peerUser(
		user_id : 3681949265786029130,
	),
	wallpaper : $client->wallPaper(
		id : 2169016156241671417,
		creator : true,
		default : true,
		pattern : true,
		dark : true,
		access_hash : 3789149808172723986,
		slug : 'aFgHVNj3rty1WxDL',
		document : $client->documentEmpty(
			id : -5876727927257980543,
		),
		settings : $client->wallPaperSettings(
			blur : true,
			motion : true,
			background_color : 18,
			second_background_color : 16,
			third_background_color : 70,
			fourth_background_color : 13,
			intensity : 76,
			rotation : 63,
			emoticon : 'Ezu48fGjsL032Ooc',
		),
	),
);
```