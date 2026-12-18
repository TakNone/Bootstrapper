# groupCallMessage

**Description** : *Represents an in\-call message &raquo;, emoji reaction, paid live story comment or standalone paid live story donation*

**Layer** : 237

```tl
groupCallMessage#1a8afc7e flags:# from_admin:flags.1?true id:int from_id:Peer date:int message:TextWithEntities paid_message_stars:flags.0?long = GroupCallMessage;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **from_admin** | [`flags.1?true`](type/true) | Whether the message was sent by a group call admin |
| <mark>id</mark> | [`int`](type/int) | Message ID |
| <mark>from_id</mark> | [`Peer`](type/Peer) | Displayed message author |
| <mark>date</mark> | [`int`](type/int) | Message date |
| <mark>message</mark> | [`TextWithEntities`](type/TextWithEntities) | Message text or emoji reaction; empty for standalone paid live story donations. Must be at most group_call_message_length_limit » UTF-8 characters long. For paid chats, use stars_groupcall_message_limits » to source limits according to the passed value of paid_message_stars, instead |
| **paid_message_stars** | [`flags.0?long`](type/long) | Number of Telegram Stars donated with the message or standalone donation |

---

## Type

[GroupCallMessage](type/GroupCallMessage)

---

## Example

```php
$groupCallMessage = $client->groupCallMessage(
	from_admin : true,
	id : 14,
	from_id : $client->peerUser(
		user_id : 7839778433344164247,
	),
	date : 43,
	message : $client->textWithEntities(
		text : 'Mym5G9pw42LQX8jO',
		entities : array(
			$client->messageEntityUnknown(
				offset : 0,
				length : 73,
			),
			$client->messageEntityMention(
				offset : 0,
				length : 34,
			),
			$client->messageEntityHashtag(
				offset : 0,
				length : 17,
			),
			$client->messageEntityBotCommand(
				offset : 0,
				length : 86,
			),
			$client->messageEntityUrl(
				offset : 0,
				length : 98,
			),
			$client->messageEntityEmail(
				offset : 0,
				length : 2,
			),
			$client->messageEntityBold(
				offset : 0,
				length : 80,
			),
			$client->messageEntityItalic(
				offset : 0,
				length : 48,
			),
			$client->messageEntityCode(
				offset : 0,
				length : 22,
			),
			$client->messageEntityPre(
				offset : 0,
				length : 42,
				language : 'YysqzIdKfHpnEcDM',
			),
			$client->messageEntityTextUrl(
				offset : 0,
				length : 93,
				url : 'https://docs.liveproto.dev',
			),
			$client->messageEntityMentionName(
				offset : 0,
				length : 67,
				user_id : -8612382565642437923,
			),
			$client->inputMessageEntityMentionName(
				offset : 0,
				length : 17,
				user_id : $client->get_input_user(user : '@TakNone'),
			),
			$client->messageEntityPhone(
				offset : 0,
				length : 82,
			),
			$client->messageEntityCashtag(
				offset : 0,
				length : 85,
			),
			$client->messageEntityUnderline(
				offset : 0,
				length : 11,
			),
			$client->messageEntityStrike(
				offset : 0,
				length : 5,
			),
			$client->messageEntityBankCard(
				offset : 0,
				length : 5,
			),
			$client->messageEntitySpoiler(
				offset : 0,
				length : 11,
			),
			$client->messageEntityCustomEmoji(
				offset : 0,
				length : 100,
				document_id : 3147822493915161632,
			),
			$client->messageEntityBlockquote(
				collapsed : true,
				offset : 0,
				length : 44,
			),
			$client->messageEntityFormattedDate(
				relative : true,
				short_time : true,
				long_time : true,
				short_date : true,
				long_date : true,
				day_of_week : true,
				offset : 0,
				length : 63,
				date : 37,
			),
			$client->messageEntityDiffInsert(
				offset : 0,
				length : 0,
			),
			$client->messageEntityDiffReplace(
				offset : 0,
				length : 40,
				old_text : '87wHcU6OeXELkKTp',
			),
			$client->messageEntityDiffDelete(
				offset : 0,
				length : 91,
			),
			$client->messageEntityTonAddress(
				offset : 0,
				length : 92,
			),
		),
	),
	paid_message_stars : 7139047345719319917,
);
```