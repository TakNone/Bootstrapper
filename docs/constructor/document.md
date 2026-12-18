# document

**Description** : *Document*

**Layer** : 237

```tl
document#8fd4c4d8 flags:# id:long access_hash:long file_reference:bytes date:int mime_type:string size:long thumbs:flags.0?Vector<PhotoSize> video_thumbs:flags.1?Vector<VideoSize> dc_id:int attributes:Vector<DocumentAttribute> = Document;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>id</mark> | [`long`](type/long) | Document ID |
| <mark>access_hash</mark> | [`long`](type/long) | Check sum, dependent on document ID |
| <mark>file_reference</mark> | [`bytes`](type/bytes) | File reference |
| <mark>date</mark> | [`int`](type/int) | Creation date |
| <mark>mime_type</mark> | [`string`](type/string) | MIME type |
| <mark>size</mark> | [`long`](type/long) | Size |
| **thumbs** | [`flags.0?Vector<PhotoSize>`](type/PhotoSize) | Thumbnails |
| **video_thumbs** | [`flags.1?Vector<VideoSize>`](type/VideoSize) | Video thumbnails |
| <mark>dc_id</mark> | [`int`](type/int) | DC ID |
| <mark>attributes</mark> | [`Vector<DocumentAttribute>`](type/DocumentAttribute) | Attributes |

---

## Type

[Document](type/Document)

---

## Example

```php
$document = $client->document(
	id : -1975276392823350856,
	access_hash : 5796259910211583175,
	file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
	date : 88,
	mime_type : 'crsEUnJl5DM6b2Wa',
	size : -4578662703236617781,
	thumbs : array(
		$client->photoSizeEmpty(
			type : 'mAPpCSkHyUaoOb54',
		),
		$client->photoSize(
			type : '0Bpx9sym7NYUwhWC',
			w : 69,
			h : 7,
			size : 36,
		),
		$client->photoCachedSize(
			type : 'fTcWwjNJOGH27Fuv',
			w : 9,
			h : 54,
			bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
		),
		$client->photoStrippedSize(
			type : '8IE5qshXZfHkQD0B',
			bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
		),
		$client->photoSizeProgressive(
			type : 'iSwR98EarV6nCzuZ',
			w : 92,
			h : 84,
			sizes : array(2),
		),
		$client->photoPathSize(
			type : 'ns3Xc0t14vO6zpMi',
			bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
		),
	),
	video_thumbs : array(
		$client->videoSize(
			type : 'PZFtJCsQjEiRyaIr',
			w : 95,
			h : 86,
			size : 18,
			video_start_ts : -629089.5986328125,
		),
		$client->videoSizeEmojiMarkup(
			emoji_id : 6621468763330105839,
			background_colors : array(68),
		),
		$client->videoSizeStickerMarkup(
			stickerset : $client->inputStickerSetEmpty(),
			sticker_id : 124368224869508856,
			background_colors : array(63),
		),
	),
	dc_id : 8,
	attributes : array(
		$client->documentAttributeImageSize(
			w : 44,
			h : 93,
		),
		$client->documentAttributeAnimated(),
		$client->documentAttributeSticker(
			mask : true,
			alt : 'adxF4oqc1GkCwmtP',
			stickerset : $client->inputStickerSetEmpty(),
			mask_coords : $client->maskCoords(
				n : 30,
				x : 1886756.384765625,
				y : 1512524.9130859375,
				zoom : -139932.845703125,
			),
		),
		$client->documentAttributeVideo(
			round_message : true,
			supports_streaming : true,
			nosound : true,
			duration : 1634881.041015625,
			w : 42,
			h : 75,
			preload_prefix_size : 53,
			video_start_ts : -1980992.6005859375,
			video_codec : 'tz9WX85E1lT0rV7Y',
		),
		$client->documentAttributeAudio(
			voice : true,
			duration : 33,
			title : 'wTzynEVxseurgcdH',
			performer : 'p9gFbu6R7HzUPn4W',
			waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
		),
		$client->documentAttributeFilename(
			file_name : 'pXLiygFrZ1kz8GdU',
		),
		$client->documentAttributeHasStickers(),
		$client->documentAttributeCustomEmoji(
			free : true,
			text_color : true,
			alt : 'zX2E8kOx4t5T6Nbo',
			stickerset : $client->inputStickerSetEmpty(),
		),
	),
);
```