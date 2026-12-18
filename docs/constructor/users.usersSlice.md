# users.usersSlice

**Description** : *Describes a partial list of users*

**Layer** : 237

```tl
users.usersSlice#315a4974 count:int users:Vector<User> = users.Users;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>count</mark> | [`int`](type/int) | Total number of users (bigger than the users specified in users) |
| <mark>users</mark> | [`Vector<User>`](type/User) | Subset of users |

---

## Type

[users.Users](type/users.Users)

---

## Example

```php
$usersUsers = $client->users->usersSlice(
	count : 1,
	users : array(
		$client->userEmpty(
			id : -6902624919478508324,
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
			id : 2400141599153874646,
			access_hash : -9021409242946196864,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 60,
			restriction_reason : array(
				$client->restrictionReason(
					platform : 'EAZ0eOhQ9NsGPtf4',
					reason : 'DATnN5g9mOYd4v8z',
					text : 'VPUBoiHGSIqLgnRp',
				),
			),
			bot_inline_placeholder : 'ES0ljJnLeGwXKxsq',
			lang_code : 'sVtKYWCOGhgoycxD',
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
				max_id : 13,
			),
			color : $client->peerColor(
				color : 32,
				background_emoji_id : -7078180060734838873,
			),
			profile_color : $client->peerColor(
				color : 88,
				background_emoji_id : 5723625608816121188,
			),
			bot_active_users : 44,
			bot_verification_icon : 266409389997725084,
			send_paid_messages_stars : 2740386657928358896,
			linked_community_id : 741451371612179525,
		),
	),
);
```