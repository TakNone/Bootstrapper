# onrampQuote

**Layer** : 237

```tl
onrampQuote#7a8011e9 base_currency:string base_amount:string crypto_currency:string crypto_amount:string crypto_price:string fee_amount:string extra_fee_amount:string network_fee_amount:string total_amount:string payment_method:string expires_date:int = OnrampQuote;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>base_currency</mark> | [`string`](type/string) | NOTHING |
| <mark>base_amount</mark> | [`string`](type/string) | NOTHING |
| <mark>crypto_currency</mark> | [`string`](type/string) | NOTHING |
| <mark>crypto_amount</mark> | [`string`](type/string) | NOTHING |
| <mark>crypto_price</mark> | [`string`](type/string) | NOTHING |
| <mark>fee_amount</mark> | [`string`](type/string) | NOTHING |
| <mark>extra_fee_amount</mark> | [`string`](type/string) | NOTHING |
| <mark>network_fee_amount</mark> | [`string`](type/string) | NOTHING |
| <mark>total_amount</mark> | [`string`](type/string) | NOTHING |
| <mark>payment_method</mark> | [`string`](type/string) | NOTHING |
| <mark>expires_date</mark> | [`int`](type/int) | NOTHING |

---

## Type

[OnrampQuote](type/OnrampQuote)

---

## Example

```php
$onrampQuote = $client->onrampQuote(
	base_currency : '6CrJNtsUeZVkHd0O',
	base_amount : 'MgYDaVBcqTLiHb6h',
	crypto_currency : '8nUEzWej1A2PTVOl',
	crypto_amount : '2cFsXg4u1pMDlQVi',
	crypto_price : 'DgdVTer7KFxSn2H5',
	fee_amount : 'GufamX5ngbHvBiWs',
	extra_fee_amount : 'DUYVkw0nogcIF1PH',
	network_fee_amount : 'aIBZsh8S2gTkbitQ',
	total_amount : 'Iz9gAJkVH7BsLPrv',
	payment_method : 'Zy3duesN2Tbtkmla',
	expires_date : 68,
);
```