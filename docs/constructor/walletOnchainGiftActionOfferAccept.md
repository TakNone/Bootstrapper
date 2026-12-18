# walletOnchainGiftActionOfferAccept

**Layer** : 237

```tl
walletOnchainGiftActionOfferAccept#f4d60e48 flags:# buyer:flags.0?true offer_address:string counterparty_address:string price:long service_fee:long = WalletOnchainGiftAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **buyer** | [`flags.0?true`](type/true) | NOTHING |
| <mark>offer_address</mark> | [`string`](type/string) | NOTHING |
| <mark>counterparty_address</mark> | [`string`](type/string) | NOTHING |
| <mark>price</mark> | [`long`](type/long) | NOTHING |
| <mark>service_fee</mark> | [`long`](type/long) | NOTHING |

---

## Type

[WalletOnchainGiftAction](type/WalletOnchainGiftAction)

---

## Example

```php
$walletOnchainGiftAction = $client->walletOnchainGiftActionOfferAccept(
	buyer : true,
	offer_address : 'HpLzOdxjoUQY4NXE',
	counterparty_address : 'xoMO52PgknU9fJiF',
	price : -7076165037569751451,
	service_fee : 7879340520727808511,
);
```