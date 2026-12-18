# users.users

**Description** : *Describes a list of users \(or bots\)*

**Layer** : 237

```tl
users.users#62d706b8 users:Vector<User> = users.Users;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>users</mark> | [`Vector<User>`](type/User) | Users |

---

## Type

[users.Users](type/users.Users)

---

## Example

```php
$usersUsers = $client->users->users(
	users : array(
		$client->userEmpty(
			id : 3733072120227383440,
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
			id : 7275888243579821503,
			access_hash : 957250515846382058,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 2,
			restriction_reason : array(
				$client->restrictionReason(
					platform : 'Cx9dQO8smr0b6Weq',
					reason : 'CcT1QomqxXYnveKi',
					text : 'POVKqhoGDWACklau',
				),
			),
			bot_inline_placeholder : '6kZYCPOfyiz1q5rB',
			lang_code : 'kgua7fzL20YJh13W',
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
				max_id : 58,
			),
			color : $client->peerColor(
				color : 31,
				background_emoji_id : 7788524787910878163,
			),
			profile_color : $client->peerColor(
				color : 9,
				background_emoji_id : 5635811777841705611,
			),
			bot_active_users : 56,
			bot_verification_icon : -1529795447303860967,
			send_paid_messages_stars : -4952744900857308697,
			linked_community_id : -3128331526266065548,
		),
	),
);
```