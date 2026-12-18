# updateServiceNotification

**Description** : *A service message for the user*

**Layer** : 237

```tl
updateServiceNotification#ebe46819 flags:# popup:flags.0?true invert_media:flags.2?true inbox_date:flags.1?int type:string message:string media:MessageMedia entities:Vector<MessageEntity> = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **popup** | [`flags.0?true`](type/true) | If set, the message must be displayed in a popup |
| **invert_media** | [`flags.2?true`](type/true) | If set, any eventual webpage preview will be shown on top of the message instead of at the bottom |
| **inbox_date** | [`flags.1?int`](type/int) | When was the notification receivedThe message must also be stored locally as part of the message history with the user id 777000 (Telegram Notifications) |
| <mark>type</mark> | [`string`](type/string) | String, identical in format and contents to the type field in API errors. Describes type of service message. It is acceptable to ignore repeated messages of the same type within a short period of time (15 minutes) |
| <mark>message</mark> | [`string`](type/string) | Message text |
| <mark>media</mark> | [`MessageMedia`](type/MessageMedia) | Media content (optional) |
| <mark>entities</mark> | [`Vector<MessageEntity>`](type/MessageEntity) | Message entities for styled text |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateServiceNotification(
	popup : true,
	invert_media : true,
	inbox_date : 90,
	type : 'Y7RsabrBGX5U8kPt',
	message : 'wdVP8hty1oY5pBsA',
	media : $client->messageMediaEmpty(),
	entities : array(
		$client->messageEntityUnknown(
			offset : 0,
			length : 62,
		),
		$client->messageEntityMention(
			offset : 0,
			length : 18,
		),
		$client->messageEntityHashtag(
			offset : 0,
			length : 85,
		),
		$client->messageEntityBotCommand(
			offset : 0,
			length : 76,
		),
		$client->messageEntityUrl(
			offset : 0,
			length : 30,
		),
		$client->messageEntityEmail(
			offset : 0,
			length : 35,
		),
		$client->messageEntityBold(
			offset : 0,
			length : 26,
		),
		$client->messageEntityItalic(
			offset : 0,
			length : 97,
		),
		$client->messageEntityCode(
			offset : 0,
			length : 54,
		),
		$client->messageEntityPre(
			offset : 0,
			length : 64,
			language : '0ECKJ3PUzRHDmbAv',
		),
		$client->messageEntityTextUrl(
			offset : 0,
			length : 53,
			url : 'https://docs.liveproto.dev',
		),
		$client->messageEntityMentionName(
			offset : 0,
			length : 84,
			user_id : 3773436350286947493,
		),
		$client->inputMessageEntityMentionName(
			offset : 0,
			length : 2,
			user_id : $client->get_input_user(user : '@TakNone'),
		),
		$client->messageEntityPhone(
			offset : 0,
			length : 75,
		),
		$client->messageEntityCashtag(
			offset : 0,
			length : 37,
		),
		$client->messageEntityUnderline(
			offset : 0,
			length : 46,
		),
		$client->messageEntityStrike(
			offset : 0,
			length : 6,
		),
		$client->messageEntityBankCard(
			offset : 0,
			length : 66,
		),
		$client->messageEntitySpoiler(
			offset : 0,
			length : 89,
		),
		$client->messageEntityCustomEmoji(
			offset : 0,
			length : 40,
			document_id : 9006883227567917167,
		),
		$client->messageEntityBlockquote(
			collapsed : true,
			offset : 0,
			length : 99,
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
			date : 56,
		),
		$client->messageEntityDiffInsert(
			offset : 0,
			length : 28,
		),
		$client->messageEntityDiffReplace(
			offset : 0,
			length : 14,
			old_text : 'fdwoPpm0c7hX3WRF',
		),
		$client->messageEntityDiffDelete(
			offset : 0,
			length : 36,
		),
		$client->messageEntityTonAddress(
			offset : 0,
			length : 38,
		),
	),
);
```