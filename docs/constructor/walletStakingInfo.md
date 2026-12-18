# walletStakingInfo

**Layer** : 237

```tl
walletStakingInfo#77f36bf3 flags:# halted:flags.0?true deposits_closed:flags.1?true apr:double staked:long available:long pending_ton:long round_closes_at:int = wallet.StakingInfo;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **halted** | [`flags.0?true`](type/true) | NOTHING |
| **deposits_closed** | [`flags.1?true`](type/true) | NOTHING |
| <mark>apr</mark> | [`double`](type/double) | NOTHING |
| <mark>staked</mark> | [`long`](type/long) | NOTHING |
| <mark>available</mark> | [`long`](type/long) | NOTHING |
| <mark>pending_ton</mark> | [`long`](type/long) | NOTHING |
| <mark>round_closes_at</mark> | [`int`](type/int) | NOTHING |

---

## Type

[wallet.StakingInfo](type/wallet.StakingInfo)

---

## Example

```php
$walletStakingInfo = $client->walletStakingInfo(
	halted : true,
	deposits_closed : true,
	apr : 1529014.4287109375,
	staked : 4103938468228862597,
	available : -6674994486573847963,
	pending_ton : -3620083341992866668,
	round_closes_at : 54,
);
```