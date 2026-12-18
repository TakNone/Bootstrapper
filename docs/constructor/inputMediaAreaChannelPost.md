# inputMediaAreaChannelPost

**Description** : *Represents a channel post*

**Layer** : 237

```tl
inputMediaAreaChannelPost#2271f2bf coordinates:MediaAreaCoordinates channel:InputChannel msg_id:int = MediaArea;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>coordinates</mark> | [`MediaAreaCoordinates`](type/MediaAreaCoordinates) | The size and location of the media area corresponding to the location sticker on top of the story media |
| <mark>channel</mark> | [`InputChannel`](type/InputChannel) | The channel that posted the message |
| <mark>msg_id</mark> | [`int`](type/int) | ID of the channel message |

---

## Type

[MediaArea](type/MediaArea)

---

## Example

```php
$mediaArea = $client->inputMediaAreaChannelPost(
	coordinates : $client->mediaAreaCoordinates(
		x : 707687.734375,
		y : 872859.6171875,
		w : 1488676.126953125,
		h : -1021693.830078125,
		rotation : 943949.400390625,
		radius : 124322.357421875,
	),
	channel : $client->get_input_channel(channel : '@LiveProto'),
	msg_id : 9,
);
```