# stickerSetNoCovered

**Description** : *Just the stickerset information, with no previews*

**Layer** : 237

```tl
stickerSetNoCovered#77b15d1c set:StickerSet = StickerSetCovered;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>set</mark> | [`StickerSet`](type/StickerSet) | Stickerset information |

---

## Type

[StickerSetCovered](type/StickerSetCovered)

---

## Example

```php
$stickerSetCovered = $client->stickerSetNoCovered(
	set : $client->stickerSet(
		archived : true,
		official : true,
		masks : true,
		emojis : true,
		text_color : true,
		channel_emoji_status : true,
		creator : true,
		installed_date : 35,
		id : 241103151593644913,
		access_hash : -4527456053197162516,
		title : 'Uu2jOhMDqHvgz7ac',
		short_name : 'd5JgCuNGiKv6MS7O',
		thumbs : array(
			$client->photoSizeEmpty(
				type : 'sPDqbWunrhvfc1OS',
			),
			$client->photoSize(
				type : 'Y4v1c6WSeViBuAkm',
				w : 48,
				h : 12,
				size : 41,
			),
			$client->photoCachedSize(
				type : 'MN5AOr6RpzHJqTa1',
				w : 66,
				h : 7,
				bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->photoStrippedSize(
				type : 'I1XAzYND8VPG93kd',
				bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->photoSizeProgressive(
				type : 'wzqmRdP3XpE6U5IK',
				w : 93,
				h : 78,
				sizes : array(6),
			),
			$client->photoPathSize(
				type : 'gPmFyL2sANGTkoQ1',
				bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
		),
		thumb_dc_id : 95,
		thumb_version : 80,
		thumb_document_id : 2463381833233115074,
		count : 23,
		hash : 0,
	),
);
```