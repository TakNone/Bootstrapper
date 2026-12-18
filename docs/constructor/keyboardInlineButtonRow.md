# keyboardInlineButtonRow

**Layer** : 237

```tl
keyboardInlineButtonRow#19420af6 buttons:Vector<KeyboardInlineButton> = KeyboardInlineButtonRow;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>buttons</mark> | [`Vector<KeyboardInlineButton>`](type/KeyboardInlineButton) | NOTHING |

---

## Type

[KeyboardInlineButtonRow](type/KeyboardInlineButtonRow)

---

## Example

```php
$keyboardInlineButtonRow = $client->keyboardInlineButtonRow(
	buttons : array(
		$client->keyboardInlineButton(
			style : $client->keyboardButtonStyle(
				bg_primary : true,
				bg_danger : true,
				bg_success : true,
				icon : -3217232392593961255,
			),
			text : 'TmuSLeV1fAD4ZBv0',
			type : $client->inlineButtonTypeUrl(
				url : 'https://docs.liveproto.dev',
			),
		),
	),
);
```