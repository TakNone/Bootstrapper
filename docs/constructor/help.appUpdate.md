# help.appUpdate

**Description** : *An update is available for the application*

**Layer** : 237

```tl
help.appUpdate#ccbbce30 flags:# can_not_skip:flags.0?true id:int version:string text:string entities:Vector<MessageEntity> document:flags.1?Document url:flags.2?string sticker:flags.3?Document = help.AppUpdate;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **can_not_skip** | [`flags.0?true`](type/true) | Unskippable, the new info must be shown to the user (with a popup or something else) |
| <mark>id</mark> | [`int`](type/int) | Update ID |
| <mark>version</mark> | [`string`](type/string) | New version name |
| <mark>text</mark> | [`string`](type/string) | Text description of the update |
| <mark>entities</mark> | [`Vector<MessageEntity>`](type/MessageEntity) | Message entities for styled text |
| **document** | [`flags.1?Document`](type/Document) | Application binary |
| **url** | [`flags.2?string`](type/string) | Application download URL |
| **sticker** | [`flags.3?Document`](type/Document) | Associated sticker |

---

## Type

[help.AppUpdate](type/help.AppUpdate)

---

## Example

```php
$helpAppUpdate = $client->help->appUpdate(
	can_not_skip : true,
	id : 60,
	version : 'C6T57AiEMDr4fjB3',
	text : '4iq209jVeWxQIoDL',
	entities : array(
		$client->messageEntityUnknown(
			offset : 0,
			length : 96,
		),
		$client->messageEntityMention(
			offset : 0,
			length : 5,
		),
		$client->messageEntityHashtag(
			offset : 0,
			length : 96,
		),
		$client->messageEntityBotCommand(
			offset : 0,
			length : 9,
		),
		$client->messageEntityUrl(
			offset : 0,
			length : 11,
		),
		$client->messageEntityEmail(
			offset : 0,
			length : 36,
		),
		$client->messageEntityBold(
			offset : 0,
			length : 9,
		),
		$client->messageEntityItalic(
			offset : 0,
			length : 74,
		),
		$client->messageEntityCode(
			offset : 0,
			length : 81,
		),
		$client->messageEntityPre(
			offset : 0,
			length : 95,
			language : 'FJHhPpRS4Cm80o9L',
		),
		$client->messageEntityTextUrl(
			offset : 0,
			length : 96,
			url : 'https://docs.liveproto.dev',
		),
		$client->messageEntityMentionName(
			offset : 0,
			length : 99,
			user_id : -6241471491897972756,
		),
		$client->inputMessageEntityMentionName(
			offset : 0,
			length : 46,
			user_id : $client->get_input_user(user : '@TakNone'),
		),
		$client->messageEntityPhone(
			offset : 0,
			length : 2,
		),
		$client->messageEntityCashtag(
			offset : 0,
			length : 68,
		),
		$client->messageEntityUnderline(
			offset : 0,
			length : 65,
		),
		$client->messageEntityStrike(
			offset : 0,
			length : 48,
		),
		$client->messageEntityBankCard(
			offset : 0,
			length : 62,
		),
		$client->messageEntitySpoiler(
			offset : 0,
			length : 23,
		),
		$client->messageEntityCustomEmoji(
			offset : 0,
			length : 69,
			document_id : 6893371601645121276,
		),
		$client->messageEntityBlockquote(
			collapsed : true,
			offset : 0,
			length : 7,
		),
		$client->messageEntityFormattedDate(
			relative : true,
			short_time : true,
			long_time : true,
			short_date : true,
			long_date : true,
			day_of_week : true,
			offset : 0,
			length : 85,
			date : 28,
		),
		$client->messageEntityDiffInsert(
			offset : 0,
			length : 9,
		),
		$client->messageEntityDiffReplace(
			offset : 0,
			length : 37,
			old_text : 'pvJQz4CLtX0OIc9H',
		),
		$client->messageEntityDiffDelete(
			offset : 0,
			length : 20,
		),
		$client->messageEntityTonAddress(
			offset : 0,
			length : 88,
		),
	),
	document : $client->documentEmpty(
		id : -1227059761081366733,
	),
	url : 'https://docs.liveproto.dev',
	sticker : $client->documentEmpty(
		id : -7564334827377143266,
	),
);
```