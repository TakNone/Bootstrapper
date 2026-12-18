# inputInvoiceStarGiftAuctionBid

**Description** : *Used to place a bid in a collectible gift auction &raquo;*

**Layer** : 237

```tl
inputInvoiceStarGiftAuctionBid#1ecafa10 flags:# hide_name:flags.0?true update_bid:flags.2?true peer:flags.3?InputPeer gift_id:long bid_amount:long message:flags.1?TextWithEntities = InputInvoice;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **hide_name** | [`flags.0?true`](type/true) | If set, your name will be hidden if the destination peer decides to display the gift on their profile (they will still see that you sent the gift).    Must not be set when updating an existing bid, as the value cannot be changed for existing bids |
| **update_bid** | [`flags.2?true`](type/true) | Must be set when increasing an already existing bid |
| **peer** | [`flags.3?InputPeer`](type/InputPeer) | Identifier of the user or channel (only if channelFull.stargifts_available is set) that will receive the gift |
| <mark>gift_id</mark> | [`long`](type/long) | Identifier of the gift, from starGift.id |
| <mark>bid_amount</mark> | [`long`](type/long) | Total amount of the bid in Telegram Stars |
| **message** | [`flags.1?TextWithEntities`](type/TextWithEntities) | Optional message that will be attached with the gift if we end up winning this round: the maximum length for this field is specified in the stargifts_message_length_max client configuration value ».    Must not be set when updating an existing bid, as the value cannot be changed for existing bids |

---

## Type

[InputInvoice](type/InputInvoice)

---

## Example

```php
$inputInvoice = $client->inputInvoiceStarGiftAuctionBid(
	hide_name : true,
	update_bid : true,
	peer : $client->get_input_peer(peer : '@LiveProtoChat'),
	gift_id : -7346725903873440697,
	bid_amount : 8778637838699876631,
	message : $client->textWithEntities(
		text : '4hEWjxPRwldrDuKL',
		entities : array(
			$client->messageEntityUnknown(
				offset : 0,
				length : 38,
			),
			$client->messageEntityMention(
				offset : 0,
				length : 46,
			),
			$client->messageEntityHashtag(
				offset : 0,
				length : 32,
			),
			$client->messageEntityBotCommand(
				offset : 0,
				length : 3,
			),
			$client->messageEntityUrl(
				offset : 0,
				length : 88,
			),
			$client->messageEntityEmail(
				offset : 0,
				length : 63,
			),
			$client->messageEntityBold(
				offset : 0,
				length : 65,
			),
			$client->messageEntityItalic(
				offset : 0,
				length : 82,
			),
			$client->messageEntityCode(
				offset : 0,
				length : 35,
			),
			$client->messageEntityPre(
				offset : 0,
				length : 13,
				language : 'PNKCpOWvX82sjy79',
			),
			$client->messageEntityTextUrl(
				offset : 0,
				length : 75,
				url : 'https://docs.liveproto.dev',
			),
			$client->messageEntityMentionName(
				offset : 0,
				length : 21,
				user_id : 6135625773330936094,
			),
			$client->inputMessageEntityMentionName(
				offset : 0,
				length : 26,
				user_id : $client->get_input_user(user : '@TakNone'),
			),
			$client->messageEntityPhone(
				offset : 0,
				length : 45,
			),
			$client->messageEntityCashtag(
				offset : 0,
				length : 46,
			),
			$client->messageEntityUnderline(
				offset : 0,
				length : 38,
			),
			$client->messageEntityStrike(
				offset : 0,
				length : 33,
			),
			$client->messageEntityBankCard(
				offset : 0,
				length : 52,
			),
			$client->messageEntitySpoiler(
				offset : 0,
				length : 5,
			),
			$client->messageEntityCustomEmoji(
				offset : 0,
				length : 92,
				document_id : 219909884643500750,
			),
			$client->messageEntityBlockquote(
				collapsed : true,
				offset : 0,
				length : 56,
			),
			$client->messageEntityFormattedDate(
				relative : true,
				short_time : true,
				long_time : true,
				short_date : true,
				long_date : true,
				day_of_week : true,
				offset : 0,
				length : 47,
				date : 28,
			),
			$client->messageEntityDiffInsert(
				offset : 0,
				length : 65,
			),
			$client->messageEntityDiffReplace(
				offset : 0,
				length : 54,
				old_text : 'Npht1EQ4gH9lKOU6',
			),
			$client->messageEntityDiffDelete(
				offset : 0,
				length : 21,
			),
			$client->messageEntityTonAddress(
				offset : 0,
				length : 26,
			),
		),
	),
);
```