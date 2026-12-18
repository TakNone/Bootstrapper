# bots.accessSettings

**Description** : *Access restriction settings for a managed bot &raquo;*

**Layer** : 237

```tl
bots.accessSettings#dd1fbf93 flags:# restricted:flags.0?true add_users:flags.1?Vector<User> = bots.AccessSettings;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **restricted** | [`flags.0?true`](type/true) | If set, only the owner and the users in add_users can access the managed bot |
| **add_users** | [`flags.1?Vector<User>`](type/User) | Additional users (max 10, excluding the owner) who can access the managed bot; only present when restricted is set |

---

## Type

[bots.AccessSettings](type/bots.AccessSettings)

---

## Example

```php
$botsAccessSettings = $client->bots->accessSettings(
	restricted : true,
	add_users : array(
		$client->userEmpty(
			id : 5986587636016866712,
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
			id : -2037645285459703460,
			access_hash : 5098405403191811965,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 26,
			restriction_reason : array(
				$client->restrictionReason(
					platform : 'gWABXbziSD3hfkpN',
					reason : 'SAsaW8l4QYOofL6z',
					text : 'J1jG5U0MVz83qPtZ',
				),
			),
			bot_inline_placeholder : 'rVMAvod7xhquCQKp',
			lang_code : 'NWwv5XfV6sQp4iu9',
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
				max_id : 70,
			),
			color : $client->peerColor(
				color : 47,
				background_emoji_id : 1594756763352658267,
			),
			profile_color : $client->peerColor(
				color : 58,
				background_emoji_id : -2333266625584794369,
			),
			bot_active_users : 32,
			bot_verification_icon : -3542030532948617347,
			send_paid_messages_stars : 882181510123883736,
			linked_community_id : -3999512467903250404,
		),
	),
);
```