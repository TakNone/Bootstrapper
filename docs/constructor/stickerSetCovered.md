# stickerSetCovered

**Description** : *Stickerset with a single sticker as preview*

**Layer** : 237

```tl
stickerSetCovered#6410a5d2 set:StickerSet cover:Document = StickerSetCovered;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>set</mark> | [`StickerSet`](type/StickerSet) | Stickerset |
| <mark>cover</mark> | [`Document`](type/Document) | Preview |

---

## Type

[StickerSetCovered](type/StickerSetCovered)

---

## Example

```php
$stickerSetCovered = $client->stickerSetCovered(
	set : $client->stickerSet(
		archived : true,
		official : true,
		masks : true,
		emojis : true,
		text_color : true,
		channel_emoji_status : true,
		creator : true,
		installed_date : 21,
		id : 204738444012974510,
		access_hash : -9011427664013523317,
		title : 'rGKiukf2JwZHd3RA',
		short_name : 'A7Xfqa4oSOQLuDVh',
		thumbs : array(
			$client->photoSizeEmpty(
				type : 'RdpvUPWVsBbJt1hM',
			),
			$client->photoSize(
				type : 'TswBer64bt5RmunM',
				w : 80,
				h : 82,
				size : 96,
			),
			$client->photoCachedSize(
				type : 'j7AZtJXdghwUzVbc',
				w : 80,
				h : 98,
				bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->photoStrippedSize(
				type : 'TPmdw3iIWyjLnfHA',
				bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->photoSizeProgressive(
				type : 'bGO70nWEc6KIvXhR',
				w : 5,
				h : 12,
				sizes : array(31),
			),
			$client->photoPathSize(
				type : 'T3le6NzLx4chMiO8',
				bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
		),
		thumb_dc_id : 28,
		thumb_version : 49,
		thumb_document_id : -7597181518890303930,
		count : 93,
		hash : 0,
	),
	cover : $client->documentEmpty(
		id : 5202474618359228258,
	),
);
```