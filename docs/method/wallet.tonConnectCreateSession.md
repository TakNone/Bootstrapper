# wallet.tonConnectCreateSession

**Layer** : 237

```tl
wallet.tonConnectCreateSession#cc931046 dapp_client_id:string manifest_url:string = TonConnectSession;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>dapp_client_id</mark> | [`string`](type/string) | NOTHING |
| <mark>manifest_url</mark> | [`string`](type/string) | NOTHING |

---

## Result

[TonConnectSession](type/TonConnectSession)

---

## Example

```php
$tonConnectSession = $client->wallet->tonConnectCreateSession(
	dapp_client_id : 'ZpKzbmCsy7cX2FQU',
	manifest_url : 'https://docs.liveproto.dev',
);
```