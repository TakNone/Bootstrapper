# messages.editInlineBotMessageWidgetData

**Layer** : 237

```tl
messages.editInlineBotMessageWidgetData#6396ce2b flags:# id:InputBotInlineMessageID public_data:flags.0?string chat_data:flags.1?string = Bool;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>id</mark> | [`InputBotInlineMessageID`](type/InputBotInlineMessageID) | NOTHING |
| **public_data** | [`flags.0?string`](type/string) | NOTHING |
| **chat_data** | [`flags.1?string`](type/string) | NOTHING |

---

## Result

[Bool](type/Bool)

---

## Example

```php
$bool = $client->messages->editInlineBotMessageWidgetData(
	id : $client->inputBotInlineMessageID(
		dc_id : 15,
		id : -3516981778980406310,
		access_hash : 4497400679260201853,
	),
	public_data : 'ytdhHan28JlvjePG',
	chat_data : '74jmPt3dNSKTiZ0C',
);
```