# auth.firebasePnvIntent

**Layer** : 237

```tl
auth.firebasePnvIntent#df5ac00c nonce:string digital_credential_payload:string = auth.FirebasePnvIntent;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>nonce</mark> | [`string`](type/string) | NOTHING |
| <mark>digital_credential_payload</mark> | [`string`](type/string) | NOTHING |

---

## Type

[auth.FirebasePnvIntent](type/auth.FirebasePnvIntent)

---

## Example

```php
$authFirebasePnvIntent = $client->auth->firebasePnvIntent(
	nonce : 'T9Wh6NAcZ2jEalwe',
	digital_credential_payload : 'rBKkSMxy9vd0OEWm',
);
```