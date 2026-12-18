# currencyRate

**Layer** : 237

```tl
currencyRate#30d9743c currency:string rate:double = CurrencyRate;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>currency</mark> | [`string`](type/string) | NOTHING |
| <mark>rate</mark> | [`double`](type/double) | NOTHING |

---

## Type

[CurrencyRate](type/CurrencyRate)

---

## Example

```php
$currencyRate = $client->currencyRate(
	currency : '5zh1tc9NlXKqbQVe',
	rate : 601168.4609375,
);
```