# inputBotInlineMessageWidget

**Layer** : 237

```tl
inputBotInlineMessageWidget#f597a3f0 flags:# allow_queries:flags.0?true shared_widget:flags.1?true invert_media:flags.6?true width:int height:int html:string public_data:flags.2?string chat_data:flags.3?string reply_markup:flags.4?ReplyMarkup message:string entities:flags.5?Vector<MessageEntity> = InputBotInlineMessage;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **allow_queries** | [`flags.0?true`](type/true) | NOTHING |
| **shared_widget** | [`flags.1?true`](type/true) | NOTHING |
| **invert_media** | [`flags.6?true`](type/true) | NOTHING |
| <mark>width</mark> | [`int`](type/int) | NOTHING |
| <mark>height</mark> | [`int`](type/int) | NOTHING |
| <mark>html</mark> | [`string`](type/string) | NOTHING |
| **public_data** | [`flags.2?string`](type/string) | NOTHING |
| **chat_data** | [`flags.3?string`](type/string) | NOTHING |
| **reply_markup** | [`flags.4?ReplyMarkup`](type/ReplyMarkup) | NOTHING |
| <mark>message</mark> | [`string`](type/string) | NOTHING |
| **entities** | [`flags.5?Vector<MessageEntity>`](type/MessageEntity) | NOTHING |

---

## Type

[InputBotInlineMessage](type/InputBotInlineMessage)

---

## Example

```php
$inputBotInlineMessage = $client->inputBotInlineMessageWidget(
	allow_queries : true,
	shared_widget : true,
	invert_media : true,
	width : 45,
	height : 66,
	html : 'JpaQ3i6zmwAPD2sE',
	public_data : 'JTHyYK1h564nZkmO',
	chat_data : 'RWmnDeok6dfzpAEx',
	reply_markup : $client->replyKeyboardHide(
		selective : true,
	),
	message : 'zh4INjCPRlbuxGdX',
	entities : array(
		$client->messageEntityUnknown(
			offset : 0,
			length : 22,
		),
		$client->messageEntityMention(
			offset : 0,
			length : 84,
		),
		$client->messageEntityHashtag(
			offset : 0,
			length : 40,
		),
		$client->messageEntityBotCommand(
			offset : 0,
			length : 53,
		),
		$client->messageEntityUrl(
			offset : 0,
			length : 4,
		),
		$client->messageEntityEmail(
			offset : 0,
			length : 47,
		),
		$client->messageEntityBold(
			offset : 0,
			length : 58,
		),
		$client->messageEntityItalic(
			offset : 0,
			length : 15,
		),
		$client->messageEntityCode(
			offset : 0,
			length : 75,
		),
		$client->messageEntityPre(
			offset : 0,
			length : 12,
			language : 'isCchAZ2Nto3U7IH',
		),
		$client->messageEntityTextUrl(
			offset : 0,
			length : 25,
			url : 'https://docs.liveproto.dev',
		),
		$client->messageEntityMentionName(
			offset : 0,
			length : 16,
			user_id : -1692281901888738211,
		),
		$client->inputMessageEntityMentionName(
			offset : 0,
			length : 20,
			user_id : $client->get_input_user(user : '@TakNone'),
		),
		$client->messageEntityPhone(
			offset : 0,
			length : 67,
		),
		$client->messageEntityCashtag(
			offset : 0,
			length : 57,
		),
		$client->messageEntityUnderline(
			offset : 0,
			length : 96,
		),
		$client->messageEntityStrike(
			offset : 0,
			length : 90,
		),
		$client->messageEntityBankCard(
			offset : 0,
			length : 59,
		),
		$client->messageEntitySpoiler(
			offset : 0,
			length : 12,
		),
		$client->messageEntityCustomEmoji(
			offset : 0,
			length : 29,
			document_id : 668997936072934100,
		),
		$client->messageEntityBlockquote(
			collapsed : true,
			offset : 0,
			length : 20,
		),
		$client->messageEntityFormattedDate(
			relative : true,
			short_time : true,
			long_time : true,
			short_date : true,
			long_date : true,
			day_of_week : true,
			offset : 0,
			length : 59,
			date : 80,
		),
		$client->messageEntityDiffInsert(
			offset : 0,
			length : 46,
		),
		$client->messageEntityDiffReplace(
			offset : 0,
			length : 61,
			old_text : 'Oymlau1VjB9WQdq6',
		),
		$client->messageEntityDiffDelete(
			offset : 0,
			length : 71,
		),
		$client->messageEntityTonAddress(
			offset : 0,
			length : 18,
		),
	),
);
```