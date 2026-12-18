# chatlists.exportedChatlistInvite

**Description** : *Info about an exported chat folder deep link &raquo;*

**Layer** : 237

```tl
chatlists.exportedChatlistInvite#10e6e3a6 filter:DialogFilter invite:ExportedChatlistInvite = chatlists.ExportedChatlistInvite;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>filter</mark> | [`DialogFilter`](type/DialogFilter) | Folder ID |
| <mark>invite</mark> | [`ExportedChatlistInvite`](type/ExportedChatlistInvite) | The exported chat folder deep link » |

---

## Type

[chatlists.ExportedChatlistInvite](type/chatlists.ExportedChatlistInvite)

---

## Example

```php
$chatlistsExportedChatlistInvite = $client->chatlists->exportedChatlistInvite(
	filter : $client->dialogFilter(
		contacts : true,
		non_contacts : true,
		groups : true,
		broadcasts : true,
		bots : true,
		exclude_muted : true,
		exclude_read : true,
		exclude_archived : true,
		title_noanimate : true,
		id : 17,
		title : $client->textWithEntities(
			text : '6FiKCrGWlfj72YqN',
			entities : array(
				$client->messageEntityUnknown(
					offset : 0,
					length : 23,
				),
				$client->messageEntityMention(
					offset : 0,
					length : 20,
				),
				$client->messageEntityHashtag(
					offset : 0,
					length : 14,
				),
				$client->messageEntityBotCommand(
					offset : 0,
					length : 17,
				),
				$client->messageEntityUrl(
					offset : 0,
					length : 81,
				),
				$client->messageEntityEmail(
					offset : 0,
					length : 7,
				),
				$client->messageEntityBold(
					offset : 0,
					length : 45,
				),
				$client->messageEntityItalic(
					offset : 0,
					length : 95,
				),
				$client->messageEntityCode(
					offset : 0,
					length : 11,
				),
				$client->messageEntityPre(
					offset : 0,
					length : 45,
					language : 'auEYrcWBG7MwznSo',
				),
				$client->messageEntityTextUrl(
					offset : 0,
					length : 74,
					url : 'https://docs.liveproto.dev',
				),
				$client->messageEntityMentionName(
					offset : 0,
					length : 32,
					user_id : 6339493706849440511,
				),
				$client->inputMessageEntityMentionName(
					offset : 0,
					length : 100,
					user_id : $client->get_input_user(user : '@TakNone'),
				),
				$client->messageEntityPhone(
					offset : 0,
					length : 81,
				),
				$client->messageEntityCashtag(
					offset : 0,
					length : 71,
				),
				$client->messageEntityUnderline(
					offset : 0,
					length : 40,
				),
				$client->messageEntityStrike(
					offset : 0,
					length : 90,
				),
				$client->messageEntityBankCard(
					offset : 0,
					length : 19,
				),
				$client->messageEntitySpoiler(
					offset : 0,
					length : 33,
				),
				$client->messageEntityCustomEmoji(
					offset : 0,
					length : 99,
					document_id : -1190797329492965377,
				),
				$client->messageEntityBlockquote(
					collapsed : true,
					offset : 0,
					length : 4,
				),
				$client->messageEntityFormattedDate(
					relative : true,
					short_time : true,
					long_time : true,
					short_date : true,
					long_date : true,
					day_of_week : true,
					offset : 0,
					length : 54,
					date : 73,
				),
				$client->messageEntityDiffInsert(
					offset : 0,
					length : 29,
				),
				$client->messageEntityDiffReplace(
					offset : 0,
					length : 81,
					old_text : 'omNnWcx4Rjt93eLO',
				),
				$client->messageEntityDiffDelete(
					offset : 0,
					length : 37,
				),
				$client->messageEntityTonAddress(
					offset : 0,
					length : 2,
				),
			),
		),
		emoticon : 'TPcsiv4CtzGxlDmW',
		color : 81,
		pinned_peers : array($client->get_input_peer(peer : '@LiveProtoChat')),
		include_peers : array($client->get_input_peer(peer : '@LiveProtoChat')),
		exclude_peers : array($client->get_input_peer(peer : '@LiveProtoChat')),
	),
	invite : $client->exportedChatlistInvite(
		title : '5TGElFZNaqJbwUQd',
		url : 'https://docs.liveproto.dev',
		peers : array(
			$client->peerUser(
				user_id : -6936150615510503060,
			),
			$client->peerChat(
				chat_id : 4987247102626816307,
			),
			$client->peerChannel(
				channel_id : 2995150203999769766,
			),
		),
	),
);
```