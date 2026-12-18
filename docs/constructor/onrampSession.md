# onrampSession

**Layer** : 237

```tl
onrampSession#d1e42e24 provider:string session_id:string url:string expires_date:int = OnrampSession;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>provider</mark> | [`string`](type/string) | NOTHING |
| <mark>session_id</mark> | [`string`](type/string) | NOTHING |
| <mark>url</mark> | [`string`](type/string) | NOTHING |
| <mark>expires_date</mark> | [`int`](type/int) | NOTHING |

---

## Type

[OnrampSession](type/OnrampSession)

---

## Example

```php
$onrampSession = $client->onrampSession(
	provider : 'rbM6vLZgyqoPh13u',
	session_id : 'fBAXotI97y1WqHek',
	url : 'https://docs.liveproto.dev',
	expires_date : 66,
);
```