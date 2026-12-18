# payments.starGiftOnchainSalePayload

**Layer** : 237

```tl
payments.starGiftOnchainSalePayload#3d1356f0 flags:# gasless_available:flags.0?true nft_address:string amount:long payload:bytes = payments.StarGiftOnchainSalePayload;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **gasless_available** | [`flags.0?true`](type/true) | NOTHING |
| <mark>nft_address</mark> | [`string`](type/string) | NOTHING |
| <mark>amount</mark> | [`long`](type/long) | NOTHING |
| <mark>payload</mark> | [`bytes`](type/bytes) | NOTHING |

---

## Type

[payments.StarGiftOnchainSalePayload](type/payments.StarGiftOnchainSalePayload)

---

## Example

```php
$paymentsStarGiftOnchainSalePayload = $client->payments->starGiftOnchainSalePayload(
	gasless_available : true,
	nft_address : '0mrWeYOJf1PbZCdN',
	amount : 3860156763187689613,
	payload : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
);
```