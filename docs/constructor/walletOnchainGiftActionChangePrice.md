# walletOnchainGiftActionChangePrice

**Layer** : 237

```tl
walletOnchainGiftActionChangePrice#480a59bd flags:# old_price:flags.0?long new_price:long = WalletOnchainGiftAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **old_price** | [`flags.0?long`](type/long) | NOTHING |
| <mark>new_price</mark> | [`long`](type/long) | NOTHING |

---

## Type

[WalletOnchainGiftAction](type/WalletOnchainGiftAction)

---

## Example

```php
$walletOnchainGiftAction = $client->walletOnchainGiftActionChangePrice(
	old_price : 7256913141200926635,
	new_price : -4387769067857943509,
);
```