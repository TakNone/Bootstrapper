# updateDialogFilter

**Description** : *A new folder was added*

**Layer** : 237

```tl
updateDialogFilter#26ffde7d flags:# id:int filter:flags.0?DialogFilter = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>id</mark> | [`int`](type/int) | Folder ID |
| **filter** | [`flags.0?DialogFilter`](type/DialogFilter) | Folder info |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateDialogFilter(
	id : 38,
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
		id : 9,
		title : $client->textWithEntities(
			text : 'GEcfpqZhx5sFNeQV',
			entities : array(
				$client->messageEntityUnknown(
					offset : 0,
					length : 57,
				),
				$client->messageEntityMention(
					offset : 0,
					length : 36,
				),
				$client->messageEntityHashtag(
					offset : 0,
					length : 52,
				),
				$client->messageEntityBotCommand(
					offset : 0,
					length : 61,
				),
				$client->messageEntityUrl(
					offset : 0,
					length : 17,
				),
				$client->messageEntityEmail(
					offset : 0,
					length : 26,
				),
				$client->messageEntityBold(
					offset : 0,
					length : 34,
				),
				$client->messageEntityItalic(
					offset : 0,
					length : 61,
				),
				$client->messageEntityCode(
					offset : 0,
					length : 85,
				),
				$client->messageEntityPre(
					offset : 0,
					length : 52,
					language : '4xBNXKci6zlDrpfg',
				),
				$client->messageEntityTextUrl(
					offset : 0,
					length : 97,
					url : 'https://docs.liveproto.dev',
				),
				$client->messageEntityMentionName(
					offset : 0,
					length : 26,
					user_id : 4720061516029201255,
				),
				$client->inputMessageEntityMentionName(
					offset : 0,
					length : 7,
					user_id : $client->get_input_user(user : '@TakNone'),
				),
				$client->messageEntityPhone(
					offset : 0,
					length : 91,
				),
				$client->messageEntityCashtag(
					offset : 0,
					length : 13,
				),
				$client->messageEntityUnderline(
					offset : 0,
					length : 51,
				),
				$client->messageEntityStrike(
					offset : 0,
					length : 4,
				),
				$client->messageEntityBankCard(
					offset : 0,
					length : 87,
				),
				$client->messageEntitySpoiler(
					offset : 0,
					length : 64,
				),
				$client->messageEntityCustomEmoji(
					offset : 0,
					length : 28,
					document_id : 3281425984208706914,
				),
				$client->messageEntityBlockquote(
					collapsed : true,
					offset : 0,
					length : 95,
				),
				$client->messageEntityFormattedDate(
					relative : true,
					short_time : true,
					long_time : true,
					short_date : true,
					long_date : true,
					day_of_week : true,
					offset : 0,
					length : 67,
					date : 89,
				),
				$client->messageEntityDiffInsert(
					offset : 0,
					length : 39,
				),
				$client->messageEntityDiffReplace(
					offset : 0,
					length : 10,
					old_text : 'V8qYOzgACcwhey9d',
				),
				$client->messageEntityDiffDelete(
					offset : 0,
					length : 85,
				),
				$client->messageEntityTonAddress(
					offset : 0,
					length : 43,
				),
			),
		),
		emoticon : '21CuQhvoSMVYeRdW',
		color : 1,
		pinned_peers : array($client->get_input_peer(peer : '@LiveProtoChat')),
		include_peers : array($client->get_input_peer(peer : '@LiveProtoChat')),
		exclude_peers : array($client->get_input_peer(peer : '@LiveProtoChat')),
	),
);
```