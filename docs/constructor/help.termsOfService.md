# help.termsOfService

**Description** : *Info about the latest telegram Terms Of Service*

**Layer** : 237

```tl
help.termsOfService#780a0310 flags:# popup:flags.0?true id:DataJSON text:string entities:Vector<MessageEntity> min_age_confirm:flags.1?int = help.TermsOfService;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **popup** | [`flags.0?true`](type/true) | Whether a prompt must be showed to the user, in order to accept the new terms |
| <mark>id</mark> | [`DataJSON`](type/DataJSON) | ID of the new terms |
| <mark>text</mark> | [`string`](type/string) | Text of the new terms |
| <mark>entities</mark> | [`Vector<MessageEntity>`](type/MessageEntity) | Message entities for styled text |
| **min_age_confirm** | [`flags.1?int`](type/int) | Minimum age required to sign up to telegram, the user must confirm that they is older than the minimum age |

---

## Type

[help.TermsOfService](type/help.TermsOfService)

---

## Example

```php
$helpTermsOfService = $client->help->termsOfService(
	popup : true,
	id : $client->dataJSON(
		data : 'I1uWDHlsBTZjU740',
	),
	text : 'D0RzGtTwv89UYpXW',
	entities : array(
		$client->messageEntityUnknown(
			offset : 0,
			length : 26,
		),
		$client->messageEntityMention(
			offset : 0,
			length : 76,
		),
		$client->messageEntityHashtag(
			offset : 0,
			length : 87,
		),
		$client->messageEntityBotCommand(
			offset : 0,
			length : 11,
		),
		$client->messageEntityUrl(
			offset : 0,
			length : 31,
		),
		$client->messageEntityEmail(
			offset : 0,
			length : 90,
		),
		$client->messageEntityBold(
			offset : 0,
			length : 72,
		),
		$client->messageEntityItalic(
			offset : 0,
			length : 63,
		),
		$client->messageEntityCode(
			offset : 0,
			length : 27,
		),
		$client->messageEntityPre(
			offset : 0,
			length : 74,
			language : 'sLotv2uMrl1wEHGp',
		),
		$client->messageEntityTextUrl(
			offset : 0,
			length : 8,
			url : 'https://docs.liveproto.dev',
		),
		$client->messageEntityMentionName(
			offset : 0,
			length : 82,
			user_id : 2832877590255586900,
		),
		$client->inputMessageEntityMentionName(
			offset : 0,
			length : 15,
			user_id : $client->get_input_user(user : '@TakNone'),
		),
		$client->messageEntityPhone(
			offset : 0,
			length : 25,
		),
		$client->messageEntityCashtag(
			offset : 0,
			length : 18,
		),
		$client->messageEntityUnderline(
			offset : 0,
			length : 58,
		),
		$client->messageEntityStrike(
			offset : 0,
			length : 46,
		),
		$client->messageEntityBankCard(
			offset : 0,
			length : 23,
		),
		$client->messageEntitySpoiler(
			offset : 0,
			length : 30,
		),
		$client->messageEntityCustomEmoji(
			offset : 0,
			length : 78,
			document_id : 607062948532553654,
		),
		$client->messageEntityBlockquote(
			collapsed : true,
			offset : 0,
			length : 64,
		),
		$client->messageEntityFormattedDate(
			relative : true,
			short_time : true,
			long_time : true,
			short_date : true,
			long_date : true,
			day_of_week : true,
			offset : 0,
			length : 2,
			date : 60,
		),
		$client->messageEntityDiffInsert(
			offset : 0,
			length : 23,
		),
		$client->messageEntityDiffReplace(
			offset : 0,
			length : 27,
			old_text : 'CeAmWDbM9BhziZsr',
		),
		$client->messageEntityDiffDelete(
			offset : 0,
			length : 4,
		),
		$client->messageEntityTonAddress(
			offset : 0,
			length : 56,
		),
	),
	min_age_confirm : 58,
);
```