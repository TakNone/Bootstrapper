# messages.dialogFilters

**Description** : *Folder and folder tags information*

**Layer** : 237

```tl
messages.dialogFilters#2ad93719 flags:# tags_enabled:flags.0?true filters:Vector<DialogFilter> = messages.DialogFilters;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **tags_enabled** | [`flags.0?true`](type/true) | Whether folder tags are enabled |
| <mark>filters</mark> | [`Vector<DialogFilter>`](type/DialogFilter) | Folders |

---

## Type

[messages.DialogFilters](type/messages.DialogFilters)

---

## Example

```php
$messagesDialogFilters = $client->messages->dialogFilters(
	tags_enabled : true,
	filters : array(
		$client->dialogFilter(
			contacts : true,
			non_contacts : true,
			groups : true,
			broadcasts : true,
			bots : true,
			exclude_muted : true,
			exclude_read : true,
			exclude_archived : true,
			title_noanimate : true,
			id : 1,
			title : $client->textWithEntities(
				text : 'dlH5YijAc2VwqnoE',
				entities : array(
					$client->messageEntityUnknown(
						offset : 0,
						length : 71,
					),
					$client->messageEntityMention(
						offset : 0,
						length : 66,
					),
					$client->messageEntityHashtag(
						offset : 0,
						length : 19,
					),
					$client->messageEntityBotCommand(
						offset : 0,
						length : 25,
					),
					$client->messageEntityUrl(
						offset : 0,
						length : 5,
					),
					$client->messageEntityEmail(
						offset : 0,
						length : 52,
					),
					$client->messageEntityBold(
						offset : 0,
						length : 12,
					),
					$client->messageEntityItalic(
						offset : 0,
						length : 82,
					),
					$client->messageEntityCode(
						offset : 0,
						length : 9,
					),
					$client->messageEntityPre(
						offset : 0,
						length : 56,
						language : '3LoUywvkTFiGbpsA',
					),
					$client->messageEntityTextUrl(
						offset : 0,
						length : 38,
						url : 'https://docs.liveproto.dev',
					),
					$client->messageEntityMentionName(
						offset : 0,
						length : 24,
						user_id : -7971018916660986704,
					),
					$client->inputMessageEntityMentionName(
						offset : 0,
						length : 2,
						user_id : $client->get_input_user(user : '@TakNone'),
					),
					$client->messageEntityPhone(
						offset : 0,
						length : 60,
					),
					$client->messageEntityCashtag(
						offset : 0,
						length : 23,
					),
					$client->messageEntityUnderline(
						offset : 0,
						length : 84,
					),
					$client->messageEntityStrike(
						offset : 0,
						length : 15,
					),
					$client->messageEntityBankCard(
						offset : 0,
						length : 80,
					),
					$client->messageEntitySpoiler(
						offset : 0,
						length : 5,
					),
					$client->messageEntityCustomEmoji(
						offset : 0,
						length : 71,
						document_id : -4893738832418824826,
					),
					$client->messageEntityBlockquote(
						collapsed : true,
						offset : 0,
						length : 94,
					),
					$client->messageEntityFormattedDate(
						relative : true,
						short_time : true,
						long_time : true,
						short_date : true,
						long_date : true,
						day_of_week : true,
						offset : 0,
						length : 10,
						date : 46,
					),
					$client->messageEntityDiffInsert(
						offset : 0,
						length : 54,
					),
					$client->messageEntityDiffReplace(
						offset : 0,
						length : 73,
						old_text : 'hEOmfycZD4w5KCRX',
					),
					$client->messageEntityDiffDelete(
						offset : 0,
						length : 84,
					),
					$client->messageEntityTonAddress(
						offset : 0,
						length : 15,
					),
				),
			),
			emoticon : 'EaxZeKRMX7PLzbC0',
			color : 98,
			pinned_peers : array($client->get_input_peer(peer : '@LiveProtoChat')),
			include_peers : array($client->get_input_peer(peer : '@LiveProtoChat')),
			exclude_peers : array($client->get_input_peer(peer : '@LiveProtoChat')),
		),
		$client->dialogFilterDefault(),
		$client->dialogFilterChatlist(
			has_my_invites : true,
			title_noanimate : true,
			id : 97,
			title : $client->textWithEntities(
				text : '7GIiy5qoZe9BCj8t',
				entities : array(
					$client->messageEntityUnknown(
						offset : 0,
						length : 30,
					),
					$client->messageEntityMention(
						offset : 0,
						length : 7,
					),
					$client->messageEntityHashtag(
						offset : 0,
						length : 79,
					),
					$client->messageEntityBotCommand(
						offset : 0,
						length : 33,
					),
					$client->messageEntityUrl(
						offset : 0,
						length : 34,
					),
					$client->messageEntityEmail(
						offset : 0,
						length : 10,
					),
					$client->messageEntityBold(
						offset : 0,
						length : 2,
					),
					$client->messageEntityItalic(
						offset : 0,
						length : 32,
					),
					$client->messageEntityCode(
						offset : 0,
						length : 44,
					),
					$client->messageEntityPre(
						offset : 0,
						length : 88,
						language : 'GSXrw5ELZvnQtcP6',
					),
					$client->messageEntityTextUrl(
						offset : 0,
						length : 79,
						url : 'https://docs.liveproto.dev',
					),
					$client->messageEntityMentionName(
						offset : 0,
						length : 21,
						user_id : -7413235200260011742,
					),
					$client->inputMessageEntityMentionName(
						offset : 0,
						length : 13,
						user_id : $client->get_input_user(user : '@TakNone'),
					),
					$client->messageEntityPhone(
						offset : 0,
						length : 81,
					),
					$client->messageEntityCashtag(
						offset : 0,
						length : 87,
					),
					$client->messageEntityUnderline(
						offset : 0,
						length : 9,
					),
					$client->messageEntityStrike(
						offset : 0,
						length : 41,
					),
					$client->messageEntityBankCard(
						offset : 0,
						length : 52,
					),
					$client->messageEntitySpoiler(
						offset : 0,
						length : 65,
					),
					$client->messageEntityCustomEmoji(
						offset : 0,
						length : 14,
						document_id : -2416230628632701545,
					),
					$client->messageEntityBlockquote(
						collapsed : true,
						offset : 0,
						length : 11,
					),
					$client->messageEntityFormattedDate(
						relative : true,
						short_time : true,
						long_time : true,
						short_date : true,
						long_date : true,
						day_of_week : true,
						offset : 0,
						length : 26,
						date : 37,
					),
					$client->messageEntityDiffInsert(
						offset : 0,
						length : 59,
					),
					$client->messageEntityDiffReplace(
						offset : 0,
						length : 27,
						old_text : 'vL1ruJSPzKRtTZWE',
					),
					$client->messageEntityDiffDelete(
						offset : 0,
						length : 77,
					),
					$client->messageEntityTonAddress(
						offset : 0,
						length : 43,
					),
				),
			),
			emoticon : 'iv0Ht3dI65M1L2OD',
			color : 58,
			pinned_peers : array($client->get_input_peer(peer : '@LiveProtoChat')),
			include_peers : array($client->get_input_peer(peer : '@LiveProtoChat')),
		),
	),
);
```