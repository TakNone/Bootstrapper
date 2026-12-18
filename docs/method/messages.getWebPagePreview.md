# messages.getWebPagePreview

**Description** : *Get preview of webpage*

**Layer** : 237

```tl
messages.getWebPagePreview#570d6f6f flags:# message:string entities:flags.3?Vector<MessageEntity> = messages.WebPagePreview;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>message</mark> | [`string`](type/string) | Message from which to extract the preview |
| **entities** | [`flags.3?Vector<MessageEntity>`](type/MessageEntity) | Message entities for styled text |

---

## Result

[messages.WebPagePreview](type/messages.WebPagePreview)

---

## Possible Errors

| Type | Code | Description |
| :---: | :---: | :--- |
| **ENTITY_BOUNDS_INVALID** | `400` | A specified entity offset or length is invalid, see here » for info on how to properly compute the entity offset/length |
| **MESSAGE_EMPTY** | `400` | The provided message is empty |

---

## Example

```php
$messagesWebPagePreview = $client->messages->getWebPagePreview(
	message : 'tmkSNJcjlnrVRgxG',
	entities : array(
		$client->messageEntityUnknown(
			offset : 0,
			length : 80,
		),
		$client->messageEntityMention(
			offset : 0,
			length : 82,
		),
		$client->messageEntityHashtag(
			offset : 0,
			length : 35,
		),
		$client->messageEntityBotCommand(
			offset : 0,
			length : 35,
		),
		$client->messageEntityUrl(
			offset : 0,
			length : 31,
		),
		$client->messageEntityEmail(
			offset : 0,
			length : 49,
		),
		$client->messageEntityBold(
			offset : 0,
			length : 16,
		),
		$client->messageEntityItalic(
			offset : 0,
			length : 21,
		),
		$client->messageEntityCode(
			offset : 0,
			length : 61,
		),
		$client->messageEntityPre(
			offset : 0,
			length : 15,
			language : 'eDj4XhKFJAl2UrGf',
		),
		$client->messageEntityTextUrl(
			offset : 0,
			length : 90,
			url : 'https://docs.liveproto.dev',
		),
		$client->messageEntityMentionName(
			offset : 0,
			length : 76,
			user_id : -7943548502727887898,
		),
		$client->inputMessageEntityMentionName(
			offset : 0,
			length : 30,
			user_id : $client->get_input_user(user : '@TakNone'),
		),
		$client->messageEntityPhone(
			offset : 0,
			length : 79,
		),
		$client->messageEntityCashtag(
			offset : 0,
			length : 39,
		),
		$client->messageEntityUnderline(
			offset : 0,
			length : 70,
		),
		$client->messageEntityStrike(
			offset : 0,
			length : 24,
		),
		$client->messageEntityBankCard(
			offset : 0,
			length : 79,
		),
		$client->messageEntitySpoiler(
			offset : 0,
			length : 34,
		),
		$client->messageEntityCustomEmoji(
			offset : 0,
			length : 51,
			document_id : 8269025227199051226,
		),
		$client->messageEntityBlockquote(
			collapsed : true,
			offset : 0,
			length : 3,
		),
		$client->messageEntityFormattedDate(
			relative : true,
			short_time : true,
			long_time : true,
			short_date : true,
			long_date : true,
			day_of_week : true,
			offset : 0,
			length : 49,
			date : 4,
		),
		$client->messageEntityDiffInsert(
			offset : 0,
			length : 34,
		),
		$client->messageEntityDiffReplace(
			offset : 0,
			length : 45,
			old_text : 'YwirpkE7fSZs2ju9',
		),
		$client->messageEntityDiffDelete(
			offset : 0,
			length : 87,
		),
		$client->messageEntityTonAddress(
			offset : 0,
			length : 95,
		),
	),
);
```