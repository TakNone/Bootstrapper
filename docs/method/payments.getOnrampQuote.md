# payments.getOnrampQuote

**Layer** : 237

```tl
payments.getOnrampQuote#e06645fa flags:# provider:string crypto_currency:string base_currency:string base_amount:flags.0?string crypto_amount:flags.1?string payment_method:flags.2?string = OnrampQuote;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>provider</mark> | [`string`](type/string) | NOTHING |
| <mark>crypto_currency</mark> | [`string`](type/string) | NOTHING |
| <mark>base_currency</mark> | [`string`](type/string) | NOTHING |
| **base_amount** | [`flags.0?string`](type/string) | NOTHING |
| **crypto_amount** | [`flags.1?string`](type/string) | NOTHING |
| **payment_method** | [`flags.2?string`](type/string) | NOTHING |

---

## Result

[OnrampQuote](type/OnrampQuote)

---

## Example

```php
$onrampQuote = $client->payments->getOnrampQuote(
	provider : 'p53vA4mtRKyiO7uH',
	crypto_currency : 'Qmn2yUYwA3WobM8S',
	base_currency : 'TtarmV3LZsQzhE0X',
	base_amount : '2kTsQXujr7t1On5y',
	crypto_amount : 'rv73xVuDIHBMZO2s',
	payment_method : 'i9OzlXAWvkSMdoL7',
);
```