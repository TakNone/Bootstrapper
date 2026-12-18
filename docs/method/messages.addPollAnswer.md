# messages.addPollAnswer

**Description** : *Add an answer option to an open\-answer poll &raquo;*

**Layer** : 237

```tl
messages.addPollAnswer#19bc4b6d peer:InputPeer msg_id:int answer:PollAnswer = Updates;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>peer</mark> | [`InputPeer`](type/InputPeer) | Peer where the poll is located |
| <mark>msg_id</mark> | [`int`](type/int) | Message ID of the poll |
| <mark>answer</mark> | [`PollAnswer`](type/PollAnswer) | The new answer option to add, use inputPollAnswer |

---

## Result

[Updates](type/Updates)

---

## Possible Errors

| Type | Code | Description |
| :---: | :---: | :--- |
| **PEER_ID_INVALID** | `400` | The provided peer id is invalid |

---

## Example

```php
$updates = $client->messages->addPollAnswer(
	peer : $client->get_input_peer(peer : '@LiveProtoChat'),
	msg_id : 81,
	answer : $client->pollAnswer(
		text : $client->textWithEntities(
			text : 'Jd9K7Lw521yNS6Rm',
			entities : array(
				$client->messageEntityUnknown(
					offset : 0,
					length : 29,
				),
				$client->messageEntityMention(
					offset : 0,
					length : 18,
				),
				$client->messageEntityHashtag(
					offset : 0,
					length : 54,
				),
				$client->messageEntityBotCommand(
					offset : 0,
					length : 83,
				),
				$client->messageEntityUrl(
					offset : 0,
					length : 21,
				),
				$client->messageEntityEmail(
					offset : 0,
					length : 73,
				),
				$client->messageEntityBold(
					offset : 0,
					length : 96,
				),
				$client->messageEntityItalic(
					offset : 0,
					length : 72,
				),
				$client->messageEntityCode(
					offset : 0,
					length : 76,
				),
				$client->messageEntityPre(
					offset : 0,
					length : 48,
					language : 'Tdcqix42G31I5oKA',
				),
				$client->messageEntityTextUrl(
					offset : 0,
					length : 44,
					url : 'https://docs.liveproto.dev',
				),
				$client->messageEntityMentionName(
					offset : 0,
					length : 64,
					user_id : -1821592798055729121,
				),
				$client->inputMessageEntityMentionName(
					offset : 0,
					length : 77,
					user_id : $client->get_input_user(user : '@TakNone'),
				),
				$client->messageEntityPhone(
					offset : 0,
					length : 19,
				),
				$client->messageEntityCashtag(
					offset : 0,
					length : 50,
				),
				$client->messageEntityUnderline(
					offset : 0,
					length : 12,
				),
				$client->messageEntityStrike(
					offset : 0,
					length : 26,
				),
				$client->messageEntityBankCard(
					offset : 0,
					length : 62,
				),
				$client->messageEntitySpoiler(
					offset : 0,
					length : 81,
				),
				$client->messageEntityCustomEmoji(
					offset : 0,
					length : 46,
					document_id : 4610587615659814710,
				),
				$client->messageEntityBlockquote(
					collapsed : true,
					offset : 0,
					length : 2,
				),
				$client->messageEntityFormattedDate(
					relative : true,
					short_time : true,
					long_time : true,
					short_date : true,
					long_date : true,
					day_of_week : true,
					offset : 0,
					length : 40,
					date : 4,
				),
				$client->messageEntityDiffInsert(
					offset : 0,
					length : 16,
				),
				$client->messageEntityDiffReplace(
					offset : 0,
					length : 56,
					old_text : 'sIE7Ut53VZSxy9DX',
				),
				$client->messageEntityDiffDelete(
					offset : 0,
					length : 58,
				),
				$client->messageEntityTonAddress(
					offset : 0,
					length : 72,
				),
			),
		),
		option : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
		media : $client->messageMediaEmpty(),
		added_by : $client->peerUser(
			user_id : 5256119120979395096,
		),
		date : 7,
	),
);
```