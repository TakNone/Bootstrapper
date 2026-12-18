# messageActionPollAppendAnswer

**Description** : *A new answer option was added to an open\-answer poll &raquo;*

**Layer** : 237

```tl
messageActionPollAppendAnswer#9da1cd6c answer:PollAnswer = MessageAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>answer</mark> | [`PollAnswer`](type/PollAnswer) | The answer that was added |

---

## Type

[MessageAction](type/MessageAction)

---

## Example

```php
$messageAction = $client->messageActionPollAppendAnswer(
	answer : $client->pollAnswer(
		text : $client->textWithEntities(
			text : 'fT7yKsdVin9mDRSX',
			entities : array(
				$client->messageEntityUnknown(
					offset : 0,
					length : 58,
				),
				$client->messageEntityMention(
					offset : 0,
					length : 47,
				),
				$client->messageEntityHashtag(
					offset : 0,
					length : 6,
				),
				$client->messageEntityBotCommand(
					offset : 0,
					length : 71,
				),
				$client->messageEntityUrl(
					offset : 0,
					length : 93,
				),
				$client->messageEntityEmail(
					offset : 0,
					length : 24,
				),
				$client->messageEntityBold(
					offset : 0,
					length : 44,
				),
				$client->messageEntityItalic(
					offset : 0,
					length : 45,
				),
				$client->messageEntityCode(
					offset : 0,
					length : 39,
				),
				$client->messageEntityPre(
					offset : 0,
					length : 98,
					language : 'CDFAam7EuGVbzsnK',
				),
				$client->messageEntityTextUrl(
					offset : 0,
					length : 69,
					url : 'https://docs.liveproto.dev',
				),
				$client->messageEntityMentionName(
					offset : 0,
					length : 73,
					user_id : 1131385917833525307,
				),
				$client->inputMessageEntityMentionName(
					offset : 0,
					length : 40,
					user_id : $client->get_input_user(user : '@TakNone'),
				),
				$client->messageEntityPhone(
					offset : 0,
					length : 40,
				),
				$client->messageEntityCashtag(
					offset : 0,
					length : 20,
				),
				$client->messageEntityUnderline(
					offset : 0,
					length : 19,
				),
				$client->messageEntityStrike(
					offset : 0,
					length : 24,
				),
				$client->messageEntityBankCard(
					offset : 0,
					length : 90,
				),
				$client->messageEntitySpoiler(
					offset : 0,
					length : 43,
				),
				$client->messageEntityCustomEmoji(
					offset : 0,
					length : 24,
					document_id : -7497577097819172714,
				),
				$client->messageEntityBlockquote(
					collapsed : true,
					offset : 0,
					length : 73,
				),
				$client->messageEntityFormattedDate(
					relative : true,
					short_time : true,
					long_time : true,
					short_date : true,
					long_date : true,
					day_of_week : true,
					offset : 0,
					length : 25,
					date : 30,
				),
				$client->messageEntityDiffInsert(
					offset : 0,
					length : 13,
				),
				$client->messageEntityDiffReplace(
					offset : 0,
					length : 13,
					old_text : 'lGBmsQ6XdcgupoEz',
				),
				$client->messageEntityDiffDelete(
					offset : 0,
					length : 60,
				),
				$client->messageEntityTonAddress(
					offset : 0,
					length : 85,
				),
			),
		),
		option : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
		media : $client->messageMediaEmpty(),
		added_by : $client->peerUser(
			user_id : -8103735619495995094,
		),
		date : 27,
	),
);
```