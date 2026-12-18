# messages.exportedChatInvites

**Description** : *Info about chat invites exported by a certain admin*

**Layer** : 237

```tl
messages.exportedChatInvites#bdc62dcc count:int invites:Vector<ExportedChatInvite> users:Vector<User> = messages.ExportedChatInvites;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>count</mark> | [`int`](type/int) | Number of invites exported by the admin |
| <mark>invites</mark> | [`Vector<ExportedChatInvite>`](type/ExportedChatInvite) | Exported invites |
| <mark>users</mark> | [`Vector<User>`](type/User) | Info about the admin |

---

## Type

[messages.ExportedChatInvites](type/messages.ExportedChatInvites)

---

## Example

```php
$messagesExportedChatInvites = $client->messages->exportedChatInvites(
	count : 83,
	invites : array(
		$client->chatInviteExported(
			revoked : true,
			permanent : true,
			request_needed : true,
			link : 'pDn1A5KNwzERmSuk',
			admin_id : -1366976747775389921,
			date : 68,
			start_date : 91,
			expire_date : 2,
			usage_limit : 25,
			usage : 22,
			requested : 7,
			subscription_expired : 42,
			title : 'yAiOk019N8TJcQDj',
			subscription_pricing : $client->starsSubscriptionPricing(
				period : 22,
				amount : 3521043800316817917,
			),
		),
		$client->chatInvitePublicJoinRequests(),
	),
	users : array(
		$client->userEmpty(
			id : 819415543269022165,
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
			id : -3061398752541180338,
			access_hash : -8503683519665076743,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 85,
			restriction_reason : array(
				$client->restrictionReason(
					platform : 'ShsiF2BUbdeLzIf0',
					reason : 'GBJu7e2ciRQVv5kT',
					text : 'FzyHKarfEtOPxR0m',
				),
			),
			bot_inline_placeholder : '4hgHdurtjysCP6Rq',
			lang_code : 'Qx5ZOEty3FhBdW19',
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
				max_id : 82,
			),
			color : $client->peerColor(
				color : 60,
				background_emoji_id : -512894210762664878,
			),
			profile_color : $client->peerColor(
				color : 25,
				background_emoji_id : 8065967089281704912,
			),
			bot_active_users : 28,
			bot_verification_icon : 6396804541206098932,
			send_paid_messages_stars : 1154277997325706427,
			linked_community_id : -7993327386770721383,
		),
	),
);
```