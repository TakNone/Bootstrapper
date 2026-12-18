# inputInvoiceStarGiftResale

**Description** : *Used to buy a collectible gift currently up on resale, see here for more info on the full flow*

**Layer** : 237

```tl
inputInvoiceStarGiftResale#e9b0c658 flags:# ton:flags.0?true show_name:flags.2?true slug:string to_id:InputPeer message:flags.1?TextWithEntities = InputInvoice;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **ton** | [`flags.0?true`](type/true) | Buy the gift using TON |
| **show_name** | [`flags.2?true`](type/true) | NOTHING |
| <mark>slug</mark> | [`string`](type/string) | Slug of the gift to buy |
| <mark>to_id</mark> | [`InputPeer`](type/InputPeer) | The receiver of the gift |
| **message** | [`flags.1?TextWithEntities`](type/TextWithEntities) | NOTHING |

---

## Type

[InputInvoice](type/InputInvoice)

---

## Example

```php
$inputInvoice = $client->inputInvoiceStarGiftResale(
	ton : true,
	show_name : true,
	slug : '1UkirRhwPXNV5IzS',
	to_id : $client->get_input_peer(peer : '@LiveProtoChat'),
	message : $client->textWithEntities(
		text : 'h7EIXTboLHvRNQVu',
		entities : array(
			$client->messageEntityUnknown(
				offset : 0,
				length : 45,
			),
			$client->messageEntityMention(
				offset : 0,
				length : 10,
			),
			$client->messageEntityHashtag(
				offset : 0,
				length : 72,
			),
			$client->messageEntityBotCommand(
				offset : 0,
				length : 58,
			),
			$client->messageEntityUrl(
				offset : 0,
				length : 47,
			),
			$client->messageEntityEmail(
				offset : 0,
				length : 32,
			),
			$client->messageEntityBold(
				offset : 0,
				length : 47,
			),
			$client->messageEntityItalic(
				offset : 0,
				length : 35,
			),
			$client->messageEntityCode(
				offset : 0,
				length : 30,
			),
			$client->messageEntityPre(
				offset : 0,
				length : 33,
				language : 'wR0Sz41YxilvhfAs',
			),
			$client->messageEntityTextUrl(
				offset : 0,
				length : 98,
				url : 'https://docs.liveproto.dev',
			),
			$client->messageEntityMentionName(
				offset : 0,
				length : 35,
				user_id : 5693933894959812596,
			),
			$client->inputMessageEntityMentionName(
				offset : 0,
				length : 83,
				user_id : $client->get_input_user(user : '@TakNone'),
			),
			$client->messageEntityPhone(
				offset : 0,
				length : 25,
			),
			$client->messageEntityCashtag(
				offset : 0,
				length : 83,
			),
			$client->messageEntityUnderline(
				offset : 0,
				length : 54,
			),
			$client->messageEntityStrike(
				offset : 0,
				length : 55,
			),
			$client->messageEntityBankCard(
				offset : 0,
				length : 44,
			),
			$client->messageEntitySpoiler(
				offset : 0,
				length : 70,
			),
			$client->messageEntityCustomEmoji(
				offset : 0,
				length : 92,
				document_id : 8282095356624433165,
			),
			$client->messageEntityBlockquote(
				collapsed : true,
				offset : 0,
				length : 66,
			),
			$client->messageEntityFormattedDate(
				relative : true,
				short_time : true,
				long_time : true,
				short_date : true,
				long_date : true,
				day_of_week : true,
				offset : 0,
				length : 73,
				date : 68,
			),
			$client->messageEntityDiffInsert(
				offset : 0,
				length : 15,
			),
			$client->messageEntityDiffReplace(
				offset : 0,
				length : 87,
				old_text : 'Qyc9JGD5SRuKVzx4',
			),
			$client->messageEntityDiffDelete(
				offset : 0,
				length : 28,
			),
			$client->messageEntityTonAddress(
				offset : 0,
				length : 90,
			),
		),
	),
);
```