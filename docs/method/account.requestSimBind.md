# account.requestSimBind

**Layer** : 237

```tl
account.requestSimBind#8fc93f87 settings:CodeSettings = auth.SentCode;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>settings</mark> | [`CodeSettings`](type/CodeSettings) | NOTHING |

---

## Result

[auth.SentCode](type/auth.SentCode)

---

## Example

```php
$authSentCode = $client->account->requestSimBind(
	settings : $client->codeSettings(
		allow_flashcall : true,
		current_number : true,
		allow_app_hash : true,
		allow_missed_call : true,
		allow_firebase : true,
		unknown_number : true,
		logout_tokens : array("\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f"),
		token : 'kHKQZj9RxwYfa0Gd',
		app_sandbox : true,
	),
);
```