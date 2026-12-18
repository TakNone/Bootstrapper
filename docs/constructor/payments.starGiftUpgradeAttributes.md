# payments.starGiftUpgradeAttributes

**Description** : *List of just the collectible attributes that may appear for a gift type once it&#039;s upgraded to a collectible gift &raquo;*

**Layer** : 237

```tl
payments.starGiftUpgradeAttributes#46c6e36f attributes:Vector<StarGiftAttribute> = payments.StarGiftUpgradeAttributes;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>attributes</mark> | [`Vector<StarGiftAttribute>`](type/StarGiftAttribute) | Full list of possible attributes that may be assigned when gifts of the specified type are turned into collectible gifts », including craft-only models marked with starGiftAttributeModel.crafted |

---

## Type

[payments.StarGiftUpgradeAttributes](type/payments.StarGiftUpgradeAttributes)

---

## Example

```php
$paymentsStarGiftUpgradeAttributes = $client->payments->starGiftUpgradeAttributes(
	attributes : array(
		$client->starGiftAttributeModel(
			crafted : true,
			name : 'qSV32Urh7RJbIfmt',
			document : $client->documentEmpty(
				id : -6495097524755816828,
			),
			rarity : $client->starGiftAttributeRarity(
				permille : 61,
			),
		),
		$client->starGiftAttributePattern(
			name : '4QRqbUuK6E1yaekj',
			document : $client->documentEmpty(
				id : 5056523350732264057,
			),
			rarity : $client->starGiftAttributeRarity(
				permille : 17,
			),
		),
		$client->starGiftAttributeBackdrop(
			name : 'U0vVtGpa56nCiKYS',
			backdrop_id : 10,
			center_color : 59,
			edge_color : 63,
			pattern_color : 11,
			text_color : 33,
			rarity : $client->starGiftAttributeRarity(
				permille : 4,
			),
		),
		$client->starGiftAttributeOriginalDetails(
			sender_id : $client->peerUser(
				user_id : 6577515841005846528,
			),
			recipient_id : $client->peerUser(
				user_id : 1300817089805351068,
			),
			date : 65,
			message : $client->textWithEntities(
				text : 'BEQyXPR3ejnuagHS',
				entities : array(
					$client->messageEntityUnknown(
						offset : 0,
						length : 96,
					),
					$client->messageEntityMention(
						offset : 0,
						length : 48,
					),
					$client->messageEntityHashtag(
						offset : 0,
						length : 95,
					),
					$client->messageEntityBotCommand(
						offset : 0,
						length : 16,
					),
					$client->messageEntityUrl(
						offset : 0,
						length : 0,
					),
					$client->messageEntityEmail(
						offset : 0,
						length : 14,
					),
					$client->messageEntityBold(
						offset : 0,
						length : 6,
					),
					$client->messageEntityItalic(
						offset : 0,
						length : 14,
					),
					$client->messageEntityCode(
						offset : 0,
						length : 65,
					),
					$client->messageEntityPre(
						offset : 0,
						length : 95,
						language : '0O2hiRu1qB6czFt5',
					),
					$client->messageEntityTextUrl(
						offset : 0,
						length : 58,
						url : 'https://docs.liveproto.dev',
					),
					$client->messageEntityMentionName(
						offset : 0,
						length : 70,
						user_id : -7016706930392617878,
					),
					$client->inputMessageEntityMentionName(
						offset : 0,
						length : 16,
						user_id : $client->get_input_user(user : '@TakNone'),
					),
					$client->messageEntityPhone(
						offset : 0,
						length : 36,
					),
					$client->messageEntityCashtag(
						offset : 0,
						length : 64,
					),
					$client->messageEntityUnderline(
						offset : 0,
						length : 90,
					),
					$client->messageEntityStrike(
						offset : 0,
						length : 7,
					),
					$client->messageEntityBankCard(
						offset : 0,
						length : 31,
					),
					$client->messageEntitySpoiler(
						offset : 0,
						length : 17,
					),
					$client->messageEntityCustomEmoji(
						offset : 0,
						length : 48,
						document_id : 2165328137787483889,
					),
					$client->messageEntityBlockquote(
						collapsed : true,
						offset : 0,
						length : 16,
					),
					$client->messageEntityFormattedDate(
						relative : true,
						short_time : true,
						long_time : true,
						short_date : true,
						long_date : true,
						day_of_week : true,
						offset : 0,
						length : 96,
						date : 71,
					),
					$client->messageEntityDiffInsert(
						offset : 0,
						length : 13,
					),
					$client->messageEntityDiffReplace(
						offset : 0,
						length : 89,
						old_text : 'xbzDl4HBrt6EFnGs',
					),
					$client->messageEntityDiffDelete(
						offset : 0,
						length : 5,
					),
					$client->messageEntityTonAddress(
						offset : 0,
						length : 24,
					),
				),
			),
		),
	),
);
```