# aicompose.tones

**Description** : *The list of saved AI composer tones &raquo; of the current user*

**Layer** : 237

```tl
aicompose.tones#6c9d0efe hash:long tones:Vector<AiComposeTone> users:Vector<User> = aicompose.Tones;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>hash</mark> | [`long`](type/long) | Hash for pagination, for more info click here |
| <mark>tones</mark> | [`Vector<AiComposeTone>`](type/AiComposeTone) | The saved AI composer tones |
| <mark>users</mark> | [`Vector<User>`](type/User) | Mentioned users (i.e. the authors of the tones) |

---

## Type

[aicompose.Tones](type/aicompose.Tones)

---

## Example

```php
$aicomposeTones = $client->aicompose->tones(
	hash : 0,
	tones : array(
		$client->aiComposeTone(
			creator : true,
			id : -937174852400669651,
			access_hash : 5998262568544132624,
			slug : 'ZWvaOPdqT7L5QFoh',
			title : 'VPRYjHnUKzeSgmsL',
			emoji_id : -6051297733411292009,
			prompt : 'NoGVp7WfBabkJZwO',
			installs_count : 4,
			author_id : -7513002140268618469,
			example_english : $client->aiComposeToneExample(
				from : $client->textWithEntities(
					text : 'pWjlT7HRsYzOd0wG',
					entities : array(
						$client->messageEntityUnknown(...),
						$client->messageEntityMention(...),
						$client->messageEntityHashtag(...),
						$client->messageEntityBotCommand(...),
						$client->messageEntityUrl(...),
						$client->messageEntityEmail(...),
						$client->messageEntityBold(...),
						$client->messageEntityItalic(...),
						$client->messageEntityCode(...),
						$client->messageEntityPre(...),
						$client->messageEntityTextUrl(...),
						$client->messageEntityMentionName(...),
						$client->inputMessageEntityMentionName(...),
						$client->messageEntityPhone(...),
						$client->messageEntityCashtag(...),
						$client->messageEntityUnderline(...),
						$client->messageEntityStrike(...),
						$client->messageEntityBankCard(...),
						$client->messageEntitySpoiler(...),
						$client->messageEntityCustomEmoji(...),
						$client->messageEntityBlockquote(...),
						$client->messageEntityFormattedDate(...),
						$client->messageEntityDiffInsert(...),
						$client->messageEntityDiffReplace(...),
						$client->messageEntityDiffDelete(...),
						$client->messageEntityTonAddress(...),
					),
				),
				to : $client->textWithEntities(
					text : 'rCpOoQmDKbwj7vzI',
					entities : array(
						$client->messageEntityUnknown(...),
						$client->messageEntityMention(...),
						$client->messageEntityHashtag(...),
						$client->messageEntityBotCommand(...),
						$client->messageEntityUrl(...),
						$client->messageEntityEmail(...),
						$client->messageEntityBold(...),
						$client->messageEntityItalic(...),
						$client->messageEntityCode(...),
						$client->messageEntityPre(...),
						$client->messageEntityTextUrl(...),
						$client->messageEntityMentionName(...),
						$client->inputMessageEntityMentionName(...),
						$client->messageEntityPhone(...),
						$client->messageEntityCashtag(...),
						$client->messageEntityUnderline(...),
						$client->messageEntityStrike(...),
						$client->messageEntityBankCard(...),
						$client->messageEntitySpoiler(...),
						$client->messageEntityCustomEmoji(...),
						$client->messageEntityBlockquote(...),
						$client->messageEntityFormattedDate(...),
						$client->messageEntityDiffInsert(...),
						$client->messageEntityDiffReplace(...),
						$client->messageEntityDiffDelete(...),
						$client->messageEntityTonAddress(...),
					),
				),
			),
		),
		$client->aiComposeToneDefault(
			tone : 'AL2JlP3UHvnWbTc9',
			emoji_id : -1443831156688878175,
			title : 'oLzK9eZmrfRNt36y',
		),
	),
	users : array(
		$client->userEmpty(
			id : 7902505174726901538,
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
			id : -5195206820378528753,
			access_hash : -2102745815240497344,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 24,
			restriction_reason : array(
				$client->restrictionReason(
					platform : '45ARtKcjnlVyYTXE',
					reason : '4xtVh9YRCLiIPU3k',
					text : 'zTdAsRk1vZ5pV78L',
				),
			),
			bot_inline_placeholder : 'CvKwdHjrJR9UXqsS',
			lang_code : 'SfRrG6Nm4IMbu5ow',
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
				max_id : 51,
			),
			color : $client->peerColor(
				color : 72,
				background_emoji_id : -3031536732651063439,
			),
			profile_color : $client->peerColor(
				color : 87,
				background_emoji_id : 8173520091128470900,
			),
			bot_active_users : 45,
			bot_verification_icon : -4393559499737990682,
			send_paid_messages_stars : -3314521469689983465,
			linked_community_id : -4655506858585161220,
		),
	),
);
```