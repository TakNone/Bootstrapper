# walletTransactionPeerStaking

**Layer** : 237

```tl
walletTransactionPeerStaking#9f7783f7 action:WalletStakingAction = WalletTransactionPeer;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>action</mark> | [`WalletStakingAction`](type/WalletStakingAction) | NOTHING |

---

## Type

[WalletTransactionPeer](type/WalletTransactionPeer)

---

## Example

```php
$walletTransactionPeer = $client->walletTransactionPeerStaking(
	action : $client->walletStakingActionDeposit(),
);
```