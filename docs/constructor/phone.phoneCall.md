# phone.phoneCall

**Description** : *A VoIP phone call*

**Layer** : 237

```tl
phone.phoneCall#ec82e140 phone_call:PhoneCall users:Vector<User> = phone.PhoneCall;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>phone_call</mark> | [`PhoneCall`](type/PhoneCall) | The VoIP phone call |
| <mark>users</mark> | [`Vector<User>`](type/User) | VoIP phone call participants |

---

## Type

[phone.PhoneCall](type/phone.PhoneCall)

---

## Example

```php
$phonePhoneCall = $client->phone->phoneCall(
	phone_call : $client->phoneCallEmpty(
		id : 3576587850665918886,
	),
	users : array(
		$client->userEmpty(
			id : 3608347955782095409,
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
			id : 3740040776838626863,
			access_hash : -7221282640929983319,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 41,
			restriction_reason : array(
				$client->restrictionReason(
					platform : 'JyRHfv0bzaEZh2k9',
					reason : '9APmYHWa5kRjMe1r',
					text : 'vFiSK6oUpc21Chz5',
				),
			),
			bot_inline_placeholder : 'PviuDrxTMWEZHbjf',
			lang_code : '7ZOmeustXIh4Dl1Q',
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
				max_id : 13,
			),
			color : $client->peerColor(
				color : 15,
				background_emoji_id : -1128130377038494616,
			),
			profile_color : $client->peerColor(
				color : 5,
				background_emoji_id : 4429669448726883656,
			),
			bot_active_users : 4,
			bot_verification_icon : 3941072037302820002,
			send_paid_messages_stars : 6357585274892227696,
			linked_community_id : -4874626659866782214,
		),
	),
);
```