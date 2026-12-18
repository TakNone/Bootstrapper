# feed.setForYouSettings

**Layer** : 237

```tl
feed.setForYouSettings#de270467 flags:# translate_to_lang:flags.0?string do_not_translate_langs:flags.1?Vector<string> = FeedSettings;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **translate_to_lang** | [`flags.0?string`](type/string) | NOTHING |
| **do_not_translate_langs** | [`flags.1?Vector<string>`](type/string) | NOTHING |

---

## Result

[FeedSettings](type/FeedSettings)

---

## Example

```php
$feedSettings = $client->feed->setForYouSettings(
	translate_to_lang : 'EN4OYcghzojTiZ76',
	do_not_translate_langs : array('41Old6Bm90pDoSie'),
);
```