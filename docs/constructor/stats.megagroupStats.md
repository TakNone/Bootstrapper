# stats.megagroupStats

**Description** : *Supergroup statistics*

**Layer** : 237

```tl
stats.megagroupStats#ef7ff916 period:StatsDateRangeDays members:StatsAbsValueAndPrev messages:StatsAbsValueAndPrev viewers:StatsAbsValueAndPrev posters:StatsAbsValueAndPrev growth_graph:StatsGraph members_graph:StatsGraph new_members_by_source_graph:StatsGraph languages_graph:StatsGraph messages_graph:StatsGraph actions_graph:StatsGraph top_hours_graph:StatsGraph weekdays_graph:StatsGraph top_posters:Vector<StatsGroupTopPoster> top_admins:Vector<StatsGroupTopAdmin> top_inviters:Vector<StatsGroupTopInviter> users:Vector<User> = stats.MegagroupStats;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>period</mark> | [`StatsDateRangeDays`](type/StatsDateRangeDays) | Period in consideration |
| <mark>members</mark> | [`StatsAbsValueAndPrev`](type/StatsAbsValueAndPrev) | Member count change for period in consideration |
| <mark>messages</mark> | [`StatsAbsValueAndPrev`](type/StatsAbsValueAndPrev) | Message number change for period in consideration |
| <mark>viewers</mark> | [`StatsAbsValueAndPrev`](type/StatsAbsValueAndPrev) | Number of users that viewed messages, for range in consideration |
| <mark>posters</mark> | [`StatsAbsValueAndPrev`](type/StatsAbsValueAndPrev) | Number of users that posted messages, for range in consideration |
| <mark>growth_graph</mark> | [`StatsGraph`](type/StatsGraph) | Supergroup growth graph (absolute subscriber count) |
| <mark>members_graph</mark> | [`StatsGraph`](type/StatsGraph) | Members growth (relative subscriber count) |
| <mark>new_members_by_source_graph</mark> | [`StatsGraph`](type/StatsGraph) | New members by source graph |
| <mark>languages_graph</mark> | [`StatsGraph`](type/StatsGraph) | Subscriber language graph (pie chart) |
| <mark>messages_graph</mark> | [`StatsGraph`](type/StatsGraph) | Message activity graph (stacked bar graph, message type) |
| <mark>actions_graph</mark> | [`StatsGraph`](type/StatsGraph) | Group activity graph (deleted, modified messages, blocked users) |
| <mark>top_hours_graph</mark> | [`StatsGraph`](type/StatsGraph) | Activity per hour graph (absolute) |
| <mark>weekdays_graph</mark> | [`StatsGraph`](type/StatsGraph) | Activity per day of week graph (absolute) |
| <mark>top_posters</mark> | [`Vector<StatsGroupTopPoster>`](type/StatsGroupTopPoster) | Info about most active group members |
| <mark>top_admins</mark> | [`Vector<StatsGroupTopAdmin>`](type/StatsGroupTopAdmin) | Info about most active group admins |
| <mark>top_inviters</mark> | [`Vector<StatsGroupTopInviter>`](type/StatsGroupTopInviter) | Info about most active group inviters |
| <mark>users</mark> | [`Vector<User>`](type/User) | Info about users mentioned in statistics |

---

## Type

[stats.MegagroupStats](type/stats.MegagroupStats)

---

## Example

```php
$statsMegagroupStats = $client->stats->megagroupStats(
	period : $client->statsDateRangeDays(
		min_date : 20,
		max_date : 11,
	),
	members : $client->statsAbsValueAndPrev(
		current : -1886594.1396484375,
		previous : 312495.9521484375,
	),
	messages : $client->statsAbsValueAndPrev(
		current : -1848830.1484375,
		previous : -275474.4521484375,
	),
	viewers : $client->statsAbsValueAndPrev(
		current : 2079812.8681640625,
		previous : -1342457.5244140625,
	),
	posters : $client->statsAbsValueAndPrev(
		current : 1108667.875,
		previous : 1161906.7451171875,
	),
	growth_graph : $client->statsGraphAsync(
		token : 'fvQVuqiApSULFdZM',
	),
	members_graph : $client->statsGraphAsync(
		token : 'a1Z7LnH8w0dWoJr6',
	),
	new_members_by_source_graph : $client->statsGraphAsync(
		token : '8GaPOl0gAozsVN3Y',
	),
	languages_graph : $client->statsGraphAsync(
		token : 'fmcvFGXjIAKMu7aS',
	),
	messages_graph : $client->statsGraphAsync(
		token : 'a2ZSkR1w0u8hKryQ',
	),
	actions_graph : $client->statsGraphAsync(
		token : '8px3qklIwshOKgL2',
	),
	top_hours_graph : $client->statsGraphAsync(
		token : '8NqVi5SDwEtv9fur',
	),
	weekdays_graph : $client->statsGraphAsync(
		token : 'r0ejzKdu1Z2ER9PN',
	),
	top_posters : array(
		$client->statsGroupTopPoster(
			user_id : -1904804771145917587,
			messages : 9,
			avg_chars : 19,
		),
	),
	top_admins : array(
		$client->statsGroupTopAdmin(
			user_id : 482081236975040383,
			deleted : 5,
			kicked : 79,
			banned : 60,
		),
	),
	top_inviters : array(
		$client->statsGroupTopInviter(
			user_id : 1439696531609709757,
			invitations : 51,
		),
	),
	users : array(
		$client->userEmpty(
			id : 1486229031612489012,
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
			id : 2211485160320005403,
			access_hash : -1639158660125374501,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 56,
			restriction_reason : array(
				$client->restrictionReason(
					platform : 'rKpzi1PTYna8hmlD',
					reason : 'fmq19JwPuKGZs5kv',
					text : 'bDQvwlifCxqP7tXW',
				),
			),
			bot_inline_placeholder : 'bKhsiqMAvEOYBk0e',
			lang_code : 'Seszx6KoyZt0PHE4',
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
				max_id : 86,
			),
			color : $client->peerColor(
				color : 58,
				background_emoji_id : 7388886940097172309,
			),
			profile_color : $client->peerColor(
				color : 84,
				background_emoji_id : -5417900002457387764,
			),
			bot_active_users : 10,
			bot_verification_icon : -4113985533681301690,
			send_paid_messages_stars : -3898671943224687127,
			linked_community_id : 1993063063349395107,
		),
	),
);
```