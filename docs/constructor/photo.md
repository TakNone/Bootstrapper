# photo

**Description** : *Photo*

**Layer** : 237

```tl
photo#fb197a65 flags:# has_stickers:flags.0?true id:long access_hash:long file_reference:bytes date:int sizes:Vector<PhotoSize> video_sizes:flags.1?Vector<VideoSize> dc_id:int = Photo;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **has_stickers** | [`flags.0?true`](type/true) | Whether the photo has mask stickers attached to it |
| <mark>id</mark> | [`long`](type/long) | ID |
| <mark>access_hash</mark> | [`long`](type/long) | Access hash |
| <mark>file_reference</mark> | [`bytes`](type/bytes) | file reference |
| <mark>date</mark> | [`int`](type/int) | Date of upload |
| <mark>sizes</mark> | [`Vector<PhotoSize>`](type/PhotoSize) | Available sizes for download |
| **video_sizes** | [`flags.1?Vector<VideoSize>`](type/VideoSize) | For animated profiles, the MPEG4 videos |
| <mark>dc_id</mark> | [`int`](type/int) | DC ID to use for download |

---

## Type

[Photo](type/Photo)

---

## Example

```php
$photo = $client->photo(
	has_stickers : true,
	id : -4030644420591743445,
	access_hash : -6272308604523990536,
	file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
	date : 48,
	sizes : array(
		$client->photoSizeEmpty(
			type : 'm6UdxGgYrSlH0z7D',
		),
		$client->photoSize(
			type : 'OMjyWFZ8mgBLdIVQ',
			w : 76,
			h : 38,
			size : 64,
		),
		$client->photoCachedSize(
			type : 'b0RHJP9hVlxwDeE1',
			w : 52,
			h : 55,
			bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
		),
		$client->photoStrippedSize(
			type : 'z7rKjqSQ0hv3CyiU',
			bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
		),
		$client->photoSizeProgressive(
			type : 'fTsP8irZX01lCUJv',
			w : 36,
			h : 39,
			sizes : array(81),
		),
		$client->photoPathSize(
			type : 'w2mRBbNe9qOagsTl',
			bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
		),
	),
	video_sizes : array(
		$client->videoSize(
			type : 'HmgjkXVQFI398uNr',
			w : 57,
			h : 75,
			size : 76,
			video_start_ts : 1277313.55859375,
		),
		$client->videoSizeEmojiMarkup(
			emoji_id : 7651762280401199097,
			background_colors : array(90),
		),
		$client->videoSizeStickerMarkup(
			stickerset : $client->inputStickerSetEmpty(),
			sticker_id : -2297829538942415071,
			background_colors : array(36),
		),
	),
	dc_id : 95,
);
```