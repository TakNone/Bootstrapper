# payments.suggestedStarRefBots

**Description** : *A list of suggested mini apps with available affiliate programs*

**Layer** : 237

```tl
payments.suggestedStarRefBots#b4d5d859 flags:# count:int suggested_bots:Vector<StarRefProgram> users:Vector<User> next_offset:flags.0?string = payments.SuggestedStarRefBots;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>count</mark> | [`int`](type/int) | Total number of results (for pagination) |
| <mark>suggested_bots</mark> | [`Vector<StarRefProgram>`](type/StarRefProgram) | Suggested affiliate programs (full or partial list to be fetched using pagination) |
| <mark>users</mark> | [`Vector<User>`](type/User) | Peers mentioned in suggested_bots |
| **next_offset** | [`flags.0?string`](type/string) | Next offset for pagination |

---

## Type

[payments.SuggestedStarRefBots](type/payments.SuggestedStarRefBots)

---

## Example

```php
$paymentsSuggestedStarRefBots = $client->payments->suggestedStarRefBots(
	count : 67,
	suggested_bots : array(
		$client->starRefProgram(
			bot_id : 90626372350883100,
			commission_permille : 49,
			duration_months : 76,
			end_date : 15,
			daily_revenue_per_user : $client->starsAmount(
				amount : 7980914948121821699,
				nanos : 30,
			),
		),
	),
	users : array(
		$client->userEmpty(
			id : -4279290148292232825,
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
			id : 5786579442529738209,
			access_hash : -5227570601684555955,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 91,
			restriction_reason : array(
				$client->restrictionReason(
					platform : 'VDuEizMHxtd82hUc',
					reason : 'I4VlfSTGmvJEDNzn',
					text : 'dlYFiWf4yAIQ1ThO',
				),
			),
			bot_inline_placeholder : 'nVtqWZdpcluxRhHG',
			lang_code : 'r8puxMBG4cawloNd',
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
				max_id : 10,
			),
			color : $client->peerColor(
				color : 26,
				background_emoji_id : -3469545221701258529,
			),
			profile_color : $client->peerColor(
				color : 25,
				background_emoji_id : 5647993595935246979,
			),
			bot_active_users : 18,
			bot_verification_icon : 8245725525608173025,
			send_paid_messages_stars : -4709411193279497911,
			linked_community_id : -1176240317641780450,
		),
	),
	next_offset : '5YyoxIPHwbedRMsV',
);
```