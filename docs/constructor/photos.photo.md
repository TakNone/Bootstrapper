# photos.photo

**Description** : *Photo with auxiliary data*

**Layer** : 237

```tl
photos.photo#20212ca8 photo:Photo users:Vector<User> = photos.Photo;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>photo</mark> | [`Photo`](type/Photo) | Photo |
| <mark>users</mark> | [`Vector<User>`](type/User) | Users |

---

## Type

[photos.Photo](type/photos.Photo)

---

## Example

```php
$photosPhoto = $client->photos->photo(
	photo : $client->photoEmpty(
		id : 175743987798656157,
	),
	users : array(
		$client->userEmpty(
			id : 2549501097805000015,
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
			id : 6843771255889162189,
			access_hash : -3565967515747146077,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 22,
			restriction_reason : array(
				$client->restrictionReason(
					platform : 'ZFRvwDsxT9geOYLS',
					reason : 'cEvaQdVo3uFGMsBY',
					text : '2U37ozOdvSXAqTc0',
				),
			),
			bot_inline_placeholder : '3u0JFNhSdVs1Me48',
			lang_code : 'GgELAvsf8p4FoJre',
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
				max_id : 12,
			),
			color : $client->peerColor(
				color : 29,
				background_emoji_id : -1770865695271706590,
			),
			profile_color : $client->peerColor(
				color : 98,
				background_emoji_id : 6997974315920186820,
			),
			bot_active_users : 5,
			bot_verification_icon : -5641856464256025867,
			send_paid_messages_stars : 2798552686941519874,
			linked_community_id : 2211601217472863670,
		),
	),
);
```