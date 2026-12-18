# payments.currencyRates

**Layer** : 237

```tl
payments.currencyRates#bbcce4c2 rates:Vector<CurrencyRate> = payments.CurrencyRates;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>rates</mark> | [`Vector<CurrencyRate>`](type/CurrencyRate) | NOTHING |

---

## Type

[payments.CurrencyRates](type/payments.CurrencyRates)

---

## Example

```php
$paymentsCurrencyRates = $client->payments->currencyRates(
	rates : array(
		$client->currencyRate(
			currency : 'Y9VGyrPh2j4atqm8',
			rate : 1901095.1787109375,
		),
	),
);
```