# messages.exportedChatInvite

**Description** : *Info about a chat invite*

**Layer** : 237

```tl
messages.exportedChatInvite#1871be50 invite:ExportedChatInvite users:Vector<User> = messages.ExportedChatInvite;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>invite</mark> | [`ExportedChatInvite`](type/ExportedChatInvite) | Info about the chat invite |
| <mark>users</mark> | [`Vector<User>`](type/User) | Mentioned users |

---

## Type

[messages.ExportedChatInvite](type/messages.ExportedChatInvite)

---

## Example

```php
$messagesExportedChatInvite = $client->messages->exportedChatInvite(
	invite : $client->chatInviteExported(
		revoked : true,
		permanent : true,
		request_needed : true,
		link : 'rhdTcDP2ISzsoqbk',
		admin_id : 9190833770948393267,
		date : 59,
		start_date : 51,
		expire_date : 82,
		usage_limit : 17,
		usage : 38,
		requested : 51,
		subscription_expired : 78,
		title : 'HGkEWdU3rJCm1YMj',
		subscription_pricing : $client->starsSubscriptionPricing(
			period : 16,
			amount : 6755144800852611685,
		),
	),
	users : array(
		$client->userEmpty(
			id : -5695301461020322042,
		),
		$client->user(
			self : true,
			contact : true,
			mutual_contact : true,
			deleted : true,
			bot : true,
			bot_chat_history : true,
			bot_nochats : true,
			verified : true,
			restricted : true,
			min : true,
			bot_inline_geo : true,
			support : true,
			scam : true,
			apply_min_photo : true,
			fake : true,
			bot_attach_menu : true,
			premium : true,
			attach_menu_enabled : true,
			bot_can_edit : true,
			close_friend : true,
			stories_hidden : true,
			stories_unavailable : true,
			contact_require_premium : true,
			bot_business : true,
			bot_has_main_app : true,
			bot_forum_view : true,
			bot_forum_can_manage_topics : true,
			bot_can_manage_bots : true,
			bot_guestchat : true,
			bot_guard : true,
			bot_forum_sidebar : true,
			id : 7408850743162109438,
			access_hash : -5939613771855688229,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 89,
			restriction_reason : array(
				$client->restrictionReason(
					platform : 'EW5aVZIFuXnBgLec',
					reason : '1G80bZNnSClzte9g',
					text : 'nOJWR1bcYX3Vw7P5',
				),
			),
			bot_inline_placeholder : 'hcAEGCaDTQ4nduqv',
			lang_code : 'Oas07d8rLQGRijHS',
			emoji_status : $client->emojiStatusEmpty(),
			usernames : array(
				$client->username(
					editable : true,
					active : true,
					deletable : true,
					expired : true,
					username : 'TakNone',
				),
			),
			stories_max_id : $client->recentStory(
				live : true,
				max_id : 49,
			),
			color : $client->peerColor(
				color : 18,
				background_emoji_id : 7713251944282136357,
			),
			profile_color : $client->peerColor(
				color : 41,
				background_emoji_id : -6444489473054530610,
			),
			bot_active_users : 4,
			bot_verification_icon : 79360773684102727,
			send_paid_messages_stars : 4607026526335111197,
			linked_community_id : 8170883976044138739,
		),
	),
);
```