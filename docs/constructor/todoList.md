# todoList

**Description** : *Represents a todo list &raquo;*

**Layer** : 237

```tl
todoList#49b92a26 flags:# others_can_append:flags.0?true others_can_complete:flags.1?true title:TextWithEntities list:Vector<TodoItem> = TodoList;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **others_can_append** | [`flags.0?true`](type/true) | If set, users different from the creator of the list can append items to the list |
| **others_can_complete** | [`flags.1?true`](type/true) | If set, users different from the creator of the list can complete items in the list |
| <mark>title</mark> | [`TextWithEntities`](type/TextWithEntities) | Title of the todo list, maximum length equal to todo_title_length_max » |
| <mark>list</mark> | [`Vector<TodoItem>`](type/TodoItem) | Items of the list |

---

## Type

[TodoList](type/TodoList)

---

## Example

```php
$todoList = $client->todoList(
	others_can_append : true,
	others_can_complete : true,
	title : $client->textWithEntities(
		text : 'jJxagKf1Mu6F5wC8',
		entities : array(
			$client->messageEntityUnknown(
				offset : 0,
				length : 76,
			),
			$client->messageEntityMention(
				offset : 0,
				length : 61,
			),
			$client->messageEntityHashtag(
				offset : 0,
				length : 40,
			),
			$client->messageEntityBotCommand(
				offset : 0,
				length : 89,
			),
			$client->messageEntityUrl(
				offset : 0,
				length : 11,
			),
			$client->messageEntityEmail(
				offset : 0,
				length : 9,
			),
			$client->messageEntityBold(
				offset : 0,
				length : 36,
			),
			$client->messageEntityItalic(
				offset : 0,
				length : 92,
			),
			$client->messageEntityCode(
				offset : 0,
				length : 39,
			),
			$client->messageEntityPre(
				offset : 0,
				length : 42,
				language : 'wfe6Bg71XOJEzVtG',
			),
			$client->messageEntityTextUrl(
				offset : 0,
				length : 15,
				url : 'https://docs.liveproto.dev',
			),
			$client->messageEntityMentionName(
				offset : 0,
				length : 78,
				user_id : 8228307617843960032,
			),
			$client->inputMessageEntityMentionName(
				offset : 0,
				length : 29,
				user_id : $client->get_input_user(user : '@TakNone'),
			),
			$client->messageEntityPhone(
				offset : 0,
				length : 48,
			),
			$client->messageEntityCashtag(
				offset : 0,
				length : 26,
			),
			$client->messageEntityUnderline(
				offset : 0,
				length : 43,
			),
			$client->messageEntityStrike(
				offset : 0,
				length : 30,
			),
			$client->messageEntityBankCard(
				offset : 0,
				length : 64,
			),
			$client->messageEntitySpoiler(
				offset : 0,
				length : 52,
			),
			$client->messageEntityCustomEmoji(
				offset : 0,
				length : 3,
				document_id : 5516829035493977175,
			),
			$client->messageEntityBlockquote(
				collapsed : true,
				offset : 0,
				length : 49,
			),
			$client->messageEntityFormattedDate(
				relative : true,
				short_time : true,
				long_time : true,
				short_date : true,
				long_date : true,
				day_of_week : true,
				offset : 0,
				length : 58,
				date : 13,
			),
			$client->messageEntityDiffInsert(
				offset : 0,
				length : 78,
			),
			$client->messageEntityDiffReplace(
				offset : 0,
				length : 55,
				old_text : 'VhsfZCUSqG0ERuov',
			),
			$client->messageEntityDiffDelete(
				offset : 0,
				length : 4,
			),
			$client->messageEntityTonAddress(
				offset : 0,
				length : 31,
			),
		),
	),
	list : array(
		$client->todoItem(
			id : 50,
			title : $client->textWithEntities(
				text : 'nZSkPJ5Li1BwTg34',
				entities : array(
					$client->messageEntityUnknown(
						offset : 0,
						length : 26,
					),
					$client->messageEntityMention(
						offset : 0,
						length : 51,
					),
					$client->messageEntityHashtag(
						offset : 0,
						length : 2,
					),
					$client->messageEntityBotCommand(
						offset : 0,
						length : 20,
					),
					$client->messageEntityUrl(
						offset : 0,
						length : 78,
					),
					$client->messageEntityEmail(
						offset : 0,
						length : 59,
					),
					$client->messageEntityBold(
						offset : 0,
						length : 11,
					),
					$client->messageEntityItalic(
						offset : 0,
						length : 74,
					),
					$client->messageEntityCode(
						offset : 0,
						length : 30,
					),
					$client->messageEntityPre(
						offset : 0,
						length : 86,
						language : 'lubeLmGvOP6S4Iog',
					),
					$client->messageEntityTextUrl(
						offset : 0,
						length : 81,
						url : 'https://docs.liveproto.dev',
					),
					$client->messageEntityMentionName(
						offset : 0,
						length : 72,
						user_id : 4210612162962120630,
					),
					$client->inputMessageEntityMentionName(
						offset : 0,
						length : 43,
						user_id : $client->get_input_user(user : '@TakNone'),
					),
					$client->messageEntityPhone(
						offset : 0,
						length : 99,
					),
					$client->messageEntityCashtag(
						offset : 0,
						length : 14,
					),
					$client->messageEntityUnderline(
						offset : 0,
						length : 56,
					),
					$client->messageEntityStrike(
						offset : 0,
						length : 25,
					),
					$client->messageEntityBankCard(
						offset : 0,
						length : 60,
					),
					$client->messageEntitySpoiler(
						offset : 0,
						length : 98,
					),
					$client->messageEntityCustomEmoji(
						offset : 0,
						length : 33,
						document_id : -4789252874775416250,
					),
					$client->messageEntityBlockquote(
						collapsed : true,
						offset : 0,
						length : 15,
					),
					$client->messageEntityFormattedDate(
						relative : true,
						short_time : true,
						long_time : true,
						short_date : true,
						long_date : true,
						day_of_week : true,
						offset : 0,
						length : 85,
						date : 48,
					),
					$client->messageEntityDiffInsert(
						offset : 0,
						length : 6,
					),
					$client->messageEntityDiffReplace(
						offset : 0,
						length : 21,
						old_text : '9ZV4sn0ISX8dAOBo',
					),
					$client->messageEntityDiffDelete(
						offset : 0,
						length : 71,
					),
					$client->messageEntityTonAddress(
						offset : 0,
						length : 78,
					),
				),
			),
		),
	),
);
```