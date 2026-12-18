# channelAdminLogEventActionChangeWallpaper

**Description** : *The wallpaper was changed*

**Layer** : 237

```tl
channelAdminLogEventActionChangeWallpaper#31bb5d52 prev_value:WallPaper new_value:WallPaper = ChannelAdminLogEventAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>prev_value</mark> | [`WallPaper`](type/WallPaper) | Previous wallpaper |
| <mark>new_value</mark> | [`WallPaper`](type/WallPaper) | New wallpaper |

---

## Type

[ChannelAdminLogEventAction](type/ChannelAdminLogEventAction)

---

## Example

```php
$channelAdminLogEventAction = $client->channelAdminLogEventActionChangeWallpaper(
	prev_value : $client->wallPaper(
		id : -3026747072670862900,
		creator : true,
		default : true,
		pattern : true,
		dark : true,
		access_hash : -6662932571230724388,
		slug : 'uJQKigG2e0sT6MdU',
		document : $client->documentEmpty(
			id : 7233656493979580135,
		),
		settings : $client->wallPaperSettings(
			blur : true,
			motion : true,
			background_color : 45,
			second_background_color : 78,
			third_background_color : 46,
			fourth_background_color : 10,
			intensity : 67,
			rotation : 25,
			emoticon : 'WP5aoSwmB2cfH9b7',
		),
	),
	new_value : $client->wallPaper(
		id : 4758603917016245417,
		creator : true,
		default : true,
		pattern : true,
		dark : true,
		access_hash : 1732594473789405790,
		slug : 'BvcUyDVmW65aJI92',
		document : $client->documentEmpty(
			id : -4718139397847448252,
		),
		settings : $client->wallPaperSettings(
			blur : true,
			motion : true,
			background_color : 12,
			second_background_color : 88,
			third_background_color : 26,
			fourth_background_color : 85,
			intensity : 22,
			rotation : 1,
			emoticon : 'KhEeJtyc9BjluPSZ',
		),
	),
);
```