# recentMeUrlStickerSet

**Description** : *Recent t\.me stickerset installation URL*

**Layer** : 237

```tl
recentMeUrlStickerSet#bc0a57dc url:string set:StickerSetCovered = RecentMeUrl;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>url</mark> | [`string`](type/string) | t.me URL |
| <mark>set</mark> | [`StickerSetCovered`](type/StickerSetCovered) | Stickerset |

---

## Type

[RecentMeUrl](type/RecentMeUrl)

---

## Example

```php
$recentMeUrl = $client->recentMeUrlStickerSet(
	url : 'https://docs.liveproto.dev',
	set : $client->stickerSetCovered(
		set : $client->stickerSet(
			archived : true,
			official : true,
			masks : true,
			emojis : true,
			text_color : true,
			channel_emoji_status : true,
			creator : true,
			installed_date : 43,
			id : -1935359046669255972,
			access_hash : -1438217170974002101,
			title : 'oJOMXFCtnx7fKNAl',
			short_name : 'WJevP3qHrh8SCQUy',
			thumbs : array(
				$client->photoSizeEmpty(
					type : '4zyLxX527QnMjOKY',
				),
				$client->photoSize(
					type : 'uNYwr6Qy0JEvTRXo',
					w : 55,
					h : 91,
					size : 95,
				),
				$client->photoCachedSize(
					type : '6s2Mg5Ip3QKkTPXY',
					w : 54,
					h : 62,
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoStrippedSize(
					type : 'U2Xaizmc4MowlTQ0',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoSizeProgressive(
					type : 'JkPy3wMKiCF9A5H4',
					w : 1,
					h : 90,
					sizes : array(81),
				),
				$client->photoPathSize(
					type : 'wJ6ZVSrH3GuAkTK2',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
			),
			thumb_dc_id : 14,
			thumb_version : 68,
			thumb_document_id : 3123711309607733540,
			count : 66,
			hash : 0,
		),
		cover : $client->documentEmpty(
			id : 1772706226163577786,
		),
	),
);
```