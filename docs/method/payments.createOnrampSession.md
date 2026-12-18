# payments.createOnrampSession

**Layer** : 237

```tl
payments.createOnrampSession#a2197cf6 flags:# provider:string crypto_currency:string address:string payment_method:flags.0?string base_currency:flags.1?string base_amount:flags.2?string memo:flags.3?string theme:flags.4?string success_return_url:flags.5?string fail_return_url:flags.6?string crypto_amount:flags.7?string = OnrampSession;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>provider</mark> | [`string`](type/string) | NOTHING |
| <mark>crypto_currency</mark> | [`string`](type/string) | NOTHING |
| <mark>address</mark> | [`string`](type/string) | NOTHING |
| **payment_method** | [`flags.0?string`](type/string) | NOTHING |
| **base_currency** | [`flags.1?string`](type/string) | NOTHING |
| **base_amount** | [`flags.2?string`](type/string) | NOTHING |
| **memo** | [`flags.3?string`](type/string) | NOTHING |
| **theme** | [`flags.4?string`](type/string) | NOTHING |
| **success_return_url** | [`flags.5?string`](type/string) | NOTHING |
| **fail_return_url** | [`flags.6?string`](type/string) | NOTHING |
| **crypto_amount** | [`flags.7?string`](type/string) | NOTHING |

---

## Result

[OnrampSession](type/OnrampSession)

---

## Example

```php
$onrampSession = $client->payments->createOnrampSession(
	provider : '93lp7qBxojQLTM81',
	crypto_currency : 'oQSax4WmUDzgEyZ0',
	address : 'UNej2xHQ1tTlvc8K',
	payment_method : '1CgPVsTO9LvZdaqJ',
	base_currency : '87oBnRWHxr6bYuSt',
	base_amount : '3EdqJDjwGfxsA0PO',
	memo : 'GEXYDVkr5zgKeFOa',
	theme : 'QUVuAgMTN21shiSq',
	success_return_url : 'https://docs.liveproto.dev',
	fail_return_url : 'https://docs.liveproto.dev',
	crypto_amount : 'O6Kva5w9jPGWLUkc',
);
```