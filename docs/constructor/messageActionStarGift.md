# messageActionStarGift

**Description** : *You received a gift, see here &raquo; for more info*

**Layer** : 237

```tl
messageActionStarGift#ea2c31d3 flags:# name_hidden:flags.0?true saved:flags.2?true converted:flags.3?true upgraded:flags.5?true refunded:flags.9?true can_upgrade:flags.10?true prepaid_upgrade:flags.13?true upgrade_separate:flags.16?true auction_acquired:flags.17?true gift:StarGift message:flags.1?TextWithEntities convert_stars:flags.4?long upgrade_msg_id:flags.5?int upgrade_stars:flags.8?long from_id:flags.11?Peer peer:flags.12?Peer saved_id:flags.12?long prepaid_upgrade_hash:flags.14?string gift_msg_id:flags.15?int to_id:flags.18?Peer gift_num:flags.19?int = MessageAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **name_hidden** | [`flags.0?true`](type/true) | If set, the name of the sender of the gift will be hidden if the destination user decides to display the gift on their profile |
| **saved** | [`flags.2?true`](type/true) | Whether this gift was added to the destination user's profile (may be toggled using payments.saveStarGift and fetched using payments.getSavedStarGifts) |
| **converted** | [`flags.3?true`](type/true) | Whether this gift was converted to Telegram Stars and cannot be displayed on the profile anymore |
| **upgraded** | [`flags.5?true`](type/true) | This gift was upgraded to a collectible gift » |
| **refunded** | [`flags.9?true`](type/true) | This gift is not available anymore because a request to refund the payment related to this gift was made, and the money was returned |
| **can_upgrade** | [`flags.10?true`](type/true) | If set, this gift can be upgraded to a collectible gift; can only be set for the receiver of a gift |
| **prepaid_upgrade** | [`flags.13?true`](type/true) | The sender has already pre-paid for the upgrade of this gift to a collectible gift |
| **upgrade_separate** | [`flags.16?true`](type/true) | This service message is the notification of a separate pre-payment for the upgrade of a gift we own |
| **auction_acquired** | [`flags.17?true`](type/true) | If set, this gift was acquired in a collectible gifts auction » |
| <mark>gift</mark> | [`StarGift`](type/StarGift) | Info about the gift |
| **message** | [`flags.1?TextWithEntities`](type/TextWithEntities) | Additional message from the sender of the gift |
| **convert_stars** | [`flags.4?long`](type/long) | The receiver of this gift may convert it to this many Telegram Stars, instead of displaying it on their profile page.convert_stars will be equal to stars only if the gift was bought using recently bought Telegram Stars, otherwise it will be less than stars |
| **upgrade_msg_id** | [`flags.5?int`](type/int) | If set, this gift was upgraded to a collectible gift, and the corresponding messageActionStarGiftUnique is available at the specified message ID |
| **upgrade_stars** | [`flags.8?long`](type/long) | The number of Telegram Stars the user can pay to convert the gift into a collectible gift » |
| **from_id** | [`flags.11?Peer`](type/Peer) | Sender of the gift (unset for anonymous gifts) |
| **peer** | [`flags.12?Peer`](type/Peer) | Receiver of the gift |
| **saved_id** | [`flags.12?long`](type/long) | For channel gifts, ID to use in inputSavedStarGiftChat constructors |
| **prepaid_upgrade_hash** | [`flags.14?string`](type/string) | Hash to prepay for a gift upgrade separately » |
| **gift_msg_id** | [`flags.15?int`](type/int) | For separate upgrades, the identifier of the message with the gift whose upgrade was prepaid (only valid for the receiver of the service message) |
| **to_id** | [`flags.18?Peer`](type/Peer) | For gifts acquired in an auction » (i.e. when auction_acquired is set), the peer the gift was assigned to; only present if the target peer is different from the bidder, in which case it will only be present to the messageActionStarGift sent to the bidder, not to the messageActionStarGift sent to the target peer |
| **gift_num** | [`flags.19?int`](type/int) | For gifts acquired in an auction », the collectible number of the won collectible gift »; this field is disjoint from auction_acquired because only auction collectibles won before this field was introduced in the API will not have this flag set |

---

## Type

[MessageAction](type/MessageAction)

---

## Example

```php
$messageAction = $client->messageActionStarGift(
	name_hidden : true,
	saved : true,
	converted : true,
	upgraded : true,
	refunded : true,
	can_upgrade : true,
	prepaid_upgrade : true,
	upgrade_separate : true,
	auction_acquired : true,
	gift : $client->starGift(
		limited : true,
		sold_out : true,
		birthday : true,
		require_premium : true,
		limited_per_user : true,
		peer_color_available : true,
		auction : true,
		new : true,
		id : 7424849603221686450,
		sticker : $client->documentEmpty(
			id : -6723264970904101091,
		),
		stars : 3237443873563298247,
		availability_remains : 36,
		availability_total : 1,
		availability_resale : 5971428352901063209,
		convert_stars : -5483019148669454380,
		first_sale_date : 40,
		last_sale_date : 76,
		upgrade_stars : -5642862145277526408,
		resell_min_stars : 6321195145389524619,
		title : 'c3pyl8x4Una65QXF',
		released_by : $client->peerUser(
			user_id : 8007853793288655346,
		),
		per_user_total : 79,
		per_user_remains : 42,
		locked_until_date : 33,
		auction_slug : 'AgPiKJHXdz5pNeIb',
		gifts_per_round : 32,
		auction_start_date : 21,
		upgrade_variants : 22,
		background : $client->starGiftBackground(
			center_color : 100,
			edge_color : 11,
			text_color : 80,
		),
	),
	message : $client->textWithEntities(
		text : 'QnomAr5MWEfpjvTL',
		entities : array(
			$client->messageEntityUnknown(
				offset : 0,
				length : 36,
			),
			$client->messageEntityMention(
				offset : 0,
				length : 89,
			),
			$client->messageEntityHashtag(
				offset : 0,
				length : 70,
			),
			$client->messageEntityBotCommand(
				offset : 0,
				length : 49,
			),
			$client->messageEntityUrl(
				offset : 0,
				length : 48,
			),
			$client->messageEntityEmail(
				offset : 0,
				length : 57,
			),
			$client->messageEntityBold(
				offset : 0,
				length : 63,
			),
			$client->messageEntityItalic(
				offset : 0,
				length : 72,
			),
			$client->messageEntityCode(
				offset : 0,
				length : 61,
			),
			$client->messageEntityPre(
				offset : 0,
				length : 97,
				language : 'y1YKWiEPF8VLnfoI',
			),
			$client->messageEntityTextUrl(
				offset : 0,
				length : 30,
				url : 'https://docs.liveproto.dev',
			),
			$client->messageEntityMentionName(
				offset : 0,
				length : 56,
				user_id : -4644659601806444215,
			),
			$client->inputMessageEntityMentionName(
				offset : 0,
				length : 59,
				user_id : $client->get_input_user(user : '@TakNone'),
			),
			$client->messageEntityPhone(
				offset : 0,
				length : 0,
			),
			$client->messageEntityCashtag(
				offset : 0,
				length : 38,
			),
			$client->messageEntityUnderline(
				offset : 0,
				length : 69,
			),
			$client->messageEntityStrike(
				offset : 0,
				length : 39,
			),
			$client->messageEntityBankCard(
				offset : 0,
				length : 46,
			),
			$client->messageEntitySpoiler(
				offset : 0,
				length : 44,
			),
			$client->messageEntityCustomEmoji(
				offset : 0,
				length : 29,
				document_id : -2011984118557677610,
			),
			$client->messageEntityBlockquote(
				collapsed : true,
				offset : 0,
				length : 45,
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
				date : 79,
			),
			$client->messageEntityDiffInsert(
				offset : 0,
				length : 28,
			),
			$client->messageEntityDiffReplace(
				offset : 0,
				length : 48,
				old_text : 'Oq7NZHlcknQGgmf8',
			),
			$client->messageEntityDiffDelete(
				offset : 0,
				length : 50,
			),
			$client->messageEntityTonAddress(
				offset : 0,
				length : 37,
			),
		),
	),
	convert_stars : 7597822760926147401,
	upgrade_msg_id : 88,
	upgrade_stars : -8220937658886226981,
	from_id : $client->peerUser(
		user_id : -4391483316913731975,
	),
	peer : $client->peerUser(
		user_id : 712723600597650261,
	),
	saved_id : 4521829372539247726,
	prepaid_upgrade_hash : 'JMbELqU2OSpaVX6D',
	gift_msg_id : 46,
	to_id : $client->peerUser(
		user_id : -4193321726459231033,
	),
	gift_num : 78,
);
```