# contacts.importedContacts

**Description** : *Info on successfully imported contacts*

**Layer** : 237

```tl
contacts.importedContacts#77d01c3b imported:Vector<ImportedContact> popular_invites:Vector<PopularContact> retry_contacts:Vector<long> users:Vector<User> = contacts.ImportedContacts;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>imported</mark> | [`Vector<ImportedContact>`](type/ImportedContact) | List of successfully imported contacts |
| <mark>popular_invites</mark> | [`Vector<PopularContact>`](type/PopularContact) | Popular contacts |
| <mark>retry_contacts</mark> | [`Vector<long>`](type/long) | List of contact ids that could not be imported due to system limitation and will need to be imported at a later date |
| <mark>users</mark> | [`Vector<User>`](type/User) | List of users |

---

## Type

[contacts.ImportedContacts](type/contacts.ImportedContacts)

---

## Example

```php
$contactsImportedContacts = $client->contacts->importedContacts(
	imported : array(
		$client->importedContact(
			user_id : 6771992595340652871,
			client_id : -2803188389504039722,
		),
	),
	popular_invites : array(
		$client->popularContact(
			client_id : -1351493166899302637,
			importers : 47,
		),
	),
	retry_contacts : array(8416526071553450690),
	users : array(
		$client->userEmpty(
			id : 226299479971549856,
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
			id : 4541429515871006185,
			access_hash : -872957948232999769,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 24,
			restriction_reason : array(
				$client->restrictionReason(
					platform : '6pk3SsWHZLyq7RhF',
					reason : 'UTImaDAcOHlBhjYo',
					text : 'vSKJFW09snglDwZu',
				),
			),
			bot_inline_placeholder : '8sRmv7bDoV23BENH',
			lang_code : 'if7zQA3EueYKDqaj',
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
				max_id : 2,
			),
			color : $client->peerColor(
				color : 22,
				background_emoji_id : 6320868312194386972,
			),
			profile_color : $client->peerColor(
				color : 32,
				background_emoji_id : -1317545816448561895,
			),
			bot_active_users : 54,
			bot_verification_icon : -2230585453388407834,
			send_paid_messages_stars : -5238318572690647976,
			linked_community_id : 4476159272262760216,
		),
	),
);
```