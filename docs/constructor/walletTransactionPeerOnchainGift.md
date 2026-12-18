# walletTransactionPeerOnchainGift

**Layer** : 237

```tl
walletTransactionPeerOnchainGift#4af4aff8 action:WalletOnchainGiftAction = WalletTransactionPeer;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>action</mark> | [`WalletOnchainGiftAction`](type/WalletOnchainGiftAction) | NOTHING |

---

## Type

[WalletTransactionPeer](type/WalletTransactionPeer)

---

## Example

```php
$walletTransactionPeer = $client->walletTransactionPeerOnchainGift(
	action : $client->walletOnchainGiftActionBuy(),
);
```