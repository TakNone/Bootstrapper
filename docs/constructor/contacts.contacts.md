# contacts.contacts

**Description** : *The current user&#039;s contact list and info on users*

**Layer** : 237

```tl
contacts.contacts#eae87e42 contacts:Vector<Contact> saved_count:int users:Vector<User> = contacts.Contacts;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>contacts</mark> | [`Vector<Contact>`](type/Contact) | Contact list |
| <mark>saved_count</mark> | [`int`](type/int) | Number of contacts that were saved successfully |
| <mark>users</mark> | [`Vector<User>`](type/User) | User list |

---

## Type

[contacts.Contacts](type/contacts.Contacts)

---

## Example

```php
$contactsContacts = $client->contacts->contacts(
	contacts : array(
		$client->contact(
			user_id : 664549886043459689,
			mutual : false,
		),
	),
	saved_count : 68,
	users : array(
		$client->userEmpty(
			id : 6790850693265301071,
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
			id : -3340013064295564008,
			access_hash : -3349495907143454325,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 88,
			restriction_reason : array(
				$client->restrictionReason(
					platform : '6I3l2W17wycZhD0j',
					reason : 'UdqB8GMDg4bcsjRk',
					text : 'ql7p0BJvzOnMYfkC',
				),
			),
			bot_inline_placeholder : 'cxEYnFebDRkvX9MK',
			lang_code : 'JtlCFmnjik2bzpAc',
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
				max_id : 87,
			),
			color : $client->peerColor(
				color : 88,
				background_emoji_id : 7037561803263034184,
			),
			profile_color : $client->peerColor(
				color : 51,
				background_emoji_id : 5159025054392068177,
			),
			bot_active_users : 100,
			bot_verification_icon : 4504349070085705084,
			send_paid_messages_stars : -3445369581185098735,
			linked_community_id : 7205708809578437156,
		),
	),
);
```