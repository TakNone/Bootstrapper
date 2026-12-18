# walletOnchainGiftActionOfferCreate

**Layer** : 237

```tl
walletOnchainGiftActionOfferCreate#e50fd20e flags:# offer_address:string counterparty_address:flags.0?string price:long amount:long service_fee:long expires_at:flags.1?int = WalletOnchainGiftAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>offer_address</mark> | [`string`](type/string) | NOTHING |
| **counterparty_address** | [`flags.0?string`](type/string) | NOTHING |
| <mark>price</mark> | [`long`](type/long) | NOTHING |
| <mark>amount</mark> | [`long`](type/long) | NOTHING |
| <mark>service_fee</mark> | [`long`](type/long) | NOTHING |
| **expires_at** | [`flags.1?int`](type/int) | NOTHING |

---

## Type

[WalletOnchainGiftAction](type/WalletOnchainGiftAction)

---

## Example

```php
$walletOnchainGiftAction = $client->walletOnchainGiftActionOfferCreate(
	offer_address : 'x1aIKXC7l83SrsjQ',
	counterparty_address : 'mliX38nDMBEc5hup',
	price : -7721777964764149614,
	amount : -5612900963528152515,
	service_fee : 6546989780544574609,
	expires_at : 37,
);
```