# feed.getForYou

**Layer** : 237

```tl
feed.getForYou#33b8e5eb flags:# refresh:flags.1?true query:flags.0?string limit:int = feed.ForYouFeed;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **refresh** | [`flags.1?true`](type/true) | NOTHING |
| **query** | [`flags.0?string`](type/string) | NOTHING |
| <mark>limit</mark> | [`int`](type/int) | NOTHING |

---

## Result

[feed.ForYouFeed](type/feed.ForYouFeed)

---

## Example

```php
$feedForYouFeed = $client->feed->getForYou(
	refresh : true,
	query : 'nqUJRu3yskdQ0lbj',
	limit : 13,
);
```