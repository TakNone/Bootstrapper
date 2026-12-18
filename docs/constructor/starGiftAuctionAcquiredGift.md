# starGiftAuctionAcquiredGift

**Description** : *Describes a gift that the current user won in an auction*

**Layer** : 237

```tl
starGiftAuctionAcquiredGift#42b00348 flags:# name_hidden:flags.0?true peer:Peer date:int bid_amount:long round:int pos:int message:flags.1?TextWithEntities gift_num:flags.2?int = StarGiftAuctionAcquiredGift;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **name_hidden** | [`flags.0?true`](type/true) | If set, your name will be hidden if the destination peer decides to display the gift on their profile (they will still see that you sent the gift) |
| <mark>peer</mark> | [`Peer`](type/Peer) | The peer that received the gift |
| <mark>date</mark> | [`int`](type/int) | When was the gift obtained |
| <mark>bid_amount</mark> | [`long`](type/long) | The amount in Telegram Stars that was bid in order to obtain the gift |
| <mark>round</mark> | [`int`](type/int) | The round number where the gift was obtained |
| <mark>pos</mark> | [`int`](type/int) | The position of the gift in the auction |
| **message** | [`flags.1?TextWithEntities`](type/TextWithEntities) | Optional message that attached with the gift, passed when making the bid |
| **gift_num** | [`flags.2?int`](type/int) | If set, the collectible number of the won gift among all collectibles of the same type. This field is optional because only auction collectibles won before this field was introduced in the API will not have this flag set |

---

## Type

[StarGiftAuctionAcquiredGift](type/StarGiftAuctionAcquiredGift)

---

## Example

```php
$starGiftAuctionAcquiredGift = $client->starGiftAuctionAcquiredGift(
	name_hidden : true,
	peer : $client->peerUser(
		user_id : 6521830544761862354,
	),
	date : 89,
	bid_amount : 339356790358170531,
	round : 69,
	pos : 38,
	message : $client->textWithEntities(
		text : 'NXq9sDrA8yTLMO4V',
		entities : array(
			$client->messageEntityUnknown(
				offset : 0,
				length : 16,
			),
			$client->messageEntityMention(
				offset : 0,
				length : 53,
			),
			$client->messageEntityHashtag(
				offset : 0,
				length : 79,
			),
			$client->messageEntityBotCommand(
				offset : 0,
				length : 81,
			),
			$client->messageEntityUrl(
				offset : 0,
				length : 56,
			),
			$client->messageEntityEmail(
				offset : 0,
				length : 15,
			),
			$client->messageEntityBold(
				offset : 0,
				length : 20,
			),
			$client->messageEntityItalic(
				offset : 0,
				length : 79,
			),
			$client->messageEntityCode(
				offset : 0,
				length : 32,
			),
			$client->messageEntityPre(
				offset : 0,
				length : 40,
				language : 'm6OgANL3ZjV5Ky0i',
			),
			$client->messageEntityTextUrl(
				offset : 0,
				length : 95,
				url : 'https://docs.liveproto.dev',
			),
			$client->messageEntityMentionName(
				offset : 0,
				length : 16,
				user_id : 7151544563004324225,
			),
			$client->inputMessageEntityMentionName(
				offset : 0,
				length : 75,
				user_id : $client->get_input_user(user : '@TakNone'),
			),
			$client->messageEntityPhone(
				offset : 0,
				length : 67,
			),
			$client->messageEntityCashtag(
				offset : 0,
				length : 21,
			),
			$client->messageEntityUnderline(
				offset : 0,
				length : 83,
			),
			$client->messageEntityStrike(
				offset : 0,
				length : 40,
			),
			$client->messageEntityBankCard(
				offset : 0,
				length : 82,
			),
			$client->messageEntitySpoiler(
				offset : 0,
				length : 78,
			),
			$client->messageEntityCustomEmoji(
				offset : 0,
				length : 80,
				document_id : 4963925603439698483,
			),
			$client->messageEntityBlockquote(
				collapsed : true,
				offset : 0,
				length : 18,
			),
			$client->messageEntityFormattedDate(
				relative : true,
				short_time : true,
				long_time : true,
				short_date : true,
				long_date : true,
				day_of_week : true,
				offset : 0,
				length : 35,
				date : 61,
			),
			$client->messageEntityDiffInsert(
				offset : 0,
				length : 97,
			),
			$client->messageEntityDiffReplace(
				offset : 0,
				length : 69,
				old_text : 'q1feKgQBr6AOCEPn',
			),
			$client->messageEntityDiffDelete(
				offset : 0,
				length : 20,
			),
			$client->messageEntityTonAddress(
				offset : 0,
				length : 14,
			),
		),
	),
	gift_num : 68,
);
```