# account.webAuthorizations

**Description** : *Web authorizations*

**Layer** : 237

```tl
account.webAuthorizations#ed56c9fc authorizations:Vector<WebAuthorization> users:Vector<User> = account.WebAuthorizations;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>authorizations</mark> | [`Vector<WebAuthorization>`](type/WebAuthorization) | Web authorization list |
| <mark>users</mark> | [`Vector<User>`](type/User) | Users |

---

## Type

[account.WebAuthorizations](type/account.WebAuthorizations)

---

## Example

```php
$accountWebAuthorizations = $client->account->webAuthorizations(
	authorizations : array(
		$client->webAuthorization(
			hash : 0,
			bot_id : -2707136866886667825,
			domain : 'wdOgp7Q541GIMsjY',
			browser : 'BPEhjJy8KAlXxI5Q',
			platform : 'Duxf1QZ6U2Hiqlcg',
			date_created : 60,
			date_active : 100,
			ip : '127.0.0.1',
			region : 'erwilMLok2PV7Nmq',
		),
	),
	users : array(
		$client->userEmpty(
			id : -4857766397476005033,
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
			id : 1045122049593294956,
			access_hash : 8961402107007782664,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 58,
			restriction_reason : array(
				$client->restrictionReason(
					platform : 'OCZjXseSF9JoY5vQ',
					reason : 'B58r4aoQVhzWOASb',
					text : 'kSiL5K4YrosB9jA1',
				),
			),
			bot_inline_placeholder : '1m7tuFhJeoM0UVIa',
			lang_code : 'vP4qGukF6WhKU0Rc',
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
				max_id : 27,
			),
			color : $client->peerColor(
				color : 29,
				background_emoji_id : 3447710855966553204,
			),
			profile_color : $client->peerColor(
				color : 70,
				background_emoji_id : 6773256184571463902,
			),
			bot_active_users : 44,
			bot_verification_icon : 4003854184578120584,
			send_paid_messages_stars : 2864730372905740780,
			linked_community_id : 7325170390644768832,
		),
	),
);
```