# messages.exportedChatInviteReplaced

**Description** : *The specified chat invite was replaced with another one*

**Layer** : 237

```tl
messages.exportedChatInviteReplaced#222600ef invite:ExportedChatInvite new_invite:ExportedChatInvite users:Vector<User> = messages.ExportedChatInvite;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>invite</mark> | [`ExportedChatInvite`](type/ExportedChatInvite) | The replaced chat invite |
| <mark>new_invite</mark> | [`ExportedChatInvite`](type/ExportedChatInvite) | The invite that replaces the previous invite |
| <mark>users</mark> | [`Vector<User>`](type/User) | Mentioned users |

---

## Type

[messages.ExportedChatInvite](type/messages.ExportedChatInvite)

---

## Example

```php
$messagesExportedChatInvite = $client->messages->exportedChatInviteReplaced(
	invite : $client->chatInviteExported(
		revoked : true,
		permanent : true,
		request_needed : true,
		link : 'IH6jO8eCXlGqBgd1',
		admin_id : 5839747580127220868,
		date : 57,
		start_date : 36,
		expire_date : 87,
		usage_limit : 42,
		usage : 47,
		requested : 46,
		subscription_expired : 34,
		title : '3OaNR41DPFgEsMJ5',
		subscription_pricing : $client->starsSubscriptionPricing(
			period : 18,
			amount : 6738999332596982096,
		),
	),
	new_invite : $client->chatInviteExported(
		revoked : true,
		permanent : true,
		request_needed : true,
		link : 'Js8B7NWcKLRPgvDZ',
		admin_id : 7551410398761072363,
		date : 40,
		start_date : 5,
		expire_date : 36,
		usage_limit : 94,
		usage : 32,
		requested : 52,
		subscription_expired : 11,
		title : 's6I5yxCWFaK0cnjS',
		subscription_pricing : $client->starsSubscriptionPricing(
			period : 41,
			amount : 6901626835834047219,
		),
	),
	users : array(
		$client->userEmpty(
			id : -4311536836748419214,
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
			id : -18971091757275148,
			access_hash : 3944735465962735775,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 88,
			restriction_reason : array(
				$client->restrictionReason(
					platform : 'NtL9nhiYp6dMOKwa',
					reason : '0maZgkSM5Yt9NHsA',
					text : 'ZPa7VFJYtGBSOA6U',
				),
			),
			bot_inline_placeholder : 'nk4rSXZRhVoC7uQx',
			lang_code : 'Nbjxh4zqIcQZVroB',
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
				max_id : 71,
			),
			color : $client->peerColor(
				color : 58,
				background_emoji_id : 1521746365375486809,
			),
			profile_color : $client->peerColor(
				color : 54,
				background_emoji_id : 2343966634478380463,
			),
			bot_active_users : 21,
			bot_verification_icon : -1362310037549334284,
			send_paid_messages_stars : 8178710028795703714,
			linked_community_id : 8998082928905701705,
		),
	),
);
```