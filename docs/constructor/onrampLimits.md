# onrampLimits

**Layer** : 237

```tl
onrampLimits#7be2677e base_currency:string base_min_amount:string base_max_amount:string crypto_min_amount:string crypto_max_amount:string payment_method:string = OnrampLimits;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>base_currency</mark> | [`string`](type/string) | NOTHING |
| <mark>base_min_amount</mark> | [`string`](type/string) | NOTHING |
| <mark>base_max_amount</mark> | [`string`](type/string) | NOTHING |
| <mark>crypto_min_amount</mark> | [`string`](type/string) | NOTHING |
| <mark>crypto_max_amount</mark> | [`string`](type/string) | NOTHING |
| <mark>payment_method</mark> | [`string`](type/string) | NOTHING |

---

## Type

[OnrampLimits](type/OnrampLimits)

---

## Example

```php
$onrampLimits = $client->onrampLimits(
	base_currency : 'ly9TFYqbvJoCL3KR',
	base_min_amount : 'eCux1ai7ljIFSwZb',
	base_max_amount : 'WGV3vhKE91Htc28R',
	crypto_min_amount : 'lNEBgesRDIUcb3Mx',
	crypto_max_amount : 'uVtEWXC8DMrHIdz3',
	payment_method : 'vCcgGAHU1Y5VOFpx',
);
```