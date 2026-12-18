# messageActionPollDeleteAnswer

**Description** : *An answer option was removed from an open\-answer poll &raquo;*

**Layer** : 237

```tl
messageActionPollDeleteAnswer#399674dc answer:PollAnswer = MessageAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>answer</mark> | [`PollAnswer`](type/PollAnswer) | The answer that was removed |

---

## Type

[MessageAction](type/MessageAction)

---

## Example

```php
$messageAction = $client->messageActionPollDeleteAnswer(
	answer : $client->pollAnswer(
		text : $client->textWithEntities(
			text : 'MORsmoPfJCtb1ypG',
			entities : array(
				$client->messageEntityUnknown(
					offset : 0,
					length : 89,
				),
				$client->messageEntityMention(
					offset : 0,
					length : 1,
				),
				$client->messageEntityHashtag(
					offset : 0,
					length : 71,
				),
				$client->messageEntityBotCommand(
					offset : 0,
					length : 46,
				),
				$client->messageEntityUrl(
					offset : 0,
					length : 39,
				),
				$client->messageEntityEmail(
					offset : 0,
					length : 96,
				),
				$client->messageEntityBold(
					offset : 0,
					length : 37,
				),
				$client->messageEntityItalic(
					offset : 0,
					length : 45,
				),
				$client->messageEntityCode(
					offset : 0,
					length : 90,
				),
				$client->messageEntityPre(
					offset : 0,
					length : 40,
					language : 'kuOYsgcXnEl0fIxt',
				),
				$client->messageEntityTextUrl(
					offset : 0,
					length : 13,
					url : 'https://docs.liveproto.dev',
				),
				$client->messageEntityMentionName(
					offset : 0,
					length : 79,
					user_id : -4733554822662495430,
				),
				$client->inputMessageEntityMentionName(
					offset : 0,
					length : 49,
					user_id : $client->get_input_user(user : '@TakNone'),
				),
				$client->messageEntityPhone(
					offset : 0,
					length : 63,
				),
				$client->messageEntityCashtag(
					offset : 0,
					length : 26,
				),
				$client->messageEntityUnderline(
					offset : 0,
					length : 98,
				),
				$client->messageEntityStrike(
					offset : 0,
					length : 41,
				),
				$client->messageEntityBankCard(
					offset : 0,
					length : 35,
				),
				$client->messageEntitySpoiler(
					offset : 0,
					length : 6,
				),
				$client->messageEntityCustomEmoji(
					offset : 0,
					length : 6,
					document_id : -2897145011305887024,
				),
				$client->messageEntityBlockquote(
					collapsed : true,
					offset : 0,
					length : 75,
				),
				$client->messageEntityFormattedDate(
					relative : true,
					short_time : true,
					long_time : true,
					short_date : true,
					long_date : true,
					day_of_week : true,
					offset : 0,
					length : 43,
					date : 76,
				),
				$client->messageEntityDiffInsert(
					offset : 0,
					length : 86,
				),
				$client->messageEntityDiffReplace(
					offset : 0,
					length : 45,
					old_text : 'Vvz0QGaYBjEwZHgF',
				),
				$client->messageEntityDiffDelete(
					offset : 0,
					length : 38,
				),
				$client->messageEntityTonAddress(
					offset : 0,
					length : 50,
				),
			),
		),
		option : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
		media : $client->messageMediaEmpty(),
		added_by : $client->peerUser(
			user_id : -7338833577219768161,
		),
		date : 38,
	),
);
```