# premium.boostsList

**Description** : *List of boosts that were applied to a peer by multiple users*

**Layer** : 237

```tl
premium.boostsList#86f8613c flags:# count:int boosts:Vector<Boost> next_offset:flags.0?string users:Vector<User> = premium.BoostsList;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>count</mark> | [`int`](type/int) | Total number of results |
| <mark>boosts</mark> | [`Vector<Boost>`](type/Boost) | Boosts |
| **next_offset** | [`flags.0?string`](type/string) | Offset that can be used for pagination |
| <mark>users</mark> | [`Vector<User>`](type/User) | Mentioned users |

---

## Type

[premium.BoostsList](type/premium.BoostsList)

---

## Example

```php
$premiumBoostsList = $client->premium->boostsList(
	count : 17,
	boosts : array(
		$client->boost(
			gift : true,
			giveaway : true,
			unclaimed : true,
			id : 'xjEkBY9M1TaFhVZA',
			user_id : 7508386116952855577,
			giveaway_msg_id : 61,
			date : 78,
			expires : 19,
			used_gift_slug : 'hQMGwTsfilnu2JC4',
			multiplier : 10,
			stars : -6531784126509050304,
		),
	),
	next_offset : '2zPXNMaCnqIDTogZ',
	users : array(
		$client->userEmpty(
			id : -7097190200390392693,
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
			id : -1916866192853812757,
			access_hash : 1851726326592175530,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 72,
			restriction_reason : array(
				$client->restrictionReason(
					platform : '9P3sxdtqbnFmrSwT',
					reason : '1VsQWY6Xlxf0HOAG',
					text : 'JWQsmj4BCenVA5rx',
				),
			),
			bot_inline_placeholder : 'iTx0mGPNHeXv8fjV',
			lang_code : 'dKC3rw4MY5Tf1NnQ',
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
				max_id : 14,
			),
			color : $client->peerColor(
				color : 28,
				background_emoji_id : 3576190568961904011,
			),
			profile_color : $client->peerColor(
				color : 82,
				background_emoji_id : -6173706522651790565,
			),
			bot_active_users : 27,
			bot_verification_icon : 1543663496005532063,
			send_paid_messages_stars : 1836832208521607722,
			linked_community_id : -5648861457625009024,
		),
	),
);
```