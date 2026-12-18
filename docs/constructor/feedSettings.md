# feedSettings

**Layer** : 237

```tl
feedSettings#721251fe flags:# exclude_archive:flags.0?true open_added:flags.1?true expanded_view:flags.4?true filter_ids:Vector<int> for_you_translate_to_lang:flags.2?string for_you_do_not_translate_langs:flags.3?Vector<string> = FeedSettings;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **exclude_archive** | [`flags.0?true`](type/true) | NOTHING |
| **open_added** | [`flags.1?true`](type/true) | NOTHING |
| **expanded_view** | [`flags.4?true`](type/true) | NOTHING |
| <mark>filter_ids</mark> | [`Vector<int>`](type/int) | NOTHING |
| **for_you_translate_to_lang** | [`flags.2?string`](type/string) | NOTHING |
| **for_you_do_not_translate_langs** | [`flags.3?Vector<string>`](type/string) | NOTHING |

---

## Type

[FeedSettings](type/FeedSettings)

---

## Example

```php
$feedSettings = $client->feedSettings(
	exclude_archive : true,
	open_added : true,
	expanded_view : true,
	filter_ids : array(100),
	for_you_translate_to_lang : 'kSVhBjJuKax2RFGm',
	for_you_do_not_translate_langs : array('scb58WrSLtD7mYMi'),
);
```