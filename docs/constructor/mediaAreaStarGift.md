# mediaAreaStarGift

**Description** : *Represents a collectible gift &raquo;*

**Layer** : 237

```tl
mediaAreaStarGift#5787686d coordinates:MediaAreaCoordinates slug:string = MediaArea;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>coordinates</mark> | [`MediaAreaCoordinates`](type/MediaAreaCoordinates) | Coordinates of the media area |
| <mark>slug</mark> | [`string`](type/string) | slug from starGiftUnique.slug, that can be resolved as specified here » |

---

## Type

[MediaArea](type/MediaArea)

---

## Example

```php
$mediaArea = $client->mediaAreaStarGift(
	coordinates : $client->mediaAreaCoordinates(
		x : 1723259.765625,
		y : -2084886.3154296875,
		w : 775149.36328125,
		h : -955400.291015625,
		rotation : 1600744.4501953125,
		radius : -1366584.29296875,
	),
	slug : 'mDhrIxP6kB9qUeaS',
);
```