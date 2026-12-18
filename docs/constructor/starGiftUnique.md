# starGiftUnique

**Description** : *Represents a collectible star gift, see here &raquo; for more info*

**Layer** : 237

```tl
starGiftUnique#87214192 flags:# require_premium:flags.6?true resale_ton_only:flags.7?true theme_available:flags.9?true burned:flags.14?true crafted:flags.15?true onchain_sale:flags.17?true fixed_sale:flags.19?true my_sale:flags.21?true offer_min_amount:flags.18?long fee_bps:flags.20?int id:long gift_id:long title:string slug:string num:int owner_id:flags.0?Peer owner_name:flags.1?string owner_address:flags.2?string attributes:Vector<StarGiftAttribute> availability_issued:int availability_total:int gift_address:flags.3?string resell_amount:flags.4?Vector<StarsAmount> released_by:flags.5?Peer value_amount:flags.8?long value_currency:flags.8?string value_usd_amount:flags.8?long theme_peer:flags.10?Peer peer_color:flags.11?PeerColor host_id:flags.12?Peer offer_min_stars:flags.13?int craft_chance_permille:flags.16?int = StarGift;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **require_premium** | [`flags.6?true`](type/true) | This gift can only be bought by users with a Premium subscription |
| **resale_ton_only** | [`flags.7?true`](type/true) | Whether the gift can be bought only using Grams |
| **theme_available** | [`flags.9?true`](type/true) | A chat theme associated to this gift is available, see here » for more info on how to use it |
| **burned** | [`flags.14?true`](type/true) | This gift was already used as an ingredient for crafting another collectible gift » |
| **crafted** | [`flags.15?true`](type/true) | This collectible gift was obtained by crafting », not by upgrading a regular gift |
| **onchain_sale** | [`flags.17?true`](type/true) | NOTHING |
| **fixed_sale** | [`flags.19?true`](type/true) | NOTHING |
| **my_sale** | [`flags.21?true`](type/true) | NOTHING |
| **offer_min_amount** | [`flags.18?long`](type/long) | NOTHING |
| **fee_bps** | [`flags.20?int`](type/int) | NOTHING |
| <mark>id</mark> | [`long`](type/long) | Unique identifier of this collectible gift |
| <mark>gift_id</mark> | [`long`](type/long) | ID of the regular gift from which this gift was upgraded (all collectible gifts upgraded from the same gift will have the same gift_id, with different attributes) |
| <mark>title</mark> | [`string`](type/string) | Collectible title |
| <mark>slug</mark> | [`string`](type/string) | Slug that can be used to create a collectible gift deep link », or elsewhere in the API where a collectible slug is accepted |
| <mark>num</mark> | [`int`](type/int) | Unique identifier of this collectible gift among all (already upgraded) collectible gifts of the same type |
| **owner_id** | [`flags.0?Peer`](type/Peer) | The owner of the gift |
| **owner_name** | [`flags.1?string`](type/string) | The name of the owner if neither owner_id nor owner_address are set |
| **owner_address** | [`flags.2?string`](type/string) | For NFTs on the TON blockchain, contains the address of the owner (append it to the ton_blockchain_explorer_url client configuration value » to obtain a link with information about the address) |
| <mark>attributes</mark> | [`Vector<StarGiftAttribute>`](type/StarGiftAttribute) | Collectible attributes |
| <mark>availability_issued</mark> | [`int`](type/int) | Total number of gifts of the same type that were upgraded to a collectible gift |
| <mark>availability_total</mark> | [`int`](type/int) | Total number of gifts of the same type that can be upgraded or were already upgraded to a collectible gift |
| **gift_address** | [`flags.3?string`](type/string) | For NFTs on the TON blockchain, contains the address of the NFT (append it to the ton_blockchain_explorer_url client configuration value » to obtain a link with information about the address) |
| **resell_amount** | [`flags.4?Vector<StarsAmount>`](type/StarsAmount) | Resale price of the gift |
| **released_by** | [`flags.5?Peer`](type/Peer) | This gift was released by the specified peer |
| **value_amount** | [`flags.8?long`](type/long) | Estimated price of the gift |
| **value_currency** | [`flags.8?string`](type/string) | Currency for the gift's estimated price |
| **value_usd_amount** | [`flags.8?long`](type/long) | Estimated price of the gift in USD cents |
| **theme_peer** | [`flags.10?Peer`](type/Peer) | The current chat where the associated chat theme is installed, if any (gift-based themes can only be installed in one chat at a time) |
| **peer_color** | [`flags.11?PeerColor`](type/PeerColor) | Can contain a collectible message palette » |
| **host_id** | [`flags.12?Peer`](type/Peer) | If set, the gift is currently hosted on the specified user or channel profile », while ownership remains with the TON wallet in owner_address |
| **offer_min_stars** | [`flags.13?int`](type/int) | If set, you can send a purchase offer for this gift »: the minimum offer price is specified in this flag |
| **craft_chance_permille** | [`flags.16?int`](type/int) | Success probability, per 1000, contributed by this gift when it is used for crafting » |

---

## Type

[StarGift](type/StarGift)

---

## Example

```php
$starGift = $client->starGiftUnique(
	require_premium : true,
	resale_ton_only : true,
	theme_available : true,
	burned : true,
	crafted : true,
	onchain_sale : true,
	fixed_sale : true,
	my_sale : true,
	offer_min_amount : 5378453586043528112,
	fee_bps : 18,
	id : 3731447802878681127,
	gift_id : 6576368808576340011,
	title : 'XW61tSauxzevkbLB',
	slug : 'ygVeCG1JT68UXDnu',
	num : 9,
	owner_id : $client->peerUser(
		user_id : -1611999806873956526,
	),
	owner_name : 'kbNMcn01R7pEuBFY',
	owner_address : 'ZVkl7fxXFuJyea3g',
	attributes : array(
		$client->starGiftAttributeModel(
			crafted : true,
			name : 'SjknNl6WKdF3mIsJ',
			document : $client->documentEmpty(
				id : -8753655133818064152,
			),
			rarity : $client->starGiftAttributeRarity(
				permille : 47,
			),
		),
		$client->starGiftAttributePattern(
			name : 'p2k1zqotwY08K3V5',
			document : $client->documentEmpty(
				id : -5215460530472114552,
			),
			rarity : $client->starGiftAttributeRarity(
				permille : 65,
			),
		),
		$client->starGiftAttributeBackdrop(
			name : '1PpkDfcY5oz6L9ts',
			backdrop_id : 8,
			center_color : 69,
			edge_color : 50,
			pattern_color : 55,
			text_color : 22,
			rarity : $client->starGiftAttributeRarity(
				permille : 33,
			),
		),
		$client->starGiftAttributeOriginalDetails(
			sender_id : $client->peerUser(
				user_id : -1096619466988825109,
			),
			recipient_id : $client->peerUser(
				user_id : -4503046268018092229,
			),
			date : 43,
			message : $client->textWithEntities(
				text : '1HDitcMxUO7J4spB',
				entities : array(
					$client->messageEntityUnknown(
						offset : 0,
						length : 88,
					),
					$client->messageEntityMention(
						offset : 0,
						length : 76,
					),
					$client->messageEntityHashtag(
						offset : 0,
						length : 43,
					),
					$client->messageEntityBotCommand(
						offset : 0,
						length : 25,
					),
					$client->messageEntityUrl(
						offset : 0,
						length : 28,
					),
					$client->messageEntityEmail(
						offset : 0,
						length : 28,
					),
					$client->messageEntityBold(
						offset : 0,
						length : 90,
					),
					$client->messageEntityItalic(
						offset : 0,
						length : 4,
					),
					$client->messageEntityCode(
						offset : 0,
						length : 82,
					),
					$client->messageEntityPre(
						offset : 0,
						length : 54,
						language : 'Q7CLqEhzdImK43Dw',
					),
					$client->messageEntityTextUrl(
						offset : 0,
						length : 0,
						url : 'https://docs.liveproto.dev',
					),
					$client->messageEntityMentionName(
						offset : 0,
						length : 84,
						user_id : -7879725113343308522,
					),
					$client->inputMessageEntityMentionName(
						offset : 0,
						length : 93,
						user_id : $client->get_input_user(user : '@TakNone'),
					),
					$client->messageEntityPhone(
						offset : 0,
						length : 6,
					),
					$client->messageEntityCashtag(
						offset : 0,
						length : 55,
					),
					$client->messageEntityUnderline(
						offset : 0,
						length : 38,
					),
					$client->messageEntityStrike(
						offset : 0,
						length : 62,
					),
					$client->messageEntityBankCard(
						offset : 0,
						length : 41,
					),
					$client->messageEntitySpoiler(
						offset : 0,
						length : 78,
					),
					$client->messageEntityCustomEmoji(
						offset : 0,
						length : 50,
						document_id : 4786646367334811172,
					),
					$client->messageEntityBlockquote(
						collapsed : true,
						offset : 0,
						length : 12,
					),
					$client->messageEntityFormattedDate(
						relative : true,
						short_time : true,
						long_time : true,
						short_date : true,
						long_date : true,
						day_of_week : true,
						offset : 0,
						length : 70,
						date : 55,
					),
					$client->messageEntityDiffInsert(
						offset : 0,
						length : 28,
					),
					$client->messageEntityDiffReplace(
						offset : 0,
						length : 76,
						old_text : 'WS63FRwimCD5EdeV',
					),
					$client->messageEntityDiffDelete(
						offset : 0,
						length : 73,
					),
					$client->messageEntityTonAddress(
						offset : 0,
						length : 82,
					),
				),
			),
		),
	),
	availability_issued : 7,
	availability_total : 83,
	gift_address : '80IY596GrKaSNQXZ',
	resell_amount : array(
		$client->starsAmount(
			amount : 3465794740217154814,
			nanos : 11,
		),
		$client->starsTonAmount(
			amount : 7739059424593001942,
		),
	),
	released_by : $client->peerUser(
		user_id : 1520911764159285275,
	),
	value_amount : 761468486552974800,
	value_currency : 'UKMdIW0mQp2ZghrV',
	value_usd_amount : 1330034413971185876,
	theme_peer : $client->peerUser(
		user_id : 8539110710770909624,
	),
	peer_color : $client->peerColor(
		color : 10,
		background_emoji_id : -1255697150391991164,
	),
	host_id : $client->peerUser(
		user_id : 6607716072868012898,
	),
	offer_min_stars : 51,
	craft_chance_permille : 73,
);
```