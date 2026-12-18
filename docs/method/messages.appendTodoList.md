# messages.appendTodoList

**Description** : *Appends one or more items to a todo list &raquo;*

**Layer** : 237

```tl
messages.appendTodoList#21a61057 peer:InputPeer msg_id:int list:Vector<TodoItem> = Updates;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>peer</mark> | [`InputPeer`](type/InputPeer) | Peer where the todo list was posted |
| <mark>msg_id</mark> | [`int`](type/int) | ID of the message with the todo list |
| <mark>list</mark> | [`Vector<TodoItem>`](type/TodoItem) | Items to append |

---

## Result

[Updates](type/Updates)

---

## Possible Errors

| Type | Code | Description |
| :---: | :---: | :--- |
| **MESSAGE_ID_INVALID** | `400` | The provided message id is invalid |
| **PEER_ID_INVALID** | `400` | The provided peer id is invalid |
| **TODO_ITEM_DUPLICATE** | `400` | Duplicate checklist items detected |
| **TODO_NOT_MODIFIED** | `400` | No todo items were specified, so no changes were made to the todo list |

---

## Example

```php
$updates = $client->messages->appendTodoList(
	peer : $client->get_input_peer(peer : '@LiveProtoChat'),
	msg_id : 95,
	list : array(
		$client->todoItem(
			id : 91,
			title : $client->textWithEntities(
				text : 'QbaezA4PF87NyH1K',
				entities : array(
					$client->messageEntityUnknown(
						offset : 0,
						length : 46,
					),
					$client->messageEntityMention(
						offset : 0,
						length : 68,
					),
					$client->messageEntityHashtag(
						offset : 0,
						length : 57,
					),
					$client->messageEntityBotCommand(
						offset : 0,
						length : 95,
					),
					$client->messageEntityUrl(
						offset : 0,
						length : 29,
					),
					$client->messageEntityEmail(
						offset : 0,
						length : 42,
					),
					$client->messageEntityBold(
						offset : 0,
						length : 92,
					),
					$client->messageEntityItalic(
						offset : 0,
						length : 87,
					),
					$client->messageEntityCode(
						offset : 0,
						length : 96,
					),
					$client->messageEntityPre(
						offset : 0,
						length : 0,
						language : 'VvM8PpjbDdYklsuh',
					),
					$client->messageEntityTextUrl(
						offset : 0,
						length : 62,
						url : 'https://docs.liveproto.dev',
					),
					$client->messageEntityMentionName(
						offset : 0,
						length : 46,
						user_id : -6745438568740310834,
					),
					$client->inputMessageEntityMentionName(
						offset : 0,
						length : 100,
						user_id : $client->get_input_user(user : '@TakNone'),
					),
					$client->messageEntityPhone(
						offset : 0,
						length : 38,
					),
					$client->messageEntityCashtag(
						offset : 0,
						length : 3,
					),
					$client->messageEntityUnderline(
						offset : 0,
						length : 51,
					),
					$client->messageEntityStrike(
						offset : 0,
						length : 82,
					),
					$client->messageEntityBankCard(
						offset : 0,
						length : 56,
					),
					$client->messageEntitySpoiler(
						offset : 0,
						length : 77,
					),
					$client->messageEntityCustomEmoji(
						offset : 0,
						length : 81,
						document_id : -6479681739987319344,
					),
					$client->messageEntityBlockquote(
						collapsed : true,
						offset : 0,
						length : 56,
					),
					$client->messageEntityFormattedDate(
						relative : true,
						short_time : true,
						long_time : true,
						short_date : true,
						long_date : true,
						day_of_week : true,
						offset : 0,
						length : 87,
						date : 15,
					),
					$client->messageEntityDiffInsert(
						offset : 0,
						length : 25,
					),
					$client->messageEntityDiffReplace(
						offset : 0,
						length : 55,
						old_text : 'MmARP0H9qgiGeCIY',
					),
					$client->messageEntityDiffDelete(
						offset : 0,
						length : 62,
					),
					$client->messageEntityTonAddress(
						offset : 0,
						length : 18,
					),
				),
			),
		),
	),
);
```