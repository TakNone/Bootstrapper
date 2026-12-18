# wallet.userAddresses

**Layer** : 237

```tl
wallet.userAddresses#928e7b55 addresses:Vector<WalletUserAddress> users:Vector<User> = wallet.UserAddresses;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>addresses</mark> | [`Vector<WalletUserAddress>`](type/WalletUserAddress) | NOTHING |
| <mark>users</mark> | [`Vector<User>`](type/User) | NOTHING |

---

## Type

[wallet.UserAddresses](type/wallet.UserAddresses)

---

## Example

```php
$walletUserAddresses = $client->wallet->userAddresses(
	addresses : array(
		$client->walletUserAddress(
			user_id : 4390087753264175980,
			address : 'i7V3AbMIceg0D5ud',
			public_key : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
		),
	),
	users : array(
		$client->userEmpty(
			id : 7038498544037194014,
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
			id : -6517204559743014044,
			access_hash : -8537163384044850905,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 46,
			restriction_reason : array(
				$client->restrictionReason(
					platform : 'BqYztmwouKOAgWdX',
					reason : '4QKVqiU8wF0Z2gJc',
					text : 'lzNeDuIhxMjrswq7',
				),
			),
			bot_inline_placeholder : 'h68mC4dsytgbpDEe',
			lang_code : 'Z9nROUDYTKF67QuN',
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
				max_id : 2,
			),
			color : $client->peerColor(
				color : 97,
				background_emoji_id : 1346428028998115165,
			),
			profile_color : $client->peerColor(
				color : 10,
				background_emoji_id : -2791497542617938210,
			),
			bot_active_users : 22,
			bot_verification_icon : 7022571227684574846,
			send_paid_messages_stars : 9221561950340241021,
			linked_community_id : -5458810143210554939,
		),
	),
);
```