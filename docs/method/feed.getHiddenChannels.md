# feed.getHiddenChannels

**Layer** : 237

```tl
feed.getHiddenChannels#ed7bf82b flags:# query:flags.0?string offset:string limit:int = feed.HiddenChannels;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **query** | [`flags.0?string`](type/string) | NOTHING |
| <mark>offset</mark> | [`string`](type/string) | NOTHING |
| <mark>limit</mark> | [`int`](type/int) | NOTHING |

---

## Result

[feed.HiddenChannels](type/feed.HiddenChannels)

---

## Example

```php
$feedHiddenChannels = $client->feed->getHiddenChannels(
	query : '2XCGtoO5T7b4cVKm',
	offset : 'nGwEXZBoifxQq0aH',
	limit : 87,
);
```