# walletStakingPrepared

**Layer** : 237

```tl
walletStakingPrepared#3ea23faf destination:string value:long body:bytes = wallet.StakingPrepared;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>destination</mark> | [`string`](type/string) | NOTHING |
| <mark>value</mark> | [`long`](type/long) | NOTHING |
| <mark>body</mark> | [`bytes`](type/bytes) | NOTHING |

---

## Type

[wallet.StakingPrepared](type/wallet.StakingPrepared)

---

## Example

```php
$walletStakingPrepared = $client->walletStakingPrepared(
	destination : 'UOS8E2zXDfYlgtPA',
	value : 895475534034533103,
	body : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
);
```