# inputMediaTodo

**Description** : *Creates a todo list &raquo;*

**Layer** : 237

```tl
inputMediaTodo#9fc55fde todo:TodoList = InputMedia;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>todo</mark> | [`TodoList`](type/TodoList) | The todo list |

---

## Type

[InputMedia](type/InputMedia)

---

## Example

```php
$inputMedia = $client->inputMediaTodo(
	todo : $client->todoList(
		others_can_append : true,
		others_can_complete : true,
		title : $client->textWithEntities(
			text : 'HY5RtF2JMnjLXDwd',
			entities : array(
				$client->messageEntityUnknown(
					offset : 0,
					length : 30,
				),
				$client->messageEntityMention(
					offset : 0,
					length : 0,
				),
				$client->messageEntityHashtag(
					offset : 0,
					length : 0,
				),
				$client->messageEntityBotCommand(
					offset : 0,
					length : 90,
				),
				$client->messageEntityUrl(
					offset : 0,
					length : 41,
				),
				$client->messageEntityEmail(
					offset : 0,
					length : 49,
				),
				$client->messageEntityBold(
					offset : 0,
					length : 24,
				),
				$client->messageEntityItalic(
					offset : 0,
					length : 79,
				),
				$client->messageEntityCode(
					offset : 0,
					length : 51,
				),
				$client->messageEntityPre(
					offset : 0,
					length : 8,
					language : 'wm19YjrPOtE4Cak2',
				),
				$client->messageEntityTextUrl(
					offset : 0,
					length : 21,
					url : 'https://docs.liveproto.dev',
				),
				$client->messageEntityMentionName(
					offset : 0,
					length : 62,
					user_id : 2855584671415181740,
				),
				$client->inputMessageEntityMentionName(
					offset : 0,
					length : 0,
					user_id : $client->get_input_user(user : '@TakNone'),
				),
				$client->messageEntityPhone(
					offset : 0,
					length : 56,
				),
				$client->messageEntityCashtag(
					offset : 0,
					length : 36,
				),
				$client->messageEntityUnderline(
					offset : 0,
					length : 60,
				),
				$client->messageEntityStrike(
					offset : 0,
					length : 72,
				),
				$client->messageEntityBankCard(
					offset : 0,
					length : 43,
				),
				$client->messageEntitySpoiler(
					offset : 0,
					length : 44,
				),
				$client->messageEntityCustomEmoji(
					offset : 0,
					length : 30,
					document_id : -6050690720586946772,
				),
				$client->messageEntityBlockquote(
					collapsed : true,
					offset : 0,
					length : 23,
				),
				$client->messageEntityFormattedDate(
					relative : true,
					short_time : true,
					long_time : true,
					short_date : true,
					long_date : true,
					day_of_week : true,
					offset : 0,
					length : 27,
					date : 5,
				),
				$client->messageEntityDiffInsert(
					offset : 0,
					length : 45,
				),
				$client->messageEntityDiffReplace(
					offset : 0,
					length : 69,
					old_text : 'URS6NE4HwuFOfhn0',
				),
				$client->messageEntityDiffDelete(
					offset : 0,
					length : 36,
				),
				$client->messageEntityTonAddress(
					offset : 0,
					length : 12,
				),
			),
		),
		list : array(
			$client->todoItem(
				id : 3,
				title : $client->textWithEntities(
					text : 'vj467ILwatQCP5qF',
					entities : array(
						$client->messageEntityUnknown(...),
						$client->messageEntityMention(...),
						$client->messageEntityHashtag(...),
						$client->messageEntityBotCommand(...),
						$client->messageEntityUrl(...),
						$client->messageEntityEmail(...),
						$client->messageEntityBold(...),
						$client->messageEntityItalic(...),
						$client->messageEntityCode(...),
						$client->messageEntityPre(...),
						$client->messageEntityTextUrl(...),
						$client->messageEntityMentionName(...),
						$client->inputMessageEntityMentionName(...),
						$client->messageEntityPhone(...),
						$client->messageEntityCashtag(...),
						$client->messageEntityUnderline(...),
						$client->messageEntityStrike(...),
						$client->messageEntityBankCard(...),
						$client->messageEntitySpoiler(...),
						$client->messageEntityCustomEmoji(...),
						$client->messageEntityBlockquote(...),
						$client->messageEntityFormattedDate(...),
						$client->messageEntityDiffInsert(...),
						$client->messageEntityDiffReplace(...),
						$client->messageEntityDiffDelete(...),
						$client->messageEntityTonAddress(...),
					),
				),
			),
		),
	),
);
```