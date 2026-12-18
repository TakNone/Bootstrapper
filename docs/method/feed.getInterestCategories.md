# feed.getInterestCategories

**Layer** : 237

```tl
feed.getInterestCategories#ba7a1dba hash:long = feed.InterestCategories;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>hash</mark> | [`long`](type/long) | NOTHING |

---

## Result

[feed.InterestCategories](type/feed.InterestCategories)

---

## Example

```php
$feedInterestCategories = $client->feed->getInterestCategories(
	hash : 0,
);
```