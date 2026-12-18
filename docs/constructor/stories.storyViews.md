# stories.storyViews

**Description** : *Reaction and view counters for a list of stories*

**Layer** : 237

```tl
stories.storyViews#de9eed1d views:Vector<StoryViews> users:Vector<User> = stories.StoryViews;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>views</mark> | [`Vector<StoryViews>`](type/StoryViews) | View date and reaction information of multiple stories |
| <mark>users</mark> | [`Vector<User>`](type/User) | Mentioned users |

---

## Type

[stories.StoryViews](type/stories.StoryViews)

---

## Example

```php
$storiesStoryViews = $client->stories->storyViews(
	views : array(
		$client->storyViews(
			has_viewers : true,
			views_count : 46,
			forwards_count : 36,
			reactions : array(
				$client->reactionCount(
					chosen_order : 62,
					reaction : $client->reactionEmpty(),
					count : 44,
				),
			),
			reactions_count : 72,
			recent_viewers : array(-4305611221224136057),
		),
	),
	users : array(
		$client->userEmpty(
			id : -6494722753041155505,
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
			id : -2591705027906305601,
			access_hash : -1844633673842873664,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 83,
			restriction_reason : array(
				$client->restrictionReason(
					platform : '85hjue2RlS3F74mn',
					reason : 'o7sjYZ3CQ21qPAn0',
					text : 'VwjgS7uTHznMA9se',
				),
			),
			bot_inline_placeholder : 'FN7H61cv0LMwaKZe',
			lang_code : 'gkPuSR3XsWjmFtH4',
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
				max_id : 25,
			),
			color : $client->peerColor(
				color : 20,
				background_emoji_id : 5473501837599556477,
			),
			profile_color : $client->peerColor(
				color : 18,
				background_emoji_id : -4338209713354148359,
			),
			bot_active_users : 68,
			bot_verification_icon : -4744100522702233085,
			send_paid_messages_stars : -7246290189229920295,
			linked_community_id : 4513084502372798503,
		),
	),
);
```