# payments.connectedStarRefBots

**Description** : *Active affiliations*

**Layer** : 237

```tl
payments.connectedStarRefBots#98d5ea1d count:int connected_bots:Vector<ConnectedBotStarRef> users:Vector<User> = payments.ConnectedStarRefBots;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>count</mark> | [`int`](type/int) | Total number of active affiliations |
| <mark>connected_bots</mark> | [`Vector<ConnectedBotStarRef>`](type/ConnectedBotStarRef) | The affiliations |
| <mark>users</mark> | [`Vector<User>`](type/User) | Peers mentioned in connected_bots |

---

## Type

[payments.ConnectedStarRefBots](type/payments.ConnectedStarRefBots)

---

## Example

```php
$paymentsConnectedStarRefBots = $client->payments->connectedStarRefBots(
	count : 77,
	connected_bots : array(
		$client->connectedBotStarRef(
			revoked : true,
			url : 'https://docs.liveproto.dev',
			date : 13,
			bot_id : 522260764102608381,
			commission_permille : 34,
			duration_months : 36,
			participants : 8490316354146894699,
			revenue : -7543570903900297360,
		),
	),
	users : array(
		$client->userEmpty(
			id : 6355126635433045405,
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
			id : -7400990119790901955,
			access_hash : 2834729942205509419,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 49,
			restriction_reason : array(
				$client->restrictionReason(
					platform : 'NC145nRSeJOyvtBV',
					reason : 'oyG67M1hXk4SpvEu',
					text : 'kIV49ogviKcT37L6',
				),
			),
			bot_inline_placeholder : 'IrftQcMsiTvyZFA6',
			lang_code : 'EOnpKarqxFLy3M9P',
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
				max_id : 46,
			),
			color : $client->peerColor(
				color : 44,
				background_emoji_id : -6788006307268550003,
			),
			profile_color : $client->peerColor(
				color : 45,
				background_emoji_id : -624012981021048908,
			),
			bot_active_users : 99,
			bot_verification_icon : 1283998069909650019,
			send_paid_messages_stars : 8899818350854939099,
			linked_community_id : -3997393450133207554,
		),
	),
);
```