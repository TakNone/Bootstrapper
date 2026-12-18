# feed.setInterestCategories

**Layer** : 237

```tl
feed.setInterestCategories#9f2958dc category_ids:Vector<int> = Bool;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>category_ids</mark> | [`Vector<int>`](type/int) | NOTHING |

---

## Result

[Bool](type/Bool)

---

## Example

```php
$bool = $client->feed->setInterestCategories(
	category_ids : array(97),
);
```