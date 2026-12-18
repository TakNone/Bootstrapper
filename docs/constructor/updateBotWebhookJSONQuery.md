# updateBotWebhookJSONQuery

**Description** : *A new incoming query; for bots only*

**Layer** : 237

```tl
updateBotWebhookJSONQuery#9b9240a6 query_id:long data:DataJSON timeout:int = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>query_id</mark> | [`long`](type/long) | Query identifier |
| <mark>data</mark> | [`DataJSON`](type/DataJSON) | Query data |
| <mark>timeout</mark> | [`int`](type/int) | Query timeout |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateBotWebhookJSONQuery(
	query_id : 3128606248979037924,
	data : $client->dataJSON(
		data : 'VE3LfHZKxt8GdTUQ',
	),
	timeout : 79,
);
```