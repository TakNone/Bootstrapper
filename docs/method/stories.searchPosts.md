# stories.searchPosts

**Description** : *Globally search for stories using a hashtag or a location media area, see here &raquo; for more info on the full flow*

**Layer** : 237

```tl
stories.searchPosts#d1810907 flags:# hashtag:flags.0?string area:flags.1?MediaArea peer:flags.2?InputPeer offset:string limit:int = stories.FoundStories;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **hashtag** | [`flags.0?string`](type/string) | Hashtag (without the #) |
| **area** | [`flags.1?MediaArea`](type/MediaArea) | A mediaAreaGeoPoint or a mediaAreaVenue.  Note mediaAreaGeoPoint areas may be searched only if they have an associated address |
| **peer** | [`flags.2?InputPeer`](type/InputPeer) | If set, returns only stories posted by this peer |
| <mark>offset</mark> | [`string`](type/string) | Offset for pagination: initially an empty string, then the next_offset from the previously returned stories.foundStories |
| <mark>limit</mark> | [`int`](type/int) | Maximum number of results to return, see pagination |

---

## Result

[stories.FoundStories](type/stories.FoundStories)

---

## Possible Errors

| Type | Code | Description |
| :---: | :---: | :--- |
| **HASHTAG_INVALID** | `400` | The specified hashtag is invalid |

---

## Example

```php
$storiesFoundStories = $client->stories->searchPosts(
	hashtag : 'yjhOor2ZVF931p0n',
	area : $client->mediaAreaVenue(
		coordinates : $client->mediaAreaCoordinates(
			x : -1486578.1533203125,
			y : -354282.32421875,
			w : -1148834.9736328125,
			h : 391188.78125,
			rotation : 1589780.7158203125,
			radius : 1005597.9560546875,
		),
		geo : $client->geoPointEmpty(),
		title : 'YhyjkLFc2rEmlbAi',
		address : '9xFbhfEo3CVNZYTG',
		provider : 'NbnzoxdXDI1kyuPE',
		venue_id : 'J1Oji8UzbaWAxhXn',
		venue_type : 'lKehXADYSVpg89cj',
	),
	peer : $client->get_input_peer(peer : '@LiveProtoChat'),
	offset : 'DBs27qCVYzyfMrbv',
	limit : 18,
);
```