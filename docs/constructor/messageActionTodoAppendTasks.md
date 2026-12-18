# messageActionTodoAppendTasks

**Description** : *Items were appended to the todo list &raquo;*

**Layer** : 237

```tl
messageActionTodoAppendTasks#c7edbc83 list:Vector<TodoItem> = MessageAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>list</mark> | [`Vector<TodoItem>`](type/TodoItem) | Appended items |

---

## Type

[MessageAction](type/MessageAction)

---

## Example

```php
$messageAction = $client->messageActionTodoAppendTasks(
	list : array(
		$client->todoItem(
			id : 64,
			title : $client->textWithEntities(
				text : 'c7LgrKtj43mixHbs',
				entities : array(
					$client->messageEntityUnknown(
						offset : 0,
						length : 4,
					),
					$client->messageEntityMention(
						offset : 0,
						length : 31,
					),
					$client->messageEntityHashtag(
						offset : 0,
						length : 27,
					),
					$client->messageEntityBotCommand(
						offset : 0,
						length : 32,
					),
					$client->messageEntityUrl(
						offset : 0,
						length : 40,
					),
					$client->messageEntityEmail(
						offset : 0,
						length : 75,
					),
					$client->messageEntityBold(
						offset : 0,
						length : 99,
					),
					$client->messageEntityItalic(
						offset : 0,
						length : 87,
					),
					$client->messageEntityCode(
						offset : 0,
						length : 3,
					),
					$client->messageEntityPre(
						offset : 0,
						length : 72,
						language : 'gARzdTtZlsNrqSWn',
					),
					$client->messageEntityTextUrl(
						offset : 0,
						length : 45,
						url : 'https://docs.liveproto.dev',
					),
					$client->messageEntityMentionName(
						offset : 0,
						length : 33,
						user_id : -8225109630927157112,
					),
					$client->inputMessageEntityMentionName(
						offset : 0,
						length : 13,
						user_id : $client->get_input_user(user : '@TakNone'),
					),
					$client->messageEntityPhone(
						offset : 0,
						length : 86,
					),
					$client->messageEntityCashtag(
						offset : 0,
						length : 61,
					),
					$client->messageEntityUnderline(
						offset : 0,
						length : 18,
					),
					$client->messageEntityStrike(
						offset : 0,
						length : 24,
					),
					$client->messageEntityBankCard(
						offset : 0,
						length : 2,
					),
					$client->messageEntitySpoiler(
						offset : 0,
						length : 90,
					),
					$client->messageEntityCustomEmoji(
						offset : 0,
						length : 63,
						document_id : -18047022120508747,
					),
					$client->messageEntityBlockquote(
						collapsed : true,
						offset : 0,
						length : 88,
					),
					$client->messageEntityFormattedDate(
						relative : true,
						short_time : true,
						long_time : true,
						short_date : true,
						long_date : true,
						day_of_week : true,
						offset : 0,
						length : 1,
						date : 28,
					),
					$client->messageEntityDiffInsert(
						offset : 0,
						length : 2,
					),
					$client->messageEntityDiffReplace(
						offset : 0,
						length : 45,
						old_text : '8nxIC0pbEJR5MwWH',
					),
					$client->messageEntityDiffDelete(
						offset : 0,
						length : 49,
					),
					$client->messageEntityTonAddress(
						offset : 0,
						length : 71,
					),
				),
			),
		),
	),
);
```