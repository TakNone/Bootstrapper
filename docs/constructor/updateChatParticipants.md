# updateChatParticipants

**Description** : *The participants of a basic group &raquo; changed*

**Layer** : 237

```tl
updateChatParticipants#7761198 participants:ChatParticipants = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>participants</mark> | [`ChatParticipants`](type/ChatParticipants) | Updated chat participants (also contains the version used to deduplicate/update outdated chat information as specified here ») |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateChatParticipants(
	participants : $client->chatParticipantsForbidden(
		chat_id : 7059478355914749203,
		self_participant : $client->chatParticipant(
			user_id : 4786968557555872476,
			inviter_id : -8137334117741558483,
			date : 41,
			rank : 'OxYcnkGSBpf7FgTJ',
		),
	),
);
```