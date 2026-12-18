# inputMediaWidgetId

**Layer** : 237

```tl
inputMediaWidgetId#7c855cb5 flags:# widget_id:long chat_data:flags.0?string = InputMedia;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>widget_id</mark> | [`long`](type/long) | NOTHING |
| **chat_data** | [`flags.0?string`](type/string) | NOTHING |

---

## Type

[InputMedia](type/InputMedia)

---

## Example

```php
$inputMedia = $client->inputMediaWidgetId(
	widget_id : 6519598896031921997,
	chat_data : 'wOC5ZcarXTL7QpN8',
);
```