# botInlineMessageWidget

**Layer** : 237

```tl
botInlineMessageWidget#baa17834 flags:# invert_media:flags.5?true width:int height:int payload:bytes public_data:flags.0?string public_data_hash:flags.0?long chat_data:flags.1?string reply_markup:flags.2?ReplyMarkup widget_id:flags.3?long message:string entities:flags.4?Vector<MessageEntity> = BotInlineMessage;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **invert_media** | [`flags.5?true`](type/true) | NOTHING |
| <mark>width</mark> | [`int`](type/int) | NOTHING |
| <mark>height</mark> | [`int`](type/int) | NOTHING |
| <mark>payload</mark> | [`bytes`](type/bytes) | NOTHING |
| **public_data** | [`flags.0?string`](type/string) | NOTHING |
| **public_data_hash** | [`flags.0?long`](type/long) | NOTHING |
| **chat_data** | [`flags.1?string`](type/string) | NOTHING |
| **reply_markup** | [`flags.2?ReplyMarkup`](type/ReplyMarkup) | NOTHING |
| **widget_id** | [`flags.3?long`](type/long) | NOTHING |
| <mark>message</mark> | [`string`](type/string) | NOTHING |
| **entities** | [`flags.4?Vector<MessageEntity>`](type/MessageEntity) | NOTHING |

---

## Type

[BotInlineMessage](type/BotInlineMessage)

---

## Example

```php
$botInlineMessage = $client->botInlineMessageWidget(
	invert_media : true,
	width : 96,
	height : 80,
	payload : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
	public_data : 'pHf08ztoueJm4bjy',
	public_data_hash : -3628645156580375911,
	chat_data : 'eQ2DHRnVGqX6u8Lm',
	reply_markup : $client->replyKeyboardHide(
		selective : true,
	),
	widget_id : -1808820544506342209,
	message : '7BNPH4kGwb8MjnXC',
	entities : array(
		$client->messageEntityUnknown(
			offset : 0,
			length : 27,
		),
		$client->messageEntityMention(
			offset : 0,
			length : 55,
		),
		$client->messageEntityHashtag(
			offset : 0,
			length : 62,
		),
		$client->messageEntityBotCommand(
			offset : 0,
			length : 65,
		),
		$client->messageEntityUrl(
			offset : 0,
			length : 91,
		),
		$client->messageEntityEmail(
			offset : 0,
			length : 29,
		),
		$client->messageEntityBold(
			offset : 0,
			length : 80,
		),
		$client->messageEntityItalic(
			offset : 0,
			length : 57,
		),
		$client->messageEntityCode(
			offset : 0,
			length : 24,
		),
		$client->messageEntityPre(
			offset : 0,
			length : 78,
			language : 'FRrda3AfoL0ysS21',
		),
		$client->messageEntityTextUrl(
			offset : 0,
			length : 27,
			url : 'https://docs.liveproto.dev',
		),
		$client->messageEntityMentionName(
			offset : 0,
			length : 16,
			user_id : 2718195125054033392,
		),
		$client->inputMessageEntityMentionName(
			offset : 0,
			length : 92,
			user_id : $client->get_input_user(user : '@TakNone'),
		),
		$client->messageEntityPhone(
			offset : 0,
			length : 82,
		),
		$client->messageEntityCashtag(
			offset : 0,
			length : 61,
		),
		$client->messageEntityUnderline(
			offset : 0,
			length : 49,
		),
		$client->messageEntityStrike(
			offset : 0,
			length : 18,
		),
		$client->messageEntityBankCard(
			offset : 0,
			length : 100,
		),
		$client->messageEntitySpoiler(
			offset : 0,
			length : 52,
		),
		$client->messageEntityCustomEmoji(
			offset : 0,
			length : 22,
			document_id : 370708027762180480,
		),
		$client->messageEntityBlockquote(
			collapsed : true,
			offset : 0,
			length : 26,
		),
		$client->messageEntityFormattedDate(
			relative : true,
			short_time : true,
			long_time : true,
			short_date : true,
			long_date : true,
			day_of_week : true,
			offset : 0,
			length : 64,
			date : 70,
		),
		$client->messageEntityDiffInsert(
			offset : 0,
			length : 18,
		),
		$client->messageEntityDiffReplace(
			offset : 0,
			length : 38,
			old_text : 'PHTGlRzDIMq21Vds',
		),
		$client->messageEntityDiffDelete(
			offset : 0,
			length : 77,
		),
		$client->messageEntityTonAddress(
			offset : 0,
			length : 54,
		),
	),
);
```