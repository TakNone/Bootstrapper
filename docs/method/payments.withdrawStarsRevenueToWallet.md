# payments.withdrawStarsRevenueToWallet

**Layer** : 237

```tl
payments.withdrawStarsRevenueToWallet#5717e709 flags:# ton:flags.0?true peer:InputPeer amount:flags.1?long tmp_password:bytes = Bool;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **ton** | [`flags.0?true`](type/true) | NOTHING |
| <mark>peer</mark> | [`InputPeer`](type/InputPeer) | NOTHING |
| **amount** | [`flags.1?long`](type/long) | NOTHING |
| <mark>tmp_password</mark> | [`bytes`](type/bytes) | NOTHING |

---

## Result

[Bool](type/Bool)

---

## Example

```php
$bool = $client->payments->withdrawStarsRevenueToWallet(
	ton : true,
	peer : $client->get_input_peer(peer : '@LiveProtoChat'),
	amount : 202944041123144352,
	tmp_password : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
);
```