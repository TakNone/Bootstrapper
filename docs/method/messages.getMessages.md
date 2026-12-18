# messages.getMessages

**Description** : *Returns the list of messages by their IDs*

**Layer** : 237

```tl
messages.getMessages#63c66506 id:Vector<InputMessage> = messages.Messages;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>id</mark> | [`Vector<InputMessage>`](type/InputMessage) | Message ID list |

---

## Result

[messages.Messages](type/messages.Messages)

---

## Possible Errors

| Type | Code | Description |
| :---: | :---: | :--- |
| **MESSAGE_ID_INVALID** | `400` | The provided message id is invalid |
| **MSG_ID_INVALID** | `400` | Invalid message ID provided |

---

## Example

```php
$messagesMessages = $client->messages->getMessages(
	id : array(
		$client->inputMessageID(
			id : 79,
		),
		$client->inputMessageReplyTo(
			id : 92,
		),
		$client->inputMessagePinned(),
		$client->inputMessageCallbackQuery(
			id : 83,
			query_id : 5242265450243832608,
		),
	),
);
```