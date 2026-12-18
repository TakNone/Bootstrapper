# shareThemeBackdrops

**Layer** : 237

```tl
shareThemeBackdrops#aaeadce0 hash:int backdrops:Vector<ShareThemeBackdropOption> = ShareThemeBackdrops;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>hash</mark> | [`int`](type/int) | NOTHING |
| <mark>backdrops</mark> | [`Vector<ShareThemeBackdropOption>`](type/ShareThemeBackdropOption) | NOTHING |

---

## Type

[ShareThemeBackdrops](type/ShareThemeBackdrops)

---

## Example

```php
$shareThemeBackdrops = $client->shareThemeBackdrops(
	hash : 0,
	backdrops : array(
		$client->shareThemeBackdropOption(
			backdrop_id : 10,
			name : 'PuyM1d39D7YEbJsv',
			center_color : 68,
			edge_color : 64,
			pattern_color : 96,
			text_color : 31,
		),
	),
);
```