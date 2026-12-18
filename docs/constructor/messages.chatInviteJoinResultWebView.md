# messages.chatInviteJoinResultWebView

**Layer** : 237

```tl
messages.chatInviteJoinResultWebView#61ca29d3 bot_id:long query_id:long users:Vector<User> = messages.ChatInviteJoinResult;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>bot_id</mark> | [`long`](type/long) | NOTHING |
| <mark>query_id</mark> | [`long`](type/long) | NOTHING |
| <mark>users</mark> | [`Vector<User>`](type/User) | NOTHING |

---

## Type

[messages.ChatInviteJoinResult](type/messages.ChatInviteJoinResult)

---

## Example

```php
$messagesChatInviteJoinResult = $client->messages->chatInviteJoinResultWebView(
	bot_id : 2057945828660390018,
	query_id : -5545128223443822857,
	users : array(
		$client->userEmpty(
			id : 4254050557499001902,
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
			id : -3596805901805820745,
			access_hash : 8782466822479624481,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 100,
			restriction_reason : array(
				$client->restrictionReason(
					platform : 'YDnGske0vJNHwU5C',
					reason : 'dWmYC6NZ9Xsaqvck',
					text : 'UcL3DIYw4QNvXAp5',
				),
			),
			bot_inline_placeholder : 'lJ5zETsvgSYbxoWf',
			lang_code : 'yLIG1nest60V5W7O',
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
				max_id : 97,
			),
			color : $client->peerColor(
				color : 94,
				background_emoji_id : -8542592250761858137,
			),
			profile_color : $client->peerColor(
				color : 41,
				background_emoji_id : 1775756164840892512,
			),
			bot_active_users : 27,
			bot_verification_icon : -7774540739006067348,
			send_paid_messages_stars : 7368009886055595504,
			linked_community_id : 3041571177921947634,
		),
	),
);
```