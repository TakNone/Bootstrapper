# inputFeedPostText

**Layer** : 237

```tl
inputFeedPostText#ebbccfce text:TextWithEntities = InputFeedPost;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>text</mark> | [`TextWithEntities`](type/TextWithEntities) | NOTHING |

---

## Type

[InputFeedPost](type/InputFeedPost)

---

## Example

```php
$inputFeedPost = $client->inputFeedPostText(
	text : $client->textWithEntities(
		text : 'btVnJvWI2UhZTz0X',
		entities : array(
			$client->messageEntityUnknown(
				offset : 0,
				length : 18,
			),
			$client->messageEntityMention(
				offset : 0,
				length : 63,
			),
			$client->messageEntityHashtag(
				offset : 0,
				length : 75,
			),
			$client->messageEntityBotCommand(
				offset : 0,
				length : 91,
			),
			$client->messageEntityUrl(
				offset : 0,
				length : 54,
			),
			$client->messageEntityEmail(
				offset : 0,
				length : 17,
			),
			$client->messageEntityBold(
				offset : 0,
				length : 22,
			),
			$client->messageEntityItalic(
				offset : 0,
				length : 52,
			),
			$client->messageEntityCode(
				offset : 0,
				length : 60,
			),
			$client->messageEntityPre(
				offset : 0,
				length : 63,
				language : 'r68tmdaASL4FI2eU',
			),
			$client->messageEntityTextUrl(
				offset : 0,
				length : 91,
				url : 'https://docs.liveproto.dev',
			),
			$client->messageEntityMentionName(
				offset : 0,
				length : 54,
				user_id : -8527103275204246643,
			),
			$client->inputMessageEntityMentionName(
				offset : 0,
				length : 71,
				user_id : $client->get_input_user(user : '@TakNone'),
			),
			$client->messageEntityPhone(
				offset : 0,
				length : 2,
			),
			$client->messageEntityCashtag(
				offset : 0,
				length : 47,
			),
			$client->messageEntityUnderline(
				offset : 0,
				length : 30,
			),
			$client->messageEntityStrike(
				offset : 0,
				length : 96,
			),
			$client->messageEntityBankCard(
				offset : 0,
				length : 50,
			),
			$client->messageEntitySpoiler(
				offset : 0,
				length : 3,
			),
			$client->messageEntityCustomEmoji(
				offset : 0,
				length : 43,
				document_id : 1733314766552746510,
			),
			$client->messageEntityBlockquote(
				collapsed : true,
				offset : 0,
				length : 86,
			),
			$client->messageEntityFormattedDate(
				relative : true,
				short_time : true,
				long_time : true,
				short_date : true,
				long_date : true,
				day_of_week : true,
				offset : 0,
				length : 20,
				date : 13,
			),
			$client->messageEntityDiffInsert(
				offset : 0,
				length : 4,
			),
			$client->messageEntityDiffReplace(
				offset : 0,
				length : 56,
				old_text : 'F5pMLDtXVfO0bhCe',
			),
			$client->messageEntityDiffDelete(
				offset : 0,
				length : 72,
			),
			$client->messageEntityTonAddress(
				offset : 0,
				length : 92,
			),
		),
	),
);
```