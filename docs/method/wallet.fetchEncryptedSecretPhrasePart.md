# wallet.fetchEncryptedSecretPhrasePart

**Layer** : 237

```tl
wallet.fetchEncryptedSecretPhrasePart#f53925cf token:string public_key:bytes = wallet.EncryptedSecretPhrasePart;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>token</mark> | [`string`](type/string) | NOTHING |
| <mark>public_key</mark> | [`bytes`](type/bytes) | NOTHING |

---

## Result

[wallet.EncryptedSecretPhrasePart](type/wallet.EncryptedSecretPhrasePart)

---

## Example

```php
$walletEncryptedSecretPhrasePart = $client->wallet->fetchEncryptedSecretPhrasePart(
	token : '1vVrjqiQ0CBId6UP',
	public_key : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
);
```