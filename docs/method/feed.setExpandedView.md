# feed.setExpandedView

**Layer** : 237

```tl
feed.setExpandedView#d09bf9b7 expanded_view:Bool = FeedSettings;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>expanded_view</mark> | [`Bool`](type/Bool) | NOTHING |

---

## Result

[FeedSettings](type/FeedSettings)

---

## Example

```php
$feedSettings = $client->feed->setExpandedView(
	expanded_view : true,
);
```