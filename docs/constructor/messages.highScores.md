# messages.highScores

**Description** : *Highscores in a game*

**Layer** : 237

```tl
messages.highScores#9a3bfd99 scores:Vector<HighScore> users:Vector<User> = messages.HighScores;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>scores</mark> | [`Vector<HighScore>`](type/HighScore) | Highscores |
| <mark>users</mark> | [`Vector<User>`](type/User) | Users, associated to the highscores |

---

## Type

[messages.HighScores](type/messages.HighScores)

---

## Example

```php
$messagesHighScores = $client->messages->highScores(
	scores : array(
		$client->highScore(
			pos : 7,
			user_id : -536525903178426591,
			score : 70,
		),
	),
	users : array(
		$client->userEmpty(
			id : 2280211586236477929,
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
			id : 4013891458218753546,
			access_hash : 1433762626858939583,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 23,
			restriction_reason : array(
				$client->restrictionReason(
					platform : 'MScBK4JHR2FfZ5yW',
					reason : 'aT7J52wKmSvQ8j0D',
					text : 'iuBn7daSv8CTwMZc',
				),
			),
			bot_inline_placeholder : 'gZys7OxFceqNr3kP',
			lang_code : 'ia6HvnNxj297TIwq',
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
				max_id : 1,
			),
			color : $client->peerColor(
				color : 19,
				background_emoji_id : 5292580152275924738,
			),
			profile_color : $client->peerColor(
				color : 33,
				background_emoji_id : -5285102672840864302,
			),
			bot_active_users : 95,
			bot_verification_icon : 4326604555118361318,
			send_paid_messages_stars : -6782466873825286440,
			linked_community_id : 8926134171693389610,
		),
	),
);
```