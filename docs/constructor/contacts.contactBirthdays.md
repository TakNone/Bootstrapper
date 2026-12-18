# contacts.contactBirthdays

**Description** : *Birthday information of our contacts*

**Layer** : 237

```tl
contacts.contactBirthdays#114ff30d contacts:Vector<ContactBirthday> users:Vector<User> = contacts.ContactBirthdays;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>contacts</mark> | [`Vector<ContactBirthday>`](type/ContactBirthday) | Birthday info |
| <mark>users</mark> | [`Vector<User>`](type/User) | User information |

---

## Type

[contacts.ContactBirthdays](type/contacts.ContactBirthdays)

---

## Example

```php
$contactsContactBirthdays = $client->contacts->contactBirthdays(
	contacts : array(
		$client->contactBirthday(
			contact_id : -3595650738325615176,
			birthday : $client->birthday(
				day : 17,
				month : 70,
				year : 89,
			),
		),
	),
	users : array(
		$client->userEmpty(
			id : 1577755852231799111,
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
			id : 2701212969438531602,
			access_hash : 6491098217175933316,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 18,
			restriction_reason : array(
				$client->restrictionReason(
					platform : 'jv4ewiV51g3YNJ2R',
					reason : '0psNP1OlyzL4ZRV6',
					text : 'bKgu0EyRx479J5Ar',
				),
			),
			bot_inline_placeholder : 'jsnpNv9UFbDJ1KGM',
			lang_code : 'mrKvMAYX9oOP0kbj',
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
				max_id : 6,
			),
			color : $client->peerColor(
				color : 98,
				background_emoji_id : -7240580172773105671,
			),
			profile_color : $client->peerColor(
				color : 41,
				background_emoji_id : 355411334019770993,
			),
			bot_active_users : 76,
			bot_verification_icon : 8975204282647784429,
			send_paid_messages_stars : 8337807148179934676,
			linked_community_id : 2009148596152850799,
		),
	),
);
```