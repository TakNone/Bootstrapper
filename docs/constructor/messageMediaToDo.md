# messageMediaToDo

**Description** : *Represents a todo list &raquo;*

**Layer** : 237

```tl
messageMediaToDo#8a53b014 flags:# todo:TodoList completions:flags.0?Vector<TodoCompletion> = MessageMedia;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>todo</mark> | [`TodoList`](type/TodoList) | The todo list |
| **completions** | [`flags.0?Vector<TodoCompletion>`](type/TodoCompletion) | Completed items |

---

## Type

[MessageMedia](type/MessageMedia)

---

## Example

```php
$messageMedia = $client->messageMediaToDo(
	todo : $client->todoList(
		others_can_append : true,
		others_can_complete : true,
		title : $client->textWithEntities(
			text : '5rROkulDE9hz1JH7',
			entities : array(
				$client->messageEntityUnknown(
					offset : 0,
					length : 30,
				),
				$client->messageEntityMention(
					offset : 0,
					length : 89,
				),
				$client->messageEntityHashtag(
					offset : 0,
					length : 30,
				),
				$client->messageEntityBotCommand(
					offset : 0,
					length : 54,
				),
				$client->messageEntityUrl(
					offset : 0,
					length : 93,
				),
				$client->messageEntityEmail(
					offset : 0,
					length : 30,
				),
				$client->messageEntityBold(
					offset : 0,
					length : 90,
				),
				$client->messageEntityItalic(
					offset : 0,
					length : 100,
				),
				$client->messageEntityCode(
					offset : 0,
					length : 64,
				),
				$client->messageEntityPre(
					offset : 0,
					length : 89,
					language : 's6N53U7ybamWZrXT',
				),
				$client->messageEntityTextUrl(
					offset : 0,
					length : 39,
					url : 'https://docs.liveproto.dev',
				),
				$client->messageEntityMentionName(
					offset : 0,
					length : 49,
					user_id : 3491009674767929579,
				),
				$client->inputMessageEntityMentionName(
					offset : 0,
					length : 30,
					user_id : $client->get_input_user(user : '@TakNone'),
				),
				$client->messageEntityPhone(
					offset : 0,
					length : 27,
				),
				$client->messageEntityCashtag(
					offset : 0,
					length : 15,
				),
				$client->messageEntityUnderline(
					offset : 0,
					length : 51,
				),
				$client->messageEntityStrike(
					offset : 0,
					length : 84,
				),
				$client->messageEntityBankCard(
					offset : 0,
					length : 29,
				),
				$client->messageEntitySpoiler(
					offset : 0,
					length : 61,
				),
				$client->messageEntityCustomEmoji(
					offset : 0,
					length : 68,
					document_id : -6264690174002953393,
				),
				$client->messageEntityBlockquote(
					collapsed : true,
					offset : 0,
					length : 77,
				),
				$client->messageEntityFormattedDate(
					relative : true,
					short_time : true,
					long_time : true,
					short_date : true,
					long_date : true,
					day_of_week : true,
					offset : 0,
					length : 24,
					date : 39,
				),
				$client->messageEntityDiffInsert(
					offset : 0,
					length : 46,
				),
				$client->messageEntityDiffReplace(
					offset : 0,
					length : 83,
					old_text : 't4SWgUrBvfO08zpb',
				),
				$client->messageEntityDiffDelete(
					offset : 0,
					length : 17,
				),
				$client->messageEntityTonAddress(
					offset : 0,
					length : 40,
				),
			),
		),
		list : array(
			$client->todoItem(
				id : 82,
				title : $client->textWithEntities(
					text : 'UgWiXAMx8f7RtcwD',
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
	completions : array(
		$client->todoCompletion(
			id : 78,
			completed_by : $client->peerUser(
				user_id : -5076674829333857396,
			),
			date : 75,
		),
	),
);
```