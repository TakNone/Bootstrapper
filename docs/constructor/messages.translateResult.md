# messages.translateResult

**Description** : *Translated text with entities*

**Layer** : 237

```tl
messages.translateResult#33db32f8 result:Vector<TextWithEntities> = messages.TranslatedText;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>result</mark> | [`Vector<TextWithEntities>`](type/TextWithEntities) | Text+entities, for each input message |

---

## Type

[messages.TranslatedText](type/messages.TranslatedText)

---

## Example

```php
$messagesTranslatedText = $client->messages->translateResult(
	result : array(
		$client->textWithEntities(
			text : 'YTcsdr5W3Om8UpL0',
			entities : array(
				$client->messageEntityUnknown(
					offset : 0,
					length : 4,
				),
				$client->messageEntityMention(
					offset : 0,
					length : 19,
				),
				$client->messageEntityHashtag(
					offset : 0,
					length : 33,
				),
				$client->messageEntityBotCommand(
					offset : 0,
					length : 21,
				),
				$client->messageEntityUrl(
					offset : 0,
					length : 86,
				),
				$client->messageEntityEmail(
					offset : 0,
					length : 31,
				),
				$client->messageEntityBold(
					offset : 0,
					length : 99,
				),
				$client->messageEntityItalic(
					offset : 0,
					length : 9,
				),
				$client->messageEntityCode(
					offset : 0,
					length : 45,
				),
				$client->messageEntityPre(
					offset : 0,
					length : 28,
					language : 'PlIKE8SRoWOH9MuX',
				),
				$client->messageEntityTextUrl(
					offset : 0,
					length : 51,
					url : 'https://docs.liveproto.dev',
				),
				$client->messageEntityMentionName(
					offset : 0,
					length : 4,
					user_id : -4869392457582764742,
				),
				$client->inputMessageEntityMentionName(
					offset : 0,
					length : 55,
					user_id : $client->get_input_user(user : '@TakNone'),
				),
				$client->messageEntityPhone(
					offset : 0,
					length : 51,
				),
				$client->messageEntityCashtag(
					offset : 0,
					length : 19,
				),
				$client->messageEntityUnderline(
					offset : 0,
					length : 19,
				),
				$client->messageEntityStrike(
					offset : 0,
					length : 66,
				),
				$client->messageEntityBankCard(
					offset : 0,
					length : 67,
				),
				$client->messageEntitySpoiler(
					offset : 0,
					length : 53,
				),
				$client->messageEntityCustomEmoji(
					offset : 0,
					length : 37,
					document_id : 4839307946727032957,
				),
				$client->messageEntityBlockquote(
					collapsed : true,
					offset : 0,
					length : 34,
				),
				$client->messageEntityFormattedDate(
					relative : true,
					short_time : true,
					long_time : true,
					short_date : true,
					long_date : true,
					day_of_week : true,
					offset : 0,
					length : 0,
					date : 49,
				),
				$client->messageEntityDiffInsert(
					offset : 0,
					length : 79,
				),
				$client->messageEntityDiffReplace(
					offset : 0,
					length : 49,
					old_text : 'fq6R4hMtU75e3ZLY',
				),
				$client->messageEntityDiffDelete(
					offset : 0,
					length : 95,
				),
				$client->messageEntityTonAddress(
					offset : 0,
					length : 80,
				),
			),
		),
	),
);
```