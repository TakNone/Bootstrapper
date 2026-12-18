# businessChatLink

**Description** : *Contains info about a business chat deep link &raquo; created by the current account*

**Layer** : 237

```tl
businessChatLink#b4ae666f flags:# link:string message:string entities:flags.0?Vector<MessageEntity> title:flags.1?string views:int = BusinessChatLink;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>link</mark> | [`string`](type/string) | Business chat deep link |
| <mark>message</mark> | [`string`](type/string) | Message to pre-fill in the message input field |
| **entities** | [`flags.0?Vector<MessageEntity>`](type/MessageEntity) | Message entities for styled text |
| **title** | [`flags.1?string`](type/string) | Human-readable name of the link, to simplify management in the UI (only visible to the creator of the link) |
| <mark>views</mark> | [`int`](type/int) | Number of times the link was resolved (clicked/scanned/etc...) |

---

## Type

[BusinessChatLink](type/BusinessChatLink)

---

## Example

```php
$businessChatLink = $client->businessChatLink(
	link : 'aykbjViUQxonAEBm',
	message : '9cjE1F5fS0ItOQlW',
	entities : array(
		$client->messageEntityUnknown(
			offset : 0,
			length : 22,
		),
		$client->messageEntityMention(
			offset : 0,
			length : 86,
		),
		$client->messageEntityHashtag(
			offset : 0,
			length : 80,
		),
		$client->messageEntityBotCommand(
			offset : 0,
			length : 100,
		),
		$client->messageEntityUrl(
			offset : 0,
			length : 6,
		),
		$client->messageEntityEmail(
			offset : 0,
			length : 19,
		),
		$client->messageEntityBold(
			offset : 0,
			length : 32,
		),
		$client->messageEntityItalic(
			offset : 0,
			length : 64,
		),
		$client->messageEntityCode(
			offset : 0,
			length : 38,
		),
		$client->messageEntityPre(
			offset : 0,
			length : 11,
			language : 'TWUJFANXtRs4i5bo',
		),
		$client->messageEntityTextUrl(
			offset : 0,
			length : 88,
			url : 'https://docs.liveproto.dev',
		),
		$client->messageEntityMentionName(
			offset : 0,
			length : 94,
			user_id : 8145988378233939350,
		),
		$client->inputMessageEntityMentionName(
			offset : 0,
			length : 79,
			user_id : $client->get_input_user(user : '@TakNone'),
		),
		$client->messageEntityPhone(
			offset : 0,
			length : 93,
		),
		$client->messageEntityCashtag(
			offset : 0,
			length : 78,
		),
		$client->messageEntityUnderline(
			offset : 0,
			length : 28,
		),
		$client->messageEntityStrike(
			offset : 0,
			length : 44,
		),
		$client->messageEntityBankCard(
			offset : 0,
			length : 30,
		),
		$client->messageEntitySpoiler(
			offset : 0,
			length : 36,
		),
		$client->messageEntityCustomEmoji(
			offset : 0,
			length : 70,
			document_id : -1001374012122656375,
		),
		$client->messageEntityBlockquote(
			collapsed : true,
			offset : 0,
			length : 95,
		),
		$client->messageEntityFormattedDate(
			relative : true,
			short_time : true,
			long_time : true,
			short_date : true,
			long_date : true,
			day_of_week : true,
			offset : 0,
			length : 27,
			date : 64,
		),
		$client->messageEntityDiffInsert(
			offset : 0,
			length : 94,
		),
		$client->messageEntityDiffReplace(
			offset : 0,
			length : 99,
			old_text : 's6ZpPg2CQBFTXVDU',
		),
		$client->messageEntityDiffDelete(
			offset : 0,
			length : 49,
		),
		$client->messageEntityTonAddress(
			offset : 0,
			length : 67,
		),
	),
	title : 'Nxp8rRjEFd0u425f',
	views : 33,
);
```