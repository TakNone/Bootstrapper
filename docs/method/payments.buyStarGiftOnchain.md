# payments.buyStarGiftOnchain

**Layer** : 237

```tl
payments.buyStarGiftOnchain#5c76a369 flags:# show_name:flags.2?true slug:string expected_amount:long peer:flags.0?InputPeer message:flags.1?TextWithEntities = payments.StarGiftOnchainSalePayload;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **show_name** | [`flags.2?true`](type/true) | NOTHING |
| <mark>slug</mark> | [`string`](type/string) | NOTHING |
| <mark>expected_amount</mark> | [`long`](type/long) | NOTHING |
| **peer** | [`flags.0?InputPeer`](type/InputPeer) | NOTHING |
| **message** | [`flags.1?TextWithEntities`](type/TextWithEntities) | NOTHING |

---

## Result

[payments.StarGiftOnchainSalePayload](type/payments.StarGiftOnchainSalePayload)

---

## Example

```php
$paymentsStarGiftOnchainSalePayload = $client->payments->buyStarGiftOnchain(
	show_name : true,
	slug : '3tUk8oX6SIrmK9Hy',
	expected_amount : -4378435076748266685,
	peer : $client->get_input_peer(peer : '@LiveProtoChat'),
	message : $client->textWithEntities(
		text : 'TBZ7rcg3NIypXiuz',
		entities : array(
			$client->messageEntityUnknown(
				offset : 0,
				length : 6,
			),
			$client->messageEntityMention(
				offset : 0,
				length : 49,
			),
			$client->messageEntityHashtag(
				offset : 0,
				length : 86,
			),
			$client->messageEntityBotCommand(
				offset : 0,
				length : 90,
			),
			$client->messageEntityUrl(
				offset : 0,
				length : 74,
			),
			$client->messageEntityEmail(
				offset : 0,
				length : 37,
			),
			$client->messageEntityBold(
				offset : 0,
				length : 51,
			),
			$client->messageEntityItalic(
				offset : 0,
				length : 23,
			),
			$client->messageEntityCode(
				offset : 0,
				length : 71,
			),
			$client->messageEntityPre(
				offset : 0,
				length : 77,
				language : 'iuVpytohkDTe54q3',
			),
			$client->messageEntityTextUrl(
				offset : 0,
				length : 21,
				url : 'https://docs.liveproto.dev',
			),
			$client->messageEntityMentionName(
				offset : 0,
				length : 73,
				user_id : 4233978148843498242,
			),
			$client->inputMessageEntityMentionName(
				offset : 0,
				length : 73,
				user_id : $client->get_input_user(user : '@TakNone'),
			),
			$client->messageEntityPhone(
				offset : 0,
				length : 55,
			),
			$client->messageEntityCashtag(
				offset : 0,
				length : 65,
			),
			$client->messageEntityUnderline(
				offset : 0,
				length : 87,
			),
			$client->messageEntityStrike(
				offset : 0,
				length : 97,
			),
			$client->messageEntityBankCard(
				offset : 0,
				length : 94,
			),
			$client->messageEntitySpoiler(
				offset : 0,
				length : 69,
			),
			$client->messageEntityCustomEmoji(
				offset : 0,
				length : 75,
				document_id : -3121180638226625684,
			),
			$client->messageEntityBlockquote(
				collapsed : true,
				offset : 0,
				length : 34,
			),
			$client->messageEntityFormattedDate(
				relative : true,
				short_time : true,
				long_time : true,
				short_date : true,
				long_date : true,
				day_of_week : true,
				offset : 0,
				length : 57,
				date : 72,
			),
			$client->messageEntityDiffInsert(
				offset : 0,
				length : 55,
			),
			$client->messageEntityDiffReplace(
				offset : 0,
				length : 4,
				old_text : 'Bb4hpcNMtnKus8k1',
			),
			$client->messageEntityDiffDelete(
				offset : 0,
				length : 68,
			),
			$client->messageEntityTonAddress(
				offset : 0,
				length : 73,
			),
		),
	),
);
```