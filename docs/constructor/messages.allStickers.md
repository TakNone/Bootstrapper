# messages.allStickers

**Description** : *Info about all installed stickers*

**Layer** : 237

```tl
messages.allStickers#cdbbcebb hash:long sets:Vector<StickerSet> = messages.AllStickers;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>hash</mark> | [`long`](type/long) | Hash used for caching, for more info click here |
| <mark>sets</mark> | [`Vector<StickerSet>`](type/StickerSet) | All stickersets |

---

## Type

[messages.AllStickers](type/messages.AllStickers)

---

## Example

```php
$messagesAllStickers = $client->messages->allStickers(
	hash : 0,
	sets : array(
		$client->stickerSet(
			archived : true,
			official : true,
			masks : true,
			emojis : true,
			text_color : true,
			channel_emoji_status : true,
			creator : true,
			installed_date : 96,
			id : -5299054937283340389,
			access_hash : -18325728998318562,
			title : 'RMjkwpOoUEBIvy0x',
			short_name : 'X37uZzId1wpMxsK5',
			thumbs : array(
				$client->photoSizeEmpty(
					type : 'bKeXto5hLCI2qJUn',
				),
				$client->photoSize(
					type : 'rfQBcMkpXWZguqwA',
					w : 88,
					h : 32,
					size : 81,
				),
				$client->photoCachedSize(
					type : 'jaSRWuVEq2wCgFmx',
					w : 84,
					h : 0,
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoStrippedSize(
					type : 'mZqrfk4nIoLBv5Ps',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoSizeProgressive(
					type : 'CchZ7HnwFor2yMGD',
					w : 7,
					h : 11,
					sizes : array(78),
				),
				$client->photoPathSize(
					type : 'Uz2HxT3B7qvZcX5F',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
			),
			thumb_dc_id : 70,
			thumb_version : 86,
			thumb_document_id : -9163683549411047879,
			count : 28,
			hash : 0,
		),
	),
);
```