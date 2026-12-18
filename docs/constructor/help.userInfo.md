# help.userInfo

**Description** : *Internal use*

**Layer** : 237

```tl
help.userInfo#1eb3758 message:string entities:Vector<MessageEntity> author:string date:int = help.UserInfo;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>message</mark> | [`string`](type/string) | Info |
| <mark>entities</mark> | [`Vector<MessageEntity>`](type/MessageEntity) | Message entities for styled text |
| <mark>author</mark> | [`string`](type/string) | Author |
| <mark>date</mark> | [`int`](type/int) | Date |

---

## Type

[help.UserInfo](type/help.UserInfo)

---

## Example

```php
$helpUserInfo = $client->help->userInfo(
	message : 'hzUaVLw76Ymf1y9v',
	entities : array(
		$client->messageEntityUnknown(
			offset : 0,
			length : 68,
		),
		$client->messageEntityMention(
			offset : 0,
			length : 21,
		),
		$client->messageEntityHashtag(
			offset : 0,
			length : 81,
		),
		$client->messageEntityBotCommand(
			offset : 0,
			length : 10,
		),
		$client->messageEntityUrl(
			offset : 0,
			length : 23,
		),
		$client->messageEntityEmail(
			offset : 0,
			length : 70,
		),
		$client->messageEntityBold(
			offset : 0,
			length : 48,
		),
		$client->messageEntityItalic(
			offset : 0,
			length : 57,
		),
		$client->messageEntityCode(
			offset : 0,
			length : 53,
		),
		$client->messageEntityPre(
			offset : 0,
			length : 3,
			language : 'ZsxDmktz87dclvQw',
		),
		$client->messageEntityTextUrl(
			offset : 0,
			length : 40,
			url : 'https://docs.liveproto.dev',
		),
		$client->messageEntityMentionName(
			offset : 0,
			length : 73,
			user_id : 1406298742436048302,
		),
		$client->inputMessageEntityMentionName(
			offset : 0,
			length : 75,
			user_id : $client->get_input_user(user : '@TakNone'),
		),
		$client->messageEntityPhone(
			offset : 0,
			length : 41,
		),
		$client->messageEntityCashtag(
			offset : 0,
			length : 40,
		),
		$client->messageEntityUnderline(
			offset : 0,
			length : 63,
		),
		$client->messageEntityStrike(
			offset : 0,
			length : 66,
		),
		$client->messageEntityBankCard(
			offset : 0,
			length : 92,
		),
		$client->messageEntitySpoiler(
			offset : 0,
			length : 56,
		),
		$client->messageEntityCustomEmoji(
			offset : 0,
			length : 59,
			document_id : 1300878565126059210,
		),
		$client->messageEntityBlockquote(
			collapsed : true,
			offset : 0,
			length : 96,
		),
		$client->messageEntityFormattedDate(
			relative : true,
			short_time : true,
			long_time : true,
			short_date : true,
			long_date : true,
			day_of_week : true,
			offset : 0,
			length : 86,
			date : 50,
		),
		$client->messageEntityDiffInsert(
			offset : 0,
			length : 30,
		),
		$client->messageEntityDiffReplace(
			offset : 0,
			length : 13,
			old_text : '0HWeqRV2ny71a5lE',
		),
		$client->messageEntityDiffDelete(
			offset : 0,
			length : 13,
		),
		$client->messageEntityTonAddress(
			offset : 0,
			length : 46,
		),
	),
	author : 'TBaIQJLfhgq6XWmE',
	date : 15,
);
```