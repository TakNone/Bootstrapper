# textWithEntities

**Description** : *Styled text with message entities*

**Layer** : 237

```tl
textWithEntities#751f3146 text:string entities:Vector<MessageEntity> = TextWithEntities;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>text</mark> | [`string`](type/string) | Text |
| <mark>entities</mark> | [`Vector<MessageEntity>`](type/MessageEntity) | Message entities for styled text |

---

## Type

[TextWithEntities](type/TextWithEntities)

---

## Example

```php
$textWithEntities = $client->textWithEntities(
	text : 'cNyLsIVnKxhUP5Ou',
	entities : array(
		$client->messageEntityUnknown(
			offset : 0,
			length : 18,
		),
		$client->messageEntityMention(
			offset : 0,
			length : 14,
		),
		$client->messageEntityHashtag(
			offset : 0,
			length : 13,
		),
		$client->messageEntityBotCommand(
			offset : 0,
			length : 72,
		),
		$client->messageEntityUrl(
			offset : 0,
			length : 5,
		),
		$client->messageEntityEmail(
			offset : 0,
			length : 62,
		),
		$client->messageEntityBold(
			offset : 0,
			length : 13,
		),
		$client->messageEntityItalic(
			offset : 0,
			length : 68,
		),
		$client->messageEntityCode(
			offset : 0,
			length : 49,
		),
		$client->messageEntityPre(
			offset : 0,
			length : 74,
			language : 'WEgAIBuH6pS09ekM',
		),
		$client->messageEntityTextUrl(
			offset : 0,
			length : 22,
			url : 'https://docs.liveproto.dev',
		),
		$client->messageEntityMentionName(
			offset : 0,
			length : 70,
			user_id : 242651189468016405,
		),
		$client->inputMessageEntityMentionName(
			offset : 0,
			length : 89,
			user_id : $client->get_input_user(user : '@TakNone'),
		),
		$client->messageEntityPhone(
			offset : 0,
			length : 57,
		),
		$client->messageEntityCashtag(
			offset : 0,
			length : 87,
		),
		$client->messageEntityUnderline(
			offset : 0,
			length : 53,
		),
		$client->messageEntityStrike(
			offset : 0,
			length : 10,
		),
		$client->messageEntityBankCard(
			offset : 0,
			length : 73,
		),
		$client->messageEntitySpoiler(
			offset : 0,
			length : 77,
		),
		$client->messageEntityCustomEmoji(
			offset : 0,
			length : 74,
			document_id : -3053815740879388932,
		),
		$client->messageEntityBlockquote(
			collapsed : true,
			offset : 0,
			length : 42,
		),
		$client->messageEntityFormattedDate(
			relative : true,
			short_time : true,
			long_time : true,
			short_date : true,
			long_date : true,
			day_of_week : true,
			offset : 0,
			length : 95,
			date : 12,
		),
		$client->messageEntityDiffInsert(
			offset : 0,
			length : 18,
		),
		$client->messageEntityDiffReplace(
			offset : 0,
			length : 15,
			old_text : '6v7ktxYqNXro84Ly',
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
);
```