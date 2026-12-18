# account.wallPapers

**Description** : *Installed wallpapers*

**Layer** : 237

```tl
account.wallPapers#cdc3858c hash:long wallpapers:Vector<WallPaper> = account.WallPapers;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>hash</mark> | [`long`](type/long) | Hash used for caching, for more info click here |
| <mark>wallpapers</mark> | [`Vector<WallPaper>`](type/WallPaper) | Wallpapers |

---

## Type

[account.WallPapers](type/account.WallPapers)

---

## Example

```php
$accountWallPapers = $client->account->wallPapers(
	hash : 0,
	wallpapers : array(
		$client->wallPaper(
			id : -215061962228275995,
			creator : true,
			default : true,
			pattern : true,
			dark : true,
			access_hash : 5497491097328232982,
			slug : '3MPB9AUCganlVYe0',
			document : $client->documentEmpty(
				id : 7617017956453756409,
			),
			settings : $client->wallPaperSettings(
				blur : true,
				motion : true,
				background_color : 48,
				second_background_color : 32,
				third_background_color : 48,
				fourth_background_color : 96,
				intensity : 34,
				rotation : 64,
				emoticon : 'uVGXROSMgEIAxiUW',
			),
		),
		$client->wallPaperNoFile(
			id : -8251567993733768825,
			default : true,
			dark : true,
			settings : $client->wallPaperSettings(
				blur : true,
				motion : true,
				background_color : 22,
				second_background_color : 31,
				third_background_color : 21,
				fourth_background_color : 6,
				intensity : 8,
				rotation : 71,
				emoticon : 'qrn4H51zb9oU6pFS',
			),
		),
	),
);
```