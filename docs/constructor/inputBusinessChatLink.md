# inputBusinessChatLink

**Description** : *Contains info about a business chat deep link &raquo; to be created by the current account*

**Layer** : 237

```tl
inputBusinessChatLink#11679fa7 flags:# message:string entities:flags.0?Vector<MessageEntity> title:flags.1?string = InputBusinessChatLink;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>message</mark> | [`string`](type/string) | Message to pre-fill in the message input field |
| **entities** | [`flags.0?Vector<MessageEntity>`](type/MessageEntity) | Message entities for styled text |
| **title** | [`flags.1?string`](type/string) | Human-readable name of the link, to simplify management in the UI (only visible to the creator of the link) |

---

## Type

[InputBusinessChatLink](type/InputBusinessChatLink)

---

## Example

```php
$inputBusinessChatLink = $client->inputBusinessChatLink(
	message : 'vx5jBfWi7E31gyo4',
	entities : array(
		$client->messageEntityUnknown(
			offset : 0,
			length : 95,
		),
		$client->messageEntityMention(
			offset : 0,
			length : 96,
		),
		$client->messageEntityHashtag(
			offset : 0,
			length : 72,
		),
		$client->messageEntityBotCommand(
			offset : 0,
			length : 3,
		),
		$client->messageEntityUrl(
			offset : 0,
			length : 17,
		),
		$client->messageEntityEmail(
			offset : 0,
			length : 48,
		),
		$client->messageEntityBold(
			offset : 0,
			length : 60,
		),
		$client->messageEntityItalic(
			offset : 0,
			length : 22,
		),
		$client->messageEntityCode(
			offset : 0,
			length : 35,
		),
		$client->messageEntityPre(
			offset : 0,
			length : 43,
			language : 'etNPAvlYLmGg1J9h',
		),
		$client->messageEntityTextUrl(
			offset : 0,
			length : 31,
			url : 'https://docs.liveproto.dev',
		),
		$client->messageEntityMentionName(
			offset : 0,
			length : 59,
			user_id : 2545238902301710839,
		),
		$client->inputMessageEntityMentionName(
			offset : 0,
			length : 97,
			user_id : $client->get_input_user(user : '@TakNone'),
		),
		$client->messageEntityPhone(
			offset : 0,
			length : 96,
		),
		$client->messageEntityCashtag(
			offset : 0,
			length : 35,
		),
		$client->messageEntityUnderline(
			offset : 0,
			length : 65,
		),
		$client->messageEntityStrike(
			offset : 0,
			length : 57,
		),
		$client->messageEntityBankCard(
			offset : 0,
			length : 84,
		),
		$client->messageEntitySpoiler(
			offset : 0,
			length : 73,
		),
		$client->messageEntityCustomEmoji(
			offset : 0,
			length : 17,
			document_id : -2789726590679187511,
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
			length : 69,
			date : 75,
		),
		$client->messageEntityDiffInsert(
			offset : 0,
			length : 70,
		),
		$client->messageEntityDiffReplace(
			offset : 0,
			length : 78,
			old_text : '95HhVAQ1P4MLBc60',
		),
		$client->messageEntityDiffDelete(
			offset : 0,
			length : 72,
		),
		$client->messageEntityTonAddress(
			offset : 0,
			length : 20,
		),
	),
	title : 'mQjGzvFOMUL2tRsc',
);
```