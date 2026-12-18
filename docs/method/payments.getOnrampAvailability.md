# payments.getOnrampAvailability

**Layer** : 237

```tl
payments.getOnrampAvailability#2ec29951 flags:# provider:string crypto_currency:string base_currency:flags.0?string = OnrampAvailability;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>provider</mark> | [`string`](type/string) | NOTHING |
| <mark>crypto_currency</mark> | [`string`](type/string) | NOTHING |
| **base_currency** | [`flags.0?string`](type/string) | NOTHING |

---

## Result

[OnrampAvailability](type/OnrampAvailability)

---

## Example

```php
$onrampAvailability = $client->payments->getOnrampAvailability(
	provider : 'C6sYm0VxpXw8BbLS',
	crypto_currency : 'QR2Sbt8dHeyhANkj',
	base_currency : '0Jgo98mRCVYycTBl',
);
```