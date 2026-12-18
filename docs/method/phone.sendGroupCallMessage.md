# phone.sendGroupCallMessage

**Description** : *Send an in\-call message to all participants of a video chat/livestream or live story, including in RTMP mode, see here &raquo; for more info*

**Layer** : 237

```tl
phone.sendGroupCallMessage#b1d11410 flags:# call:InputGroupCall random_id:long message:TextWithEntities allow_paid_stars:flags.0?long send_as:flags.1?InputPeer = Updates;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>call</mark> | [`InputGroupCall`](type/InputGroupCall) | Video chat/livestream or live story that should receive the message, reaction or donation |
| <mark>random_id</mark> | [`long`](type/long) | Fresh client-generated random ID used to deduplicate the message or donation. See here » for more info on random ID deduplication and updateMessageID mapping |
| <mark>message</mark> | [`TextWithEntities`](type/TextWithEntities) | Message text or emoji reaction; pass an empty value when sending a standalone paid live story donation |
| **allow_paid_stars** | [`flags.0?long`](type/long) | User-confirmed number of Telegram Stars to donate with a live story comment or standalone donation |
| **send_as** | [`flags.1?InputPeer`](type/InputPeer) | Optional peer to display as the author of a live story message or reaction; can only be used for live stories |

---

## Result

[Updates](type/Updates)

---

## Possible Errors

| Type | Code | Description |
| :---: | :---: | :--- |
| **GROUPCALL_INVALID** | `400` | The specified group call is invalid |
| **GROUPCALL_JOIN_MISSING** | `400` | You haven't joined this group call |

---

## Example

```php
$updates = $client->phone->sendGroupCallMessage(
	call : $client->inputGroupCall(
		id : -2046644554275443251,
		access_hash : 6498158180054815633,
	),
	random_id : 260141020524918466,
	message : $client->textWithEntities(
		text : '7qYayJWHowgkneGL',
		entities : array(
			$client->messageEntityUnknown(
				offset : 0,
				length : 43,
			),
			$client->messageEntityMention(
				offset : 0,
				length : 30,
			),
			$client->messageEntityHashtag(
				offset : 0,
				length : 65,
			),
			$client->messageEntityBotCommand(
				offset : 0,
				length : 100,
			),
			$client->messageEntityUrl(
				offset : 0,
				length : 45,
			),
			$client->messageEntityEmail(
				offset : 0,
				length : 74,
			),
			$client->messageEntityBold(
				offset : 0,
				length : 79,
			),
			$client->messageEntityItalic(
				offset : 0,
				length : 19,
			),
			$client->messageEntityCode(
				offset : 0,
				length : 71,
			),
			$client->messageEntityPre(
				offset : 0,
				length : 39,
				language : 'WO2oyYK6JaIiEmhr',
			),
			$client->messageEntityTextUrl(
				offset : 0,
				length : 38,
				url : 'https://docs.liveproto.dev',
			),
			$client->messageEntityMentionName(
				offset : 0,
				length : 31,
				user_id : 2795818263338020575,
			),
			$client->inputMessageEntityMentionName(
				offset : 0,
				length : 8,
				user_id : $client->get_input_user(user : '@TakNone'),
			),
			$client->messageEntityPhone(
				offset : 0,
				length : 67,
			),
			$client->messageEntityCashtag(
				offset : 0,
				length : 86,
			),
			$client->messageEntityUnderline(
				offset : 0,
				length : 13,
			),
			$client->messageEntityStrike(
				offset : 0,
				length : 65,
			),
			$client->messageEntityBankCard(
				offset : 0,
				length : 78,
			),
			$client->messageEntitySpoiler(
				offset : 0,
				length : 48,
			),
			$client->messageEntityCustomEmoji(
				offset : 0,
				length : 14,
				document_id : 7105841595665196974,
			),
			$client->messageEntityBlockquote(
				collapsed : true,
				offset : 0,
				length : 53,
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
				date : 84,
			),
			$client->messageEntityDiffInsert(
				offset : 0,
				length : 49,
			),
			$client->messageEntityDiffReplace(
				offset : 0,
				length : 80,
				old_text : 'aB1W2oVCrYxF6RDt',
			),
			$client->messageEntityDiffDelete(
				offset : 0,
				length : 21,
			),
			$client->messageEntityTonAddress(
				offset : 0,
				length : 18,
			),
		),
	),
	allow_paid_stars : -887702229737148982,
	send_as : $client->get_input_peer(peer : '@LiveProtoChat'),
);
```