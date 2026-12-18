# botInlineMessageText

**Description** : *Send a simple text message*

**Layer** : 237

```tl
botInlineMessageText#8c7f65e2 flags:# no_webpage:flags.0?true invert_media:flags.3?true message:string entities:flags.1?Vector<MessageEntity> reply_markup:flags.2?ReplyMarkup = BotInlineMessage;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **no_webpage** | [`flags.0?true`](type/true) | Disable webpage preview |
| **invert_media** | [`flags.3?true`](type/true) | If set, any eventual webpage preview will be shown on top of the message instead of at the bottom |
| <mark>message</mark> | [`string`](type/string) | The message |
| **entities** | [`flags.1?Vector<MessageEntity>`](type/MessageEntity) | Message entities for styled text |
| **reply_markup** | [`flags.2?ReplyMarkup`](type/ReplyMarkup) | Inline keyboard |

---

## Type

[BotInlineMessage](type/BotInlineMessage)

---

## Example

```php
$botInlineMessage = $client->botInlineMessageText(
	no_webpage : true,
	invert_media : true,
	message : 'YsT67gOoIavhAbEC',
	entities : array(
		$client->messageEntityUnknown(
			offset : 0,
			length : 54,
		),
		$client->messageEntityMention(
			offset : 0,
			length : 75,
		),
		$client->messageEntityHashtag(
			offset : 0,
			length : 87,
		),
		$client->messageEntityBotCommand(
			offset : 0,
			length : 89,
		),
		$client->messageEntityUrl(
			offset : 0,
			length : 15,
		),
		$client->messageEntityEmail(
			offset : 0,
			length : 2,
		),
		$client->messageEntityBold(
			offset : 0,
			length : 22,
		),
		$client->messageEntityItalic(
			offset : 0,
			length : 31,
		),
		$client->messageEntityCode(
			offset : 0,
			length : 94,
		),
		$client->messageEntityPre(
			offset : 0,
			length : 97,
			language : 'MG1DPQB4Xi2gcuvY',
		),
		$client->messageEntityTextUrl(
			offset : 0,
			length : 72,
			url : 'https://docs.liveproto.dev',
		),
		$client->messageEntityMentionName(
			offset : 0,
			length : 79,
			user_id : 726112361979385271,
		),
		$client->inputMessageEntityMentionName(
			offset : 0,
			length : 3,
			user_id : $client->get_input_user(user : '@TakNone'),
		),
		$client->messageEntityPhone(
			offset : 0,
			length : 73,
		),
		$client->messageEntityCashtag(
			offset : 0,
			length : 10,
		),
		$client->messageEntityUnderline(
			offset : 0,
			length : 37,
		),
		$client->messageEntityStrike(
			offset : 0,
			length : 64,
		),
		$client->messageEntityBankCard(
			offset : 0,
			length : 46,
		),
		$client->messageEntitySpoiler(
			offset : 0,
			length : 15,
		),
		$client->messageEntityCustomEmoji(
			offset : 0,
			length : 77,
			document_id : -65386583906147865,
		),
		$client->messageEntityBlockquote(
			collapsed : true,
			offset : 0,
			length : 41,
		),
		$client->messageEntityFormattedDate(
			relative : true,
			short_time : true,
			long_time : true,
			short_date : true,
			long_date : true,
			day_of_week : true,
			offset : 0,
			length : 15,
			date : 64,
		),
		$client->messageEntityDiffInsert(
			offset : 0,
			length : 7,
		),
		$client->messageEntityDiffReplace(
			offset : 0,
			length : 69,
			old_text : 'ZdjLsO9klzFnH1a8',
		),
		$client->messageEntityDiffDelete(
			offset : 0,
			length : 71,
		),
		$client->messageEntityTonAddress(
			offset : 0,
			length : 63,
		),
	),
	reply_markup : $client->replyKeyboardHide(
		selective : true,
	),
);
```