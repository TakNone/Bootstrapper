# mediaAreaChannelPost

**Description** : *Represents a channel post*

**Layer** : 237

```tl
mediaAreaChannelPost#770416af coordinates:MediaAreaCoordinates channel_id:long msg_id:int = MediaArea;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>coordinates</mark> | [`MediaAreaCoordinates`](type/MediaAreaCoordinates) | The size and location of the media area corresponding to the location sticker on top of the story media |
| <mark>channel_id</mark> | [`long`](type/long) | The channel that posted the message |
| <mark>msg_id</mark> | [`int`](type/int) | ID of the channel message |

---

## Type

[MediaArea](type/MediaArea)

---

## Example

```php
$mediaArea = $client->mediaAreaChannelPost(
	coordinates : $client->mediaAreaCoordinates(
		x : 1069620.8935546875,
		y : 1132942.390625,
		w : -826860.6552734375,
		h : 1220598.04296875,
		rotation : 1529298.056640625,
		radius : -1132955.345703125,
	),
	channel_id : 8664847554014957455,
	msg_id : 48,
);
```