# updateBotShippingQuery

**Description** : *This object contains information about an incoming shipping query*

**Layer** : 237

```tl
updateBotShippingQuery#b5aefd7d query_id:long user_id:long payload:bytes shipping_address:PostAddress = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>query_id</mark> | [`long`](type/long) | Unique query identifier |
| <mark>user_id</mark> | [`long`](type/long) | User who sent the query |
| <mark>payload</mark> | [`bytes`](type/bytes) | Bot specified invoice payload |
| <mark>shipping_address</mark> | [`PostAddress`](type/PostAddress) | User specified shipping address |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateBotShippingQuery(
	query_id : 7170140747012622572,
	user_id : 556199059010752022,
	payload : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
	shipping_address : $client->postAddress(
		street_line1 : '92Z7MXKzCu4pfHSs',
		street_line2 : 'TDiFEjqL01htbWvC',
		city : 'LQ3eDGlx0BvUsd7N',
		state : 'SuNQ1fEBjyTJCxls',
		country_iso2 : 'PZe2AWH7MDXFv0nN',
		post_code : 'wQSTdCfVogmErDxZ',
	),
);
```