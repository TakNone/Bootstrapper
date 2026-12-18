# feed.setSelectedTab

**Layer** : 237

```tl
feed.setSelectedTab#fc22dbd8 open_added:Bool = FeedSettings;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>open_added</mark> | [`Bool`](type/Bool) | NOTHING |

---

## Result

[FeedSettings](type/FeedSettings)

---

## Example

```php
$feedSettings = $client->feed->setSelectedTab(
	open_added : true,
);
```