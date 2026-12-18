# walletOnchainGiftActionOfferDecline

**Layer** : 237

```tl
walletOnchainGiftActionOfferDecline#c5a854ec flags:# offer_address:string counterparty_address:flags.0?string price:flags.1?long refund_amount:long = WalletOnchainGiftAction;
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

---

## Type

[WalletOnchainGiftAction](type/WalletOnchainGiftAction)

---

## Example

```php
$walletOnchainGiftAction = $client->walletOnchainGiftActionOfferDecline(
	offer_address : '8thvYbsPMx6JpcjE',
	counterparty_address : 'vfgJ2OP7qBkXIwWm',
	price : 9121509169719459621,
	refund_amount : 5714394203866910019,
);
```