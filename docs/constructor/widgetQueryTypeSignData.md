# widgetQueryTypeSignData

**Layer** : 237

```tl
widgetQueryTypeSignData#192047dc wallet:UserWallet sign_data:DataJSON = WidgetQueryType;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>wallet</mark> | [`UserWallet`](type/UserWallet) | NOTHING |
| <mark>sign_data</mark> | [`DataJSON`](type/DataJSON) | NOTHING |

---

## Type

[WidgetQueryType](type/WidgetQueryType)

---

## Example

```php
$widgetQueryType = $client->widgetQueryTypeSignData(
	wallet : $client->userWallet(
		address : 'o8yaMrLDe4AXCYig',
		balance : 4254314342309663646,
		public_key : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
		state_init : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
	),
	sign_data : $client->dataJSON(
		data : '9ypejcQGPrWoxtgq',
	),
);
```