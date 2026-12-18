# mediaAreaWeather

**Description** : *Represents a weather widget &raquo;*

**Layer** : 237

```tl
mediaAreaWeather#49a6549c coordinates:MediaAreaCoordinates emoji:string temperature_c:double color:int = MediaArea;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>coordinates</mark> | [`MediaAreaCoordinates`](type/MediaAreaCoordinates) | The size and location of the media area corresponding to the widget on top of the story media |
| <mark>emoji</mark> | [`string`](type/string) | Weather emoji, should be rendered as an animated emoji |
| <mark>temperature_c</mark> | [`double`](type/double) | Temperature in degrees Celsius |
| <mark>color</mark> | [`int`](type/int) | ARGB background color |

---

## Type

[MediaArea](type/MediaArea)

---

## Example

```php
$mediaArea = $client->mediaAreaWeather(
	coordinates : $client->mediaAreaCoordinates(
		x : 1628230.7216796875,
		y : 943908.3017578125,
		w : -685300.154296875,
		h : 706739.2392578125,
		rotation : 1395840.5751953125,
		radius : 612104.4541015625,
	),
	emoji : 'w84VQYb0B3zLGtri',
	temperature_c : 1731535.541015625,
	color : 18,
);
```