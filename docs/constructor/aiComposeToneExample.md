# aiComposeToneExample

**Description** : *An example showing how an AI composer tone &raquo; rephrases a message, used as a preview in the tone picker*

**Layer** : 237

```tl
aiComposeToneExample#f1d628ec from:TextWithEntities to:TextWithEntities = AiComposeToneExample;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>from</mark> | [`TextWithEntities`](type/TextWithEntities) | The original, un-transformed sample message |
| <mark>to</mark> | [`TextWithEntities`](type/TextWithEntities) | The same sample message after being rephrased with this tone |

---

## Type

[AiComposeToneExample](type/AiComposeToneExample)

---

## Example

```php
$aiComposeToneExample = $client->aiComposeToneExample(
	from : $client->textWithEntities(
		text : 'YEkWNS4exrMhgop8',
		entities : array(
			$client->messageEntityUnknown(
				offset : 0,
				length : 59,
			),
			$client->messageEntityMention(
				offset : 0,
				length : 23,
			),
			$client->messageEntityHashtag(
				offset : 0,
				length : 20,
			),
			$client->messageEntityBotCommand(
				offset : 0,
				length : 47,
			),
			$client->messageEntityUrl(
				offset : 0,
				length : 12,
			),
			$client->messageEntityEmail(
				offset : 0,
				length : 60,
			),
			$client->messageEntityBold(
				offset : 0,
				length : 33,
			),
			$client->messageEntityItalic(
				offset : 0,
				length : 27,
			),
			$client->messageEntityCode(
				offset : 0,
				length : 39,
			),
			$client->messageEntityPre(
				offset : 0,
				length : 78,
				language : 'BvbMNiQYnfrOEz4j',
			),
			$client->messageEntityTextUrl(
				offset : 0,
				length : 78,
				url : 'https://docs.liveproto.dev',
			),
			$client->messageEntityMentionName(
				offset : 0,
				length : 12,
				user_id : 4012908260630136603,
			),
			$client->inputMessageEntityMentionName(
				offset : 0,
				length : 17,
				user_id : $client->get_input_user(user : '@TakNone'),
			),
			$client->messageEntityPhone(
				offset : 0,
				length : 84,
			),
			$client->messageEntityCashtag(
				offset : 0,
				length : 20,
			),
			$client->messageEntityUnderline(
				offset : 0,
				length : 72,
			),
			$client->messageEntityStrike(
				offset : 0,
				length : 17,
			),
			$client->messageEntityBankCard(
				offset : 0,
				length : 29,
			),
			$client->messageEntitySpoiler(
				offset : 0,
				length : 78,
			),
			$client->messageEntityCustomEmoji(
				offset : 0,
				length : 40,
				document_id : 2207107064084838267,
			),
			$client->messageEntityBlockquote(
				collapsed : true,
				offset : 0,
				length : 74,
			),
			$client->messageEntityFormattedDate(
				relative : true,
				short_time : true,
				long_time : true,
				short_date : true,
				long_date : true,
				day_of_week : true,
				offset : 0,
				length : 78,
				date : 24,
			),
			$client->messageEntityDiffInsert(
				offset : 0,
				length : 5,
			),
			$client->messageEntityDiffReplace(
				offset : 0,
				length : 5,
				old_text : 'yXnrEC0c4We83SsG',
			),
			$client->messageEntityDiffDelete(
				offset : 0,
				length : 1,
			),
			$client->messageEntityTonAddress(
				offset : 0,
				length : 27,
			),
		),
	),
	to : $client->textWithEntities(
		text : 'DRlOTn410cukeJEh',
		entities : array(
			$client->messageEntityUnknown(
				offset : 0,
				length : 87,
			),
			$client->messageEntityMention(
				offset : 0,
				length : 1,
			),
			$client->messageEntityHashtag(
				offset : 0,
				length : 72,
			),
			$client->messageEntityBotCommand(
				offset : 0,
				length : 19,
			),
			$client->messageEntityUrl(
				offset : 0,
				length : 32,
			),
			$client->messageEntityEmail(
				offset : 0,
				length : 8,
			),
			$client->messageEntityBold(
				offset : 0,
				length : 36,
			),
			$client->messageEntityItalic(
				offset : 0,
				length : 4,
			),
			$client->messageEntityCode(
				offset : 0,
				length : 19,
			),
			$client->messageEntityPre(
				offset : 0,
				length : 30,
				language : 'OVPfNxsvCBi3myWT',
			),
			$client->messageEntityTextUrl(
				offset : 0,
				length : 20,
				url : 'https://docs.liveproto.dev',
			),
			$client->messageEntityMentionName(
				offset : 0,
				length : 87,
				user_id : -440378620881227717,
			),
			$client->inputMessageEntityMentionName(
				offset : 0,
				length : 80,
				user_id : $client->get_input_user(user : '@TakNone'),
			),
			$client->messageEntityPhone(
				offset : 0,
				length : 45,
			),
			$client->messageEntityCashtag(
				offset : 0,
				length : 7,
			),
			$client->messageEntityUnderline(
				offset : 0,
				length : 70,
			),
			$client->messageEntityStrike(
				offset : 0,
				length : 49,
			),
			$client->messageEntityBankCard(
				offset : 0,
				length : 28,
			),
			$client->messageEntitySpoiler(
				offset : 0,
				length : 76,
			),
			$client->messageEntityCustomEmoji(
				offset : 0,
				length : 40,
				document_id : -377059955544084999,
			),
			$client->messageEntityBlockquote(
				collapsed : true,
				offset : 0,
				length : 58,
			),
			$client->messageEntityFormattedDate(
				relative : true,
				short_time : true,
				long_time : true,
				short_date : true,
				long_date : true,
				day_of_week : true,
				offset : 0,
				length : 79,
				date : 96,
			),
			$client->messageEntityDiffInsert(
				offset : 0,
				length : 7,
			),
			$client->messageEntityDiffReplace(
				offset : 0,
				length : 66,
				old_text : 'zfbVoNTv7MQLGBPu',
			),
			$client->messageEntityDiffDelete(
				offset : 0,
				length : 38,
			),
			$client->messageEntityTonAddress(
				offset : 0,
				length : 39,
			),
		),
	),
);
```