# mediaAreaUrl

**Description** : *Represents a URL media area*

**Layer** : 237

```tl
mediaAreaUrl#37381085 coordinates:MediaAreaCoordinates url:string = MediaArea;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>coordinates</mark> | [`MediaAreaCoordinates`](type/MediaAreaCoordinates) | The size and location of the media area corresponding to the URL button on top of the story media |
| <mark>url</mark> | [`string`](type/string) | URL to open when clicked |

---

## Type

[MediaArea](type/MediaArea)

---

## Example

```php
$mediaArea = $client->mediaAreaUrl(
	coordinates : $client->mediaAreaCoordinates(
		x : 213708.3896484375,
		y : -772140.2548828125,
		w : 1147829.6669921875,
		h : 135144.408203125,
		rotation : 203817.1064453125,
		radius : 1309320.6044921875,
	),
	url : 'https://docs.liveproto.dev',
);
```