# communityFull

**Layer** : 237

```tl
communityFull#706702fb flags:# id:long about:string chat_photo:Photo linked_peers:Vector<CommunityPeer> notify_settings:flags.3?PeerNotifySettings admins_count:flags.1?int kicked_count:flags.2?int peer_link_requests_pending:flags.0?int = ChatFull;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>id</mark> | [`long`](type/long) | NOTHING |
| <mark>about</mark> | [`string`](type/string) | NOTHING |
| <mark>chat_photo</mark> | [`Photo`](type/Photo) | NOTHING |
| <mark>linked_peers</mark> | [`Vector<CommunityPeer>`](type/CommunityPeer) | NOTHING |
| **notify_settings** | [`flags.3?PeerNotifySettings`](type/PeerNotifySettings) | NOTHING |
| **admins_count** | [`flags.1?int`](type/int) | NOTHING |
| **kicked_count** | [`flags.2?int`](type/int) | NOTHING |
| **peer_link_requests_pending** | [`flags.0?int`](type/int) | NOTHING |

---

## Type

[ChatFull](type/ChatFull)

---

## Example

```php
$chatFull = $client->communityFull(
	id : 1619620624771681168,
	about : 'DkxNU6tc3h0qSHJl',
	chat_photo : $client->photoEmpty(
		id : 7553723969230604922,
	),
	linked_peers : array(
		$client->communityPeer(
			can_view_history : true,
			visible : true,
			peer : $client->peerUser(
				user_id : 2697260131235127951,
			),
		),
	),
	notify_settings : $client->peerNotifySettings(
		show_previews : true,
		silent : true,
		mute_until : 82,
		ios_sound : $client->notificationSoundDefault(),
		android_sound : $client->notificationSoundDefault(),
		other_sound : $client->notificationSoundDefault(),
		stories_muted : true,
		stories_hide_sender : false,
		stories_ios_sound : $client->notificationSoundDefault(),
		stories_android_sound : $client->notificationSoundDefault(),
		stories_other_sound : $client->notificationSoundDefault(),
	),
	admins_count : 85,
	kicked_count : 80,
	peer_link_requests_pending : 74,
);
```