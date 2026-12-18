# feed.interestCategories

**Layer** : 237

```tl
feed.interestCategories#ecb62fa0 categories:Vector<feed.InterestCategory> selected:Vector<int> = feed.InterestCategories;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>categories</mark> | [`Vector<feed.InterestCategory>`](type/feed.InterestCategory) | NOTHING |
| <mark>selected</mark> | [`Vector<int>`](type/int) | NOTHING |

---

## Type

[feed.InterestCategories](type/feed.InterestCategories)

---

## Example

```php
$feedInterestCategories = $client->feed->interestCategories(
	categories : array(
		$client->feed->interestCategory(
			id : 73,
			title : 'BfwyHGjiWKN1kFzP',
			emoji : 'Ps2HqXizmRnYlbV0',
			emoji_document_id : 3549252564901110930,
		),
	),
	selected : array(62),
);
```