# wallet.stake

**Layer** : 237

```tl
wallet.stake#321d6b4f flags:# stake_all:flags.0?true amount:long = wallet.StakingPrepared;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **stake_all** | [`flags.0?true`](type/true) | NOTHING |
| <mark>amount</mark> | [`long`](type/long) | NOTHING |

---

## Result

[wallet.StakingPrepared](type/wallet.StakingPrepared)

---

## Example

```php
$walletStakingPrepared = $client->wallet->stake(
	stake_all : true,
	amount : -6259853901974765435,
);
```