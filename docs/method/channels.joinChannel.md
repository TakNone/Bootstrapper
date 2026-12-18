# channels.joinChannel

**Description** : *Join a channel/supergroup*

**Layer** : 237

```tl
channels.joinChannel#416cb50c flags:# for_news:flags.0?true channel:InputChannel = messages.ChatInviteJoinResult;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **for_news** | [`flags.0?true`](type/true) | NOTHING |
| <mark>channel</mark> | [`InputChannel`](type/InputChannel) | Channel/supergroup to join |

---

## Result

[messages.ChatInviteJoinResult](type/messages.ChatInviteJoinResult)

---

## Possible Errors

| Type | Code | Description |
| :---: | :---: | :--- |
| **CHANNELS_TOO_MUCH** | `400` | You have joined too many channels/supergroups |
| **CHANNEL_INVALID** | `400` | The provided channel is invalid |
| **CHANNEL_MONOFORUM_UNSUPPORTED** | `400` | Monoforums do not support this feature |
| **CHANNEL_PRIVATE** | `406` | You haven't joined this channel/supergroup |
| **CHAT_INVALID** | `400` | Invalid chat |
| **FROZEN_METHOD_INVALID** | `420` | The current account is frozen, and thus cannot execute the specified action |
| **INVITE_HASH_EMPTY** | `400` | The invite hash is empty |
| **INVITE_HASH_EXPIRED** | `406` | The invite link has expired |
| **INVITE_HASH_INVALID** | `400` | The invite hash is invalid |
| **INVITE_REQUEST_SENT** | `400` | You have successfully requested to join this chat or channel |
| **MSG_ID_INVALID** | `400` | Invalid message ID provided |
| **PEER_ID_INVALID** | `400` | The provided peer id is invalid |
| **USERS_TOO_MUCH** | `400` | The maximum number of users has been exceeded (to create a chat, for example) |
| **USER_ALREADY_PARTICIPANT** | `400` | The user is already in the group |
| **USER_BANNED_IN_CHANNEL** | `400` | You're banned from sending messages in supergroups/channels |
| **USER_CHANNELS_TOO_MUCH** | `400` | One of the users you tried to add is already in too many channels/supergroups |

---

## Example

```php
$messagesChatInviteJoinResult = $client->channels->joinChannel(
	for_news : true,
	channel : $client->get_input_channel(channel : '@LiveProto'),
);
```