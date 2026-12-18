# account.confirmSimBind

**Layer** : 237

```tl
account.confirmSimBind#6dbb3e3e flags:# phone_code_hash:string phone_code:string sim:flags.0?InputSimInfo = Updates;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>phone_code_hash</mark> | [`string`](type/string) | NOTHING |
| <mark>phone_code</mark> | [`string`](type/string) | NOTHING |
| **sim** | [`flags.0?InputSimInfo`](type/InputSimInfo) | NOTHING |

---

## Result

[Updates](type/Updates)

---

## Example

```php
$updates = $client->account->confirmSimBind(
	phone_code_hash : '+1234567890',
	phone_code : '+1234567890',
	sim : $client->inputSimInfo(
		ambiguous : true,
		subscription_id : 58,
		carrier : 'YXvzcVeoUAOZ9CBu',
		ios_token : 'fqdH9TZ0zjWPIen8',
	),
);
```