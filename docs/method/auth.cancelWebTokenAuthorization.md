# auth.cancelWebTokenAuthorization

**Layer** : 237

```tl
auth.cancelWebTokenAuthorization#490dada1 web_auth_token:string = Bool;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>web_auth_token</mark> | [`string`](type/string) | NOTHING |

---

## Result

[Bool](type/Bool)

---

## Example

```php
$bool = $client->auth->cancelWebTokenAuthorization(
	web_auth_token : 'OAv6SLG7xhiXTd2y',
);
```