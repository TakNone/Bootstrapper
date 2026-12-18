# inputBotInlineMessageWidgetId

**Layer** : 237

```tl
inputBotInlineMessageWidgetId#fe8b792b flags:# invert_media:flags.3?true widget_id:long chat_data:flags.0?string reply_markup:flags.1?ReplyMarkup message:string entities:flags.2?Vector<MessageEntity> = InputBotInlineMessage;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **invert_media** | [`flags.3?true`](type/true) | NOTHING |
| <mark>widget_id</mark> | [`long`](type/long) | NOTHING |
| **chat_data** | [`flags.0?string`](type/string) | NOTHING |
| **reply_markup** | [`flags.1?ReplyMarkup`](type/ReplyMarkup) | NOTHING |
| <mark>message</mark> | [`string`](type/string) | NOTHING |
| **entities** | [`flags.2?Vector<MessageEntity>`](type/MessageEntity) | NOTHING |

---

## Type

[InputBotInlineMessage](type/InputBotInlineMessage)

---

## Example

```php
$inputBotInlineMessage = $client->inputBotInlineMessageWidgetId(
	invert_media : true,
	widget_id : -3730438122412254180,
	chat_data : 'sAwH5uaBPqo0LZtS',
	reply_markup : $client->replyKeyboardHide(
		selective : true,
	),
	message : 'xQBD5bzWhl14LTKr',
	entities : array(
		$client->messageEntityUnknown(
			offset : 0,
			length : 50,
		),
		$client->messageEntityMention(
			offset : 0,
			length : 6,
		),
		$client->messageEntityHashtag(
			offset : 0,
			length : 39,
		),
		$client->messageEntityBotCommand(
			offset : 0,
			length : 38,
		),
		$client->messageEntityUrl(
			offset : 0,
			length : 11,
		),
		$client->messageEntityEmail(
			offset : 0,
			length : 65,
		),
		$client->messageEntityBold(
			offset : 0,
			length : 10,
		),
		$client->messageEntityItalic(
			offset : 0,
			length : 81,
		),
		$client->messageEntityCode(
			offset : 0,
			length : 15,
		),
		$client->messageEntityPre(
			offset : 0,
			length : 52,
			language : 'wZOrKndFDha418yc',
		),
		$client->messageEntityTextUrl(
			offset : 0,
			length : 47,
			url : 'https://docs.liveproto.dev',
		),
		$client->messageEntityMentionName(
			offset : 0,
			length : 73,
			user_id : -7999636404979249004,
		),
		$client->inputMessageEntityMentionName(
			offset : 0,
			length : 7,
			user_id : $client->get_input_user(user : '@TakNone'),
		),
		$client->messageEntityPhone(
			offset : 0,
			length : 63,
		),
		$client->messageEntityCashtag(
			offset : 0,
			length : 90,
		),
		$client->messageEntityUnderline(
			offset : 0,
			length : 66,
		),
		$client->messageEntityStrike(
			offset : 0,
			length : 100,
		),
		$client->messageEntityBankCard(
			offset : 0,
			length : 9,
		),
		$client->messageEntitySpoiler(
			offset : 0,
			length : 61,
		),
		$client->messageEntityCustomEmoji(
			offset : 0,
			length : 22,
			document_id : 5635611120336476360,
		),
		$client->messageEntityBlockquote(
			collapsed : true,
			offset : 0,
			length : 72,
		),
		$client->messageEntityFormattedDate(
			relative : true,
			short_time : true,
			long_time : true,
			short_date : true,
			long_date : true,
			day_of_week : true,
			offset : 0,
			length : 67,
			date : 61,
		),
		$client->messageEntityDiffInsert(
			offset : 0,
			length : 65,
		),
		$client->messageEntityDiffReplace(
			offset : 0,
			length : 37,
			old_text : 'd49aQ3kfvezNToRm',
		),
		$client->messageEntityDiffDelete(
			offset : 0,
			length : 69,
		),
		$client->messageEntityTonAddress(
			offset : 0,
			length : 79,
		),
	),
);
```