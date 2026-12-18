# messages.widgetPublicData

**Layer** : 237

```tl
messages.widgetPublicData#4493bff hash:long data:string period:int = messages.WidgetPublicData;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>hash</mark> | [`long`](type/long) | NOTHING |
| <mark>data</mark> | [`string`](type/string) | NOTHING |
| <mark>period</mark> | [`int`](type/int) | NOTHING |

---

## Type

[messages.WidgetPublicData](type/messages.WidgetPublicData)

---

## Example

```php
$messagesWidgetPublicData = $client->messages->widgetPublicData(
	hash : 0,
	data : 'XbyGjghS2Yx86rmw',
	period : 75,
);
```