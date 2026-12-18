# payments.getOnrampBaseCurrencies

**Layer** : 237

```tl
payments.getOnrampBaseCurrencies#1c8bedf3 provider:string crypto_currency:string = Vector<string>;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>provider</mark> | [`string`](type/string) | NOTHING |
| <mark>crypto_currency</mark> | [`string`](type/string) | NOTHING |

---

## Result

[Vector<string>](type/string)

---

## Example

```php
$string = $client->payments->getOnrampBaseCurrencies(
	provider : 'TN3zxuYUrZp4R7hH',
	crypto_currency : '3zEwDqAixSeHLrF2',
);
```