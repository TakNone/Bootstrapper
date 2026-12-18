# photos.photosSlice

**Description** : *Incomplete list of photos with auxiliary data*

**Layer** : 237

```tl
photos.photosSlice#15051f54 count:int photos:Vector<Photo> users:Vector<User> = photos.Photos;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>count</mark> | [`int`](type/int) | Total number of photos |
| <mark>photos</mark> | [`Vector<Photo>`](type/Photo) | List of photos |
| <mark>users</mark> | [`Vector<User>`](type/User) | List of mentioned users |

---

## Type

[photos.Photos](type/photos.Photos)

---

## Example

```php
$photosPhotos = $client->photos->photosSlice(
	count : 93,
	photos : array(
		$client->photoEmpty(
			id : 8509623003339922494,
		),
		$client->photo(
			has_stickers : true,
			id : -1698045126823188645,
			access_hash : -7249647383384178979,
			file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			date : 97,
			sizes : array(
				$client->photoSizeEmpty(
					type : 'sfBXCGmeF7QY8VtM',
				),
				$client->photoSize(
					type : '6eTu8izCf3xmoqHd',
					w : 95,
					h : 45,
					size : 71,
				),
				$client->photoCachedSize(
					type : 'y532i8onek6sCdKS',
					w : 46,
					h : 62,
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoStrippedSize(
					type : 'o6taRmnXq2VpbLlx',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoSizeProgressive(
					type : 'REg3oUIv4Kh1xDBJ',
					w : 53,
					h : 52,
					sizes : array(4),
				),
				$client->photoPathSize(
					type : '2rdufQBvwT0l3kUy',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
			),
			video_sizes : array(
				$client->videoSize(
					type : 'j3hmqUb9DYxCOilI',
					w : 26,
					h : 97,
					size : 78,
					video_start_ts : 1646909.458984375,
				),
				$client->videoSizeEmojiMarkup(
					emoji_id : 6045951448684713445,
					background_colors : array(1),
				),
				$client->videoSizeStickerMarkup(
					stickerset : $client->inputStickerSetEmpty(),
					sticker_id : -5932412427697357422,
					background_colors : array(63),
				),
			),
			dc_id : 97,
		),
	),
	users : array(
		$client->userEmpty(
			id : 7384649403789151877,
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
			id : 7992111855466825486,
			access_hash : -1245264378493135966,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 86,
			restriction_reason : array(
				$client->restrictionReason(
					platform : 's2t0LqYW364ailNP',
					reason : 'cqk4yo5QWsVnitRJ',
					text : 'lQDFmbYHjRAtTSKw',
				),
			),
			bot_inline_placeholder : '4Fdg7B8w3fOn2LVs',
			lang_code : 'ZVAw7R5MzHWaB14O',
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
				max_id : 40,
			),
			color : $client->peerColor(
				color : 73,
				background_emoji_id : -8614232216411415641,
			),
			profile_color : $client->peerColor(
				color : 52,
				background_emoji_id : 1521623644744324955,
			),
			bot_active_users : 18,
			bot_verification_icon : -5581102159406665061,
			send_paid_messages_stars : -3880953190310510556,
			linked_community_id : 6156391539360516971,
		),
	),
);
```