# feedSourcesSettings

**Layer** : 237

```tl
feedSourcesSettings#13e71cbc flags:# exclude_archive:flags.0?true filter_ids:flags.1?Vector<int> = FeedSourcesSettings;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **exclude_archive** | [`flags.0?true`](type/true) | NOTHING |
| **filter_ids** | [`flags.1?Vector<int>`](type/int) | NOTHING |

---

## Type

[FeedSourcesSettings](type/FeedSourcesSettings)

---

## Example

```php
$feedSourcesSettings = $client->feedSourcesSettings(
	exclude_archive : true,
	filter_ids : array(59),
);
```