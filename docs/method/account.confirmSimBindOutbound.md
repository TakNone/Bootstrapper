# account.confirmSimBindOutbound

**Layer** : 237

```tl
account.confirmSimBindOutbound#f5e5a683 token:string = Updates;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>token</mark> | [`string`](type/string) | NOTHING |

---

## Result

[Updates](type/Updates)

---

## Example

```php
$updates = $client->account->confirmSimBindOutbound(
	token : 'Pv3ipa6uYgdKhO5c',
);
```