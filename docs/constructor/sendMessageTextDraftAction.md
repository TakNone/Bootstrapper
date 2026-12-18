# sendMessageTextDraftAction

**Description** : *Used by bots to implement live message streaming &raquo;*

**Layer** : 237

```tl
sendMessageTextDraftAction#3630b85a flags:# can_stop:flags.0?true keep_on_stop:flags.1?true random_id:long text:TextWithEntities = SendMessageAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **can_stop** | [`flags.0?true`](type/true) | NOTHING |
| **keep_on_stop** | [`flags.1?true`](type/true) | NOTHING |
| <mark>random_id</mark> | [`long`](type/long) | Live draft ID: used by graphical clients to slightly change the rendering behavior, see here » for more info. See here » for more info on random ID deduplication and updateMessageID mapping |
| <mark>text</mark> | [`TextWithEntities`](type/TextWithEntities) | The contents of the live draft |

---

## Type

[SendMessageAction](type/SendMessageAction)

---

## Example

```php
$sendMessageAction = $client->sendMessageTextDraftAction(
	can_stop : true,
	keep_on_stop : true,
	random_id : 2477941033894893224,
	text : $client->textWithEntities(
		text : 'arz1AbQM8egKwvoI',
		entities : array(
			$client->messageEntityUnknown(
				offset : 0,
				length : 38,
			),
			$client->messageEntityMention(
				offset : 0,
				length : 87,
			),
			$client->messageEntityHashtag(
				offset : 0,
				length : 13,
			),
			$client->messageEntityBotCommand(
				offset : 0,
				length : 61,
			),
			$client->messageEntityUrl(
				offset : 0,
				length : 92,
			),
			$client->messageEntityEmail(
				offset : 0,
				length : 91,
			),
			$client->messageEntityBold(
				offset : 0,
				length : 75,
			),
			$client->messageEntityItalic(
				offset : 0,
				length : 38,
			),
			$client->messageEntityCode(
				offset : 0,
				length : 9,
			),
			$client->messageEntityPre(
				offset : 0,
				length : 19,
				language : 'W6KHT7LeUbqFVM5i',
			),
			$client->messageEntityTextUrl(
				offset : 0,
				length : 55,
				url : 'https://docs.liveproto.dev',
			),
			$client->messageEntityMentionName(
				offset : 0,
				length : 48,
				user_id : 110649793597438383,
			),
			$client->inputMessageEntityMentionName(
				offset : 0,
				length : 6,
				user_id : $client->get_input_user(user : '@TakNone'),
			),
			$client->messageEntityPhone(
				offset : 0,
				length : 50,
			),
			$client->messageEntityCashtag(
				offset : 0,
				length : 33,
			),
			$client->messageEntityUnderline(
				offset : 0,
				length : 79,
			),
			$client->messageEntityStrike(
				offset : 0,
				length : 93,
			),
			$client->messageEntityBankCard(
				offset : 0,
				length : 65,
			),
			$client->messageEntitySpoiler(
				offset : 0,
				length : 92,
			),
			$client->messageEntityCustomEmoji(
				offset : 0,
				length : 79,
				document_id : 719422370227486530,
			),
			$client->messageEntityBlockquote(
				collapsed : true,
				offset : 0,
				length : 25,
			),
			$client->messageEntityFormattedDate(
				relative : true,
				short_time : true,
				long_time : true,
				short_date : true,
				long_date : true,
				day_of_week : true,
				offset : 0,
				length : 11,
				date : 64,
			),
			$client->messageEntityDiffInsert(
				offset : 0,
				length : 50,
			),
			$client->messageEntityDiffReplace(
				offset : 0,
				length : 15,
				old_text : 'Hi8uTz0b92317WEL',
			),
			$client->messageEntityDiffDelete(
				offset : 0,
				length : 17,
			),
			$client->messageEntityTonAddress(
				offset : 0,
				length : 3,
			),
		),
	),
);
```