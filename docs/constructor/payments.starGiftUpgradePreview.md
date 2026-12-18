# payments.starGiftUpgradePreview

**Description** : *A preview of the possible attributes \(chosen randomly\) a gift &raquo; can receive after upgrading it to a collectible gift &raquo;, see here &raquo; for more info*

**Layer** : 237

```tl
payments.starGiftUpgradePreview#3de1dfed sample_attributes:Vector<StarGiftAttribute> prices:Vector<StarGiftUpgradePrice> next_prices:Vector<StarGiftUpgradePrice> = payments.StarGiftUpgradePreview;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>sample_attributes</mark> | [`Vector<StarGiftAttribute>`](type/StarGiftAttribute) | Possible gift attributes |
| <mark>prices</mark> | [`Vector<StarGiftUpgradePrice>`](type/StarGiftUpgradePrice) | Contains a similar list of upgrade prices and timestamps, not as granular as in next_prices (i.e. prices are approximately 1 month apart), to be used mainly to scale the price graph, and to show a more general future overview of the upgrade price |
| <mark>next_prices</mark> | [`Vector<StarGiftUpgradePrice>`](type/StarGiftUpgradePrice) | Contains the current upgrade price and a list of future prices, each associated to a UNIX timestamp that indicates when the price comes in effect (the current price is valid only until the next one comes into effect, and so on for all prices in the list) |

---

## Type

[payments.StarGiftUpgradePreview](type/payments.StarGiftUpgradePreview)

---

## Example

```php
$paymentsStarGiftUpgradePreview = $client->payments->starGiftUpgradePreview(
	sample_attributes : array(
		$client->starGiftAttributeModel(
			crafted : true,
			name : 'pK7zVh9gZoJnR1yb',
			document : $client->documentEmpty(
				id : -6512045759105537247,
			),
			rarity : $client->starGiftAttributeRarity(
				permille : 52,
			),
		),
		$client->starGiftAttributePattern(
			name : 'YiEnxbkumJTor3F7',
			document : $client->documentEmpty(
				id : -3935515570899339365,
			),
			rarity : $client->starGiftAttributeRarity(
				permille : 75,
			),
		),
		$client->starGiftAttributeBackdrop(
			name : 'Yp6rxmz0a5T1Mqhk',
			backdrop_id : 36,
			center_color : 87,
			edge_color : 40,
			pattern_color : 34,
			text_color : 55,
			rarity : $client->starGiftAttributeRarity(
				permille : 33,
			),
		),
		$client->starGiftAttributeOriginalDetails(
			sender_id : $client->peerUser(
				user_id : 6578777705533813056,
			),
			recipient_id : $client->peerUser(
				user_id : -2663933032813177618,
			),
			date : 1,
			message : $client->textWithEntities(
				text : 'wt2bEeX47gUGhNPW',
				entities : array(
					$client->messageEntityUnknown(
						offset : 0,
						length : 5,
					),
					$client->messageEntityMention(
						offset : 0,
						length : 96,
					),
					$client->messageEntityHashtag(
						offset : 0,
						length : 50,
					),
					$client->messageEntityBotCommand(
						offset : 0,
						length : 9,
					),
					$client->messageEntityUrl(
						offset : 0,
						length : 10,
					),
					$client->messageEntityEmail(
						offset : 0,
						length : 67,
					),
					$client->messageEntityBold(
						offset : 0,
						length : 88,
					),
					$client->messageEntityItalic(
						offset : 0,
						length : 42,
					),
					$client->messageEntityCode(
						offset : 0,
						length : 88,
					),
					$client->messageEntityPre(
						offset : 0,
						length : 86,
						language : 'ZFnTCEOLDV3NU4vh',
					),
					$client->messageEntityTextUrl(
						offset : 0,
						length : 81,
						url : 'https://docs.liveproto.dev',
					),
					$client->messageEntityMentionName(
						offset : 0,
						length : 1,
						user_id : -2641018657442390057,
					),
					$client->inputMessageEntityMentionName(
						offset : 0,
						length : 36,
						user_id : $client->get_input_user(user : '@TakNone'),
					),
					$client->messageEntityPhone(
						offset : 0,
						length : 88,
					),
					$client->messageEntityCashtag(
						offset : 0,
						length : 65,
					),
					$client->messageEntityUnderline(
						offset : 0,
						length : 2,
					),
					$client->messageEntityStrike(
						offset : 0,
						length : 30,
					),
					$client->messageEntityBankCard(
						offset : 0,
						length : 38,
					),
					$client->messageEntitySpoiler(
						offset : 0,
						length : 75,
					),
					$client->messageEntityCustomEmoji(
						offset : 0,
						length : 54,
						document_id : -5015010215341912804,
					),
					$client->messageEntityBlockquote(
						collapsed : true,
						offset : 0,
						length : 36,
					),
					$client->messageEntityFormattedDate(
						relative : true,
						short_time : true,
						long_time : true,
						short_date : true,
						long_date : true,
						day_of_week : true,
						offset : 0,
						length : 87,
						date : 32,
					),
					$client->messageEntityDiffInsert(
						offset : 0,
						length : 45,
					),
					$client->messageEntityDiffReplace(
						offset : 0,
						length : 94,
						old_text : 'NZ2BubFkt3cX61w9',
					),
					$client->messageEntityDiffDelete(
						offset : 0,
						length : 95,
					),
					$client->messageEntityTonAddress(
						offset : 0,
						length : 34,
					),
				),
			),
		),
	),
	prices : array(
		$client->starGiftUpgradePrice(
			date : 35,
			upgrade_stars : 7418770689944192086,
		),
	),
	next_prices : array(
		$client->starGiftUpgradePrice(
			date : 95,
			upgrade_stars : -8440296223461191913,
		),
	),
);
```