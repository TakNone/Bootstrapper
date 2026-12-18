# photos.photos

**Description** : *Full list of photos with auxiliary data*

**Layer** : 237

```tl
photos.photos#8dca6aa5 photos:Vector<Photo> users:Vector<User> = photos.Photos;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>photos</mark> | [`Vector<Photo>`](type/Photo) | List of photos |
| <mark>users</mark> | [`Vector<User>`](type/User) | List of mentioned users |

---

## Type

[photos.Photos](type/photos.Photos)

---

## Example

```php
$photosPhotos = $client->photos->photos(
	photos : array(
		$client->photoEmpty(
			id : -7195809456570409470,
		),
		$client->photo(
			has_stickers : true,
			id : 8957697433400891116,
			access_hash : 4235400165902169722,
			file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			date : 73,
			sizes : array(
				$client->photoSizeEmpty(
					type : 'oLIesruSzmp2hbtx',
				),
				$client->photoSize(
					type : 'X6CoJGsYqaizu4Zn',
					w : 63,
					h : 8,
					size : 7,
				),
				$client->photoCachedSize(
					type : 'AMDepsxov53ZTQJP',
					w : 79,
					h : 81,
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoStrippedSize(
					type : 'A09ZgbQKFIBGvunt',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoSizeProgressive(
					type : '1ue0gQMITSCRtBoF',
					w : 98,
					h : 22,
					sizes : array(84),
				),
				$client->photoPathSize(
					type : 'X42qbMNYuna8lKyi',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
			),
			video_sizes : array(
				$client->videoSize(
					type : 'o823PUYrnDTZf9Kz',
					w : 72,
					h : 92,
					size : 35,
					video_start_ts : -1517140.9833984375,
				),
				$client->videoSizeEmojiMarkup(
					emoji_id : -268961019728936699,
					background_colors : array(60),
				),
				$client->videoSizeStickerMarkup(
					stickerset : $client->inputStickerSetEmpty(),
					sticker_id : 9033635286302934985,
					background_colors : array(80),
				),
			),
			dc_id : 35,
		),
	),
	users : array(
		$client->userEmpty(
			id : 5114787904927493756,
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
			id : -8349579587523095178,
			access_hash : -2821168469868326526,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 81,
			restriction_reason : array(
				$client->restrictionReason(
					platform : 'u8XjPw1O4hnTi3xZ',
					reason : 'AmyeRwDdb2nHOctv',
					text : 'xd8URgJzDWpMBsqO',
				),
			),
			bot_inline_placeholder : 'nWpuS8RDO6rQfmjU',
			lang_code : '1WgKpP2m8ZoE6UiS',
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
				max_id : 100,
			),
			color : $client->peerColor(
				color : 98,
				background_emoji_id : -3256608676554147369,
			),
			profile_color : $client->peerColor(
				color : 25,
				background_emoji_id : 3819375906550863188,
			),
			bot_active_users : 78,
			bot_verification_icon : -3910033679269508078,
			send_paid_messages_stars : 5127583953297232260,
			linked_community_id : 4363744295450254599,
		),
	),
);
```