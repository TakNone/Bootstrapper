# walletOnchainGiftActionOfferExpire

**Layer** : 237

```tl
walletOnchainGiftActionOfferExpire#da858ed0 flags:# offer_address:string counterparty_address:flags.0?string price:flags.1?long refund_amount:long = WalletOnchainGiftAction;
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
$walletOnchainGiftAction = $client->walletOnchainGiftActionOfferExpire(
	offer_address : 'HbhdkrXpegt1jYGU',
	counterparty_address : '8bYzZuav4xHm9XiT',
	price : -3700539840170137906,
	refund_amount : 5708739644878519984,
);
```