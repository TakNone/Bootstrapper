# wallet.unstake

**Layer** : 237

```tl
wallet.unstake#f46f432c flags:# withdraw_all:flags.0?true amount:long = wallet.StakingPrepared;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **withdraw_all** | [`flags.0?true`](type/true) | NOTHING |
| <mark>amount</mark> | [`long`](type/long) | NOTHING |

---

## Result

[wallet.StakingPrepared](type/wallet.StakingPrepared)

---

## Example

```php
$walletStakingPrepared = $client->wallet->unstake(
	withdraw_all : true,
	amount : -8775411287486776338,
);
```