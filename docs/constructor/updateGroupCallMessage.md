# updateGroupCallMessage

**Description** : *A new message, reaction, paid comment or donation was received through the in\-call message overlay &raquo;*

**Layer** : 237

```tl
updateGroupCallMessage#d8326f0d call:InputGroupCall message:GroupCallMessage = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>call</mark> | [`InputGroupCall`](type/InputGroupCall) | Group call that received the message |
| <mark>message</mark> | [`GroupCallMessage`](type/GroupCallMessage) | Received in-call message |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateGroupCallMessage(
	call : $client->inputGroupCall(
		id : 7164631952853982193,
		access_hash : 4037586333214554440,
	),
	message : $client->groupCallMessage(
		from_admin : true,
		id : 29,
		from_id : $client->peerUser(
			user_id : 1172592326094605759,
		),
		date : 81,
		message : $client->textWithEntities(
			text : 'DrFcAwkyL6d7qfKG',
			entities : array(
				$client->messageEntityUnknown(
					offset : 0,
					length : 45,
				),
				$client->messageEntityMention(
					offset : 0,
					length : 10,
				),
				$client->messageEntityHashtag(
					offset : 0,
					length : 97,
				),
				$client->messageEntityBotCommand(
					offset : 0,
					length : 48,
				),
				$client->messageEntityUrl(
					offset : 0,
					length : 79,
				),
				$client->messageEntityEmail(
					offset : 0,
					length : 51,
				),
				$client->messageEntityBold(
					offset : 0,
					length : 40,
				),
				$client->messageEntityItalic(
					offset : 0,
					length : 1,
				),
				$client->messageEntityCode(
					offset : 0,
					length : 7,
				),
				$client->messageEntityPre(
					offset : 0,
					length : 38,
					language : 'XygrSRfnPIsm6Wiw',
				),
				$client->messageEntityTextUrl(
					offset : 0,
					length : 76,
					url : 'https://docs.liveproto.dev',
				),
				$client->messageEntityMentionName(
					offset : 0,
					length : 66,
					user_id : 2790534453044058462,
				),
				$client->inputMessageEntityMentionName(
					offset : 0,
					length : 20,
					user_id : $client->get_input_user(user : '@TakNone'),
				),
				$client->messageEntityPhone(
					offset : 0,
					length : 54,
				),
				$client->messageEntityCashtag(
					offset : 0,
					length : 88,
				),
				$client->messageEntityUnderline(
					offset : 0,
					length : 99,
				),
				$client->messageEntityStrike(
					offset : 0,
					length : 70,
				),
				$client->messageEntityBankCard(
					offset : 0,
					length : 31,
				),
				$client->messageEntitySpoiler(
					offset : 0,
					length : 3,
				),
				$client->messageEntityCustomEmoji(
					offset : 0,
					length : 0,
					document_id : 340959565034919353,
				),
				$client->messageEntityBlockquote(
					collapsed : true,
					offset : 0,
					length : 73,
				),
				$client->messageEntityFormattedDate(
					relative : true,
					short_time : true,
					long_time : true,
					short_date : true,
					long_date : true,
					day_of_week : true,
					offset : 0,
					length : 14,
					date : 32,
				),
				$client->messageEntityDiffInsert(
					offset : 0,
					length : 30,
				),
				$client->messageEntityDiffReplace(
					offset : 0,
					length : 94,
					old_text : 'zZMO92cRugG0eWS1',
				),
				$client->messageEntityDiffDelete(
					offset : 0,
					length : 92,
				),
				$client->messageEntityTonAddress(
					offset : 0,
					length : 28,
				),
			),
		),
		paid_message_stars : -3757997376418391784,
	),
);
```