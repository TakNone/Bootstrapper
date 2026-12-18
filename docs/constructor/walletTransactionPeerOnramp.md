# walletTransactionPeerOnramp

**Layer** : 237

```tl
walletTransactionPeerOnramp#e595186e flags:# address:string domain:flags.0?string provider_name:string = WalletTransactionPeer;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>address</mark> | [`string`](type/string) | NOTHING |
| **domain** | [`flags.0?string`](type/string) | NOTHING |
| <mark>provider_name</mark> | [`string`](type/string) | NOTHING |

---

## Type

[WalletTransactionPeer](type/WalletTransactionPeer)

---

## Example

```php
$walletTransactionPeer = $client->walletTransactionPeerOnramp(
	address : '9rhOWH3vIQwaDC1f',
	domain : 'vqDQcGBfr02gkhjp',
	provider_name : 'IijavpndbRFDEc0Q',
);
```