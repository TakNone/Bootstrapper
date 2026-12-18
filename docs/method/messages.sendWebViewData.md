# messages.sendWebViewData

**Description** : *Used by the user to relay data from an opened reply keyboard bot mini app to the bot that owns it*

**Layer** : 237

```tl
messages.sendWebViewData#dc0242c8 bot:InputUser random_id:long button_text:string data:string = Updates;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>bot</mark> | [`InputUser`](type/InputUser) | Bot that owns the web app |
| <mark>random_id</mark> | [`long`](type/long) | Unique client message ID to prevent duplicate sending of the same event. See here » for more info on random ID deduplication and updateMessageID mapping |
| <mark>button_text</mark> | [`string`](type/string) | Text of the keyboardButtonSimpleWebView that was pressed to open the web app |
| <mark>data</mark> | [`string`](type/string) | Data to relay to the bot, obtained from a web_app_data_send JS event |

---

## Result

[Updates](type/Updates)

---

## Possible Errors

| Type | Code | Description |
| :---: | :---: | :--- |
| **BOT_INVALID** | `400` | This is not a valid bot |

---

## Example

```php
$updates = $client->messages->sendWebViewData(
	bot : $client->get_input_user(user : '@TakNone'),
	random_id : -7865741842277373392,
	button_text : 'gJTMEzXG83WDqSb6',
	data : '0K4LJEbFpho1dzSl',
);
```