# updateBotProfileWidgetData

**Layer** : 237

```tl
updateBotProfileWidgetData#e8c61aa8 bot_id:long chat_data:string = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>bot_id</mark> | [`long`](type/long) | NOTHING |
| <mark>chat_data</mark> | [`string`](type/string) | NOTHING |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateBotProfileWidgetData(
	bot_id : 2527836292529977871,
	chat_data : 'dYEfDNq1s4typn07',
);
```