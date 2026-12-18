# botInlineMediaResult

**Description** : *Media result*

**Layer** : 237

```tl
botInlineMediaResult#17db940b flags:# id:string type:string photo:flags.0?Photo document:flags.1?Document title:flags.2?string description:flags.3?string send_message:BotInlineMessage = BotInlineResult;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>id</mark> | [`string`](type/string) | Result ID |
| <mark>type</mark> | [`string`](type/string) | Result type (see bot API docs) |
| **photo** | [`flags.0?Photo`](type/Photo) | If type is photo, the photo to send |
| **document** | [`flags.1?Document`](type/Document) | If type is document, the document to send |
| **title** | [`flags.2?string`](type/string) | Result title |
| **description** | [`flags.3?string`](type/string) | Description |
| <mark>send_message</mark> | [`BotInlineMessage`](type/BotInlineMessage) | Depending on the type and on the constructor, contains the caption of the media or the content of the message to be sent instead of the media |

---

## Type

[BotInlineResult](type/BotInlineResult)

---

## Example

```php
$botInlineResult = $client->botInlineMediaResult(
	id : 'fILrVcJAgwKxyv6s',
	type : 'WIbASjapKXBUw0c6',
	photo : $client->photoEmpty(
		id : 7345174116518018103,
	),
	document : $client->documentEmpty(
		id : -3697642505817923028,
	),
	title : 'jOrecPqN0bsC9ZVQ',
	description : 'ctCW8SXNigDZ7f1K',
	send_message : $client->botInlineMessageMediaAuto(
		invert_media : true,
		message : 'XD8iYtgQq12Ceb0W',
		entities : array(
			$client->messageEntityUnknown(
				offset : 0,
				length : 38,
			),
			$client->messageEntityMention(
				offset : 0,
				length : 60,
			),
			$client->messageEntityHashtag(
				offset : 0,
				length : 25,
			),
			$client->messageEntityBotCommand(
				offset : 0,
				length : 83,
			),
			$client->messageEntityUrl(
				offset : 0,
				length : 66,
			),
			$client->messageEntityEmail(
				offset : 0,
				length : 50,
			),
			$client->messageEntityBold(
				offset : 0,
				length : 8,
			),
			$client->messageEntityItalic(
				offset : 0,
				length : 75,
			),
			$client->messageEntityCode(
				offset : 0,
				length : 93,
			),
			$client->messageEntityPre(
				offset : 0,
				length : 68,
				language : '7Fyr6P1g3C9LKQXq',
			),
			$client->messageEntityTextUrl(
				offset : 0,
				length : 86,
				url : 'https://docs.liveproto.dev',
			),
			$client->messageEntityMentionName(
				offset : 0,
				length : 74,
				user_id : 2723290377704999383,
			),
			$client->inputMessageEntityMentionName(
				offset : 0,
				length : 29,
				user_id : $client->get_input_user(user : '@TakNone'),
			),
			$client->messageEntityPhone(
				offset : 0,
				length : 61,
			),
			$client->messageEntityCashtag(
				offset : 0,
				length : 27,
			),
			$client->messageEntityUnderline(
				offset : 0,
				length : 95,
			),
			$client->messageEntityStrike(
				offset : 0,
				length : 21,
			),
			$client->messageEntityBankCard(
				offset : 0,
				length : 62,
			),
			$client->messageEntitySpoiler(
				offset : 0,
				length : 33,
			),
			$client->messageEntityCustomEmoji(
				offset : 0,
				length : 73,
				document_id : 1744416669882692528,
			),
			$client->messageEntityBlockquote(
				collapsed : true,
				offset : 0,
				length : 35,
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
				date : 77,
			),
			$client->messageEntityDiffInsert(
				offset : 0,
				length : 92,
			),
			$client->messageEntityDiffReplace(
				offset : 0,
				length : 3,
				old_text : 'aQjn3Wb5I7kxUVZ9',
			),
			$client->messageEntityDiffDelete(
				offset : 0,
				length : 55,
			),
			$client->messageEntityTonAddress(
				offset : 0,
				length : 27,
			),
		),
		reply_markup : $client->replyKeyboardHide(
			selective : true,
		),
	),
);
```