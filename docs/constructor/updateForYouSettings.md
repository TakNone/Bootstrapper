# updateForYouSettings

**Layer** : 237

```tl
updateForYouSettings#b61725ae settings:FeedSettings = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>settings</mark> | [`FeedSettings`](type/FeedSettings) | NOTHING |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateForYouSettings(
	settings : $client->feedSettings(
		exclude_archive : true,
		open_added : true,
		expanded_view : true,
		filter_ids : array(15),
		for_you_translate_to_lang : 'GNctaW6eysdkHjI1',
		for_you_do_not_translate_langs : array('2JFw9i6WGfhunsqR'),
	),
);
```