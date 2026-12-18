# botInlineMessageMediaAuto

**Description** : *Send whatever media is attached to the botInlineMediaResult*

**Layer** : 237

```tl
botInlineMessageMediaAuto#764cf810 flags:# invert_media:flags.3?true message:string entities:flags.1?Vector<MessageEntity> reply_markup:flags.2?ReplyMarkup = BotInlineMessage;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **invert_media** | [`flags.3?true`](type/true) | If set, any eventual webpage preview will be shown on top of the message instead of at the bottom |
| <mark>message</mark> | [`string`](type/string) | Caption |
| **entities** | [`flags.1?Vector<MessageEntity>`](type/MessageEntity) | Message entities for styled text |
| **reply_markup** | [`flags.2?ReplyMarkup`](type/ReplyMarkup) | Inline keyboard |

---

## Type

[BotInlineMessage](type/BotInlineMessage)

---

## Example

```php
$botInlineMessage = $client->botInlineMessageMediaAuto(
	invert_media : true,
	message : 'r1exKPowhWlLa2TG',
	entities : array(
		$client->messageEntityUnknown(
			offset : 0,
			length : 77,
		),
		$client->messageEntityMention(
			offset : 0,
			length : 30,
		),
		$client->messageEntityHashtag(
			offset : 0,
			length : 15,
		),
		$client->messageEntityBotCommand(
			offset : 0,
			length : 14,
		),
		$client->messageEntityUrl(
			offset : 0,
			length : 65,
		),
		$client->messageEntityEmail(
			offset : 0,
			length : 92,
		),
		$client->messageEntityBold(
			offset : 0,
			length : 52,
		),
		$client->messageEntityItalic(
			offset : 0,
			length : 13,
		),
		$client->messageEntityCode(
			offset : 0,
			length : 30,
		),
		$client->messageEntityPre(
			offset : 0,
			length : 87,
			language : 'pSCmxkZMavu92T8z',
		),
		$client->messageEntityTextUrl(
			offset : 0,
			length : 85,
			url : 'https://docs.liveproto.dev',
		),
		$client->messageEntityMentionName(
			offset : 0,
			length : 9,
			user_id : 5786260544992068620,
		),
		$client->inputMessageEntityMentionName(
			offset : 0,
			length : 92,
			user_id : $client->get_input_user(user : '@TakNone'),
		),
		$client->messageEntityPhone(
			offset : 0,
			length : 74,
		),
		$client->messageEntityCashtag(
			offset : 0,
			length : 8,
		),
		$client->messageEntityUnderline(
			offset : 0,
			length : 9,
		),
		$client->messageEntityStrike(
			offset : 0,
			length : 24,
		),
		$client->messageEntityBankCard(
			offset : 0,
			length : 5,
		),
		$client->messageEntitySpoiler(
			offset : 0,
			length : 68,
		),
		$client->messageEntityCustomEmoji(
			offset : 0,
			length : 33,
			document_id : 7241914786980766371,
		),
		$client->messageEntityBlockquote(
			collapsed : true,
			offset : 0,
			length : 38,
		),
		$client->messageEntityFormattedDate(
			relative : true,
			short_time : true,
			long_time : true,
			short_date : true,
			long_date : true,
			day_of_week : true,
			offset : 0,
			length : 93,
			date : 22,
		),
		$client->messageEntityDiffInsert(
			offset : 0,
			length : 48,
		),
		$client->messageEntityDiffReplace(
			offset : 0,
			length : 79,
			old_text : 'bBc51rSzD9nyOCQs',
		),
		$client->messageEntityDiffDelete(
			offset : 0,
			length : 9,
		),
		$client->messageEntityTonAddress(
			offset : 0,
			length : 64,
		),
	),
	reply_markup : $client->replyKeyboardHide(
		selective : true,
	),
);
```