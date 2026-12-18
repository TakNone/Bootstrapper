# chatParticipants

**Description** : *Contains the full list of members of basic groups &raquo;; is NOT usable for supergroups/channels*

**Layer** : 237

```tl
chatParticipants#3cbc93f8 chat_id:long participants:Vector<ChatParticipant> version:int = ChatParticipants;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>chat_id</mark> | [`long`](type/long) | Group identifier |
| <mark>participants</mark> | [`Vector<ChatParticipant>`](type/ChatParticipant) | List of group members |
| <mark>version</mark> | [`int`](type/int) | Group version number |

---

## Type

[ChatParticipants](type/ChatParticipants)

---

## Example

```php
$chatParticipants = $client->chatParticipants(
	chat_id : -4156337619086151274,
	participants : array(
		$client->chatParticipant(
			user_id : 7054493675934360740,
			inviter_id : -2361579057796761862,
			date : 89,
			rank : 'CHA2eK9PQoT7BDFE',
		),
		$client->chatParticipantCreator(
			user_id : -6352790012957863306,
			rank : 'xSvtn9d5oUIZY4Jc',
		),
		$client->chatParticipantAdmin(
			user_id : -6199539571926873802,
			inviter_id : 29913856189199060,
			date : 91,
			rank : 'FYpmkJ08sVU1P5tx',
		),
	),
	version : 45,
);
```