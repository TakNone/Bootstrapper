# walletOnchainGiftActionOfferCancel

**Layer** : 237

```tl
walletOnchainGiftActionOfferCancel#65c8b78d flags:# offer_address:string counterparty_address:flags.0?string price:flags.1?long refund_amount:long fine:flags.2?long = WalletOnchainGiftAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>offer_address</mark> | [`string`](type/string) | NOTHING |
| **counterparty_address** | [`flags.0?string`](type/string) | NOTHING |
| **price** | [`flags.1?long`](type/long) | NOTHING |
| <mark>refund_amount</mark> | [`long`](type/long) | NOTHING |
| **fine** | [`flags.2?long`](type/long) | NOTHING |

---

## Type

[WalletOnchainGiftAction](type/WalletOnchainGiftAction)

---

## Example

```php
$walletOnchainGiftAction = $client->walletOnchainGiftActionOfferCancel(
	offer_address : 'UpajfrWRAv2yPC9F',
	counterparty_address : 'DEYzgpre1RXAfv68',
	price : -4472563109853488209,
	refund_amount : 8089171944964464132,
	fine : -1959295562159060760,
);
```