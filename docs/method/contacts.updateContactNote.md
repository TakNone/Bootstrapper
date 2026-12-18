# contacts.updateContactNote

**Description** : *Update the private note associated to a contact; see here &raquo; for more info*

**Layer** : 237

```tl
contacts.updateContactNote#139f63fb id:InputUser note:TextWithEntities = Bool;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>id</mark> | [`InputUser`](type/InputUser) | The contact |
| <mark>note</mark> | [`TextWithEntities`](type/TextWithEntities) | The note |

---

## Result

[Bool](type/Bool)

---

## Possible Errors

| Type | Code | Description |
| :---: | :---: | :--- |
| **CONTACT_ID_INVALID** | `400` | The provided contact ID is invalid |
| **CONTACT_MISSING** | `400` | The specified user is not a contact |

---

## Example

```php
$bool = $client->contacts->updateContactNote(
	id : $client->get_input_user(user : '@TakNone'),
	note : $client->textWithEntities(
		text : 'H8ybPF76ZxrdYpvz',
		entities : array(
			$client->messageEntityUnknown(
				offset : 0,
				length : 9,
			),
			$client->messageEntityMention(
				offset : 0,
				length : 28,
			),
			$client->messageEntityHashtag(
				offset : 0,
				length : 40,
			),
			$client->messageEntityBotCommand(
				offset : 0,
				length : 18,
			),
			$client->messageEntityUrl(
				offset : 0,
				length : 47,
			),
			$client->messageEntityEmail(
				offset : 0,
				length : 41,
			),
			$client->messageEntityBold(
				offset : 0,
				length : 47,
			),
			$client->messageEntityItalic(
				offset : 0,
				length : 39,
			),
			$client->messageEntityCode(
				offset : 0,
				length : 81,
			),
			$client->messageEntityPre(
				offset : 0,
				length : 42,
				language : 'z4q2QxKlJFbWCvsS',
			),
			$client->messageEntityTextUrl(
				offset : 0,
				length : 88,
				url : 'https://docs.liveproto.dev',
			),
			$client->messageEntityMentionName(
				offset : 0,
				length : 64,
				user_id : 8400410246398097111,
			),
			$client->inputMessageEntityMentionName(
				offset : 0,
				length : 52,
				user_id : $client->get_input_user(user : '@TakNone'),
			),
			$client->messageEntityPhone(
				offset : 0,
				length : 53,
			),
			$client->messageEntityCashtag(
				offset : 0,
				length : 72,
			),
			$client->messageEntityUnderline(
				offset : 0,
				length : 92,
			),
			$client->messageEntityStrike(
				offset : 0,
				length : 42,
			),
			$client->messageEntityBankCard(
				offset : 0,
				length : 59,
			),
			$client->messageEntitySpoiler(
				offset : 0,
				length : 32,
			),
			$client->messageEntityCustomEmoji(
				offset : 0,
				length : 73,
				document_id : 979841672272076529,
			),
			$client->messageEntityBlockquote(
				collapsed : true,
				offset : 0,
				length : 54,
			),
			$client->messageEntityFormattedDate(
				relative : true,
				short_time : true,
				long_time : true,
				short_date : true,
				long_date : true,
				day_of_week : true,
				offset : 0,
				length : 23,
				date : 19,
			),
			$client->messageEntityDiffInsert(
				offset : 0,
				length : 34,
			),
			$client->messageEntityDiffReplace(
				offset : 0,
				length : 50,
				old_text : 'cy3PEOYpvZUt6uQT',
			),
			$client->messageEntityDiffDelete(
				offset : 0,
				length : 21,
			),
			$client->messageEntityTonAddress(
				offset : 0,
				length : 97,
			),
		),
	),
);
```