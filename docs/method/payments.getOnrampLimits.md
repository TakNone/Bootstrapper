# payments.getOnrampLimits

**Layer** : 237

```tl
payments.getOnrampLimits#80e851fd flags:# provider:string crypto_currency:string base_currency:string payment_method:flags.0?string = OnrampLimits;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>provider</mark> | [`string`](type/string) | NOTHING |
| <mark>crypto_currency</mark> | [`string`](type/string) | NOTHING |
| <mark>base_currency</mark> | [`string`](type/string) | NOTHING |
| **payment_method** | [`flags.0?string`](type/string) | NOTHING |

---

## Result

[OnrampLimits](type/OnrampLimits)

---

## Example

```php
$onrampLimits = $client->payments->getOnrampLimits(
	provider : 'ShrzTXcWoZGKDHJR',
	crypto_currency : 'RI10DCuqU6XgtJYL',
	base_currency : '4RV93sTf5zv1ZeKW',
	payment_method : 'YjqBA4usO8mNJafr',
);
```