# monoForumDialog

**Description** : *Represents a monoforum topic &raquo;*

**Layer** : 237

```tl
monoForumDialog#64407ea7 flags:# unread_mark:flags.3?true nopaid_messages_exception:flags.4?true peer:Peer top_message:int read_inbox_max_id:int read_outbox_max_id:int unread_count:int unread_reactions_count:int draft:flags.1?DraftMessage = SavedDialog;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **unread_mark** | [`flags.3?true`](type/true) | Whether this topic has a manually set (with messages.markDialogUnread) unread mark |
| **nopaid_messages_exception** | [`flags.4?true`](type/true) | If set, an admin has exempted this peer from payment to send messages using account.toggleNoPaidMessagesException |
| <mark>peer</mark> | [`Peer`](type/Peer) | The peer associated to the topic, AKA the topic ID |
| <mark>top_message</mark> | [`int`](type/int) | The latest message ID |
| <mark>read_inbox_max_id</mark> | [`int`](type/int) | Position up to which all incoming messages are read |
| <mark>read_outbox_max_id</mark> | [`int`](type/int) | Position up to which all outgoing messages are read |
| <mark>unread_count</mark> | [`int`](type/int) | Number of unread messages |
| <mark>unread_reactions_count</mark> | [`int`](type/int) | Number of unread reactions |
| **draft** | [`flags.1?DraftMessage`](type/DraftMessage) | A pending message draft |

---

## Type

[SavedDialog](type/SavedDialog)

---

## Example

```php
$savedDialog = $client->monoForumDialog(
	unread_mark : true,
	nopaid_messages_exception : true,
	peer : $client->peerUser(
		user_id : -5897201805806420983,
	),
	top_message : 57,
	read_inbox_max_id : 11,
	read_outbox_max_id : 17,
	unread_count : 18,
	unread_reactions_count : 12,
	draft : $client->draftMessageEmpty(
		date : 66,
		ai_style : $client->inputAiComposeStyle(
			emojify : true,
			proofread : true,
			tone : $client->inputAiComposeToneDefault(
				tone : 'yCneEAFu5gwBWVlH',
			),
			to_lang : 'gu7EKfrFNjwplOJ6',
		),
	),
);
```