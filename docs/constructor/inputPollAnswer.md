# inputPollAnswer

**Description** : *An answer option to add to an open\-answer poll &raquo;*

**Layer** : 237

```tl
inputPollAnswer#199fed96 flags:# text:TextWithEntities media:flags.0?InputMedia = PollAnswer;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>text</mark> | [`TextWithEntities`](type/TextWithEntities) | The answer text |
| **media** | [`flags.0?InputMedia`](type/InputMedia) | Optional media attachment to display alongside the answer |

---

## Type

[PollAnswer](type/PollAnswer)

---

## Example

```php
$pollAnswer = $client->inputPollAnswer(
	text : $client->textWithEntities(
		text : 'uy4MHFChKJGdsUNk',
		entities : array(
			$client->messageEntityUnknown(
				offset : 0,
				length : 44,
			),
			$client->messageEntityMention(
				offset : 0,
				length : 34,
			),
			$client->messageEntityHashtag(
				offset : 0,
				length : 88,
			),
			$client->messageEntityBotCommand(
				offset : 0,
				length : 5,
			),
			$client->messageEntityUrl(
				offset : 0,
				length : 93,
			),
			$client->messageEntityEmail(
				offset : 0,
				length : 60,
			),
			$client->messageEntityBold(
				offset : 0,
				length : 95,
			),
			$client->messageEntityItalic(
				offset : 0,
				length : 24,
			),
			$client->messageEntityCode(
				offset : 0,
				length : 73,
			),
			$client->messageEntityPre(
				offset : 0,
				length : 26,
				language : 'aH89rlMuxeEpTQLD',
			),
			$client->messageEntityTextUrl(
				offset : 0,
				length : 83,
				url : 'https://docs.liveproto.dev',
			),
			$client->messageEntityMentionName(
				offset : 0,
				length : 95,
				user_id : 4798794372226836623,
			),
			$client->inputMessageEntityMentionName(
				offset : 0,
				length : 44,
				user_id : $client->get_input_user(user : '@TakNone'),
			),
			$client->messageEntityPhone(
				offset : 0,
				length : 52,
			),
			$client->messageEntityCashtag(
				offset : 0,
				length : 26,
			),
			$client->messageEntityUnderline(
				offset : 0,
				length : 80,
			),
			$client->messageEntityStrike(
				offset : 0,
				length : 83,
			),
			$client->messageEntityBankCard(
				offset : 0,
				length : 6,
			),
			$client->messageEntitySpoiler(
				offset : 0,
				length : 60,
			),
			$client->messageEntityCustomEmoji(
				offset : 0,
				length : 55,
				document_id : 6641121848282963482,
			),
			$client->messageEntityBlockquote(
				collapsed : true,
				offset : 0,
				length : 82,
			),
			$client->messageEntityFormattedDate(
				relative : true,
				short_time : true,
				long_time : true,
				short_date : true,
				long_date : true,
				day_of_week : true,
				offset : 0,
				length : 22,
				date : 46,
			),
			$client->messageEntityDiffInsert(
				offset : 0,
				length : 55,
			),
			$client->messageEntityDiffReplace(
				offset : 0,
				length : 83,
				old_text : 'fjQJBEvZRtAxnViX',
			),
			$client->messageEntityDiffDelete(
				offset : 0,
				length : 54,
			),
			$client->messageEntityTonAddress(
				offset : 0,
				length : 29,
			),
		),
	),
	media : $client->get_input_media_uploaded(path : 'file.mp4',file_type : Tak\Liveproto\Enums\FileType::DOCUMENT),
);
```