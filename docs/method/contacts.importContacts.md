# contacts.importContacts

**Description** : *Imports contacts: saves a full list on the server, adds already registered contacts to the contact list, returns added contacts and their info*

**Layer** : 237

```tl
contacts.importContacts#2c800be5 contacts:Vector<InputContact> = contacts.ImportedContacts;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>contacts</mark> | [`Vector<InputContact>`](type/InputContact) | List of contacts to import |

---

## Result

[contacts.ImportedContacts](type/contacts.ImportedContacts)

---

## Example

```php
$contactsImportedContacts = $client->contacts->importContacts(
	contacts : array(
		$client->inputPhoneContact(
			client_id : 7794038328536252584,
			phone : '+1234567890',
			first_name : 'Tak',
			last_name : 'None',
			note : $client->textWithEntities(
				text : 'bWglizRUqMXyJGEH',
				entities : array(
					$client->messageEntityUnknown(
						offset : 0,
						length : 36,
					),
					$client->messageEntityMention(
						offset : 0,
						length : 82,
					),
					$client->messageEntityHashtag(
						offset : 0,
						length : 45,
					),
					$client->messageEntityBotCommand(
						offset : 0,
						length : 99,
					),
					$client->messageEntityUrl(
						offset : 0,
						length : 7,
					),
					$client->messageEntityEmail(
						offset : 0,
						length : 2,
					),
					$client->messageEntityBold(
						offset : 0,
						length : 82,
					),
					$client->messageEntityItalic(
						offset : 0,
						length : 63,
					),
					$client->messageEntityCode(
						offset : 0,
						length : 57,
					),
					$client->messageEntityPre(
						offset : 0,
						length : 8,
						language : 'gPOaqdZsHEhb4RWk',
					),
					$client->messageEntityTextUrl(
						offset : 0,
						length : 91,
						url : 'https://docs.liveproto.dev',
					),
					$client->messageEntityMentionName(
						offset : 0,
						length : 60,
						user_id : -7907326185807104445,
					),
					$client->inputMessageEntityMentionName(
						offset : 0,
						length : 76,
						user_id : $client->get_input_user(user : '@TakNone'),
					),
					$client->messageEntityPhone(
						offset : 0,
						length : 53,
					),
					$client->messageEntityCashtag(
						offset : 0,
						length : 32,
					),
					$client->messageEntityUnderline(
						offset : 0,
						length : 49,
					),
					$client->messageEntityStrike(
						offset : 0,
						length : 68,
					),
					$client->messageEntityBankCard(
						offset : 0,
						length : 26,
					),
					$client->messageEntitySpoiler(
						offset : 0,
						length : 70,
					),
					$client->messageEntityCustomEmoji(
						offset : 0,
						length : 92,
						document_id : -9211269936405618717,
					),
					$client->messageEntityBlockquote(
						collapsed : true,
						offset : 0,
						length : 10,
					),
					$client->messageEntityFormattedDate(
						relative : true,
						short_time : true,
						long_time : true,
						short_date : true,
						long_date : true,
						day_of_week : true,
						offset : 0,
						length : 38,
						date : 5,
					),
					$client->messageEntityDiffInsert(
						offset : 0,
						length : 25,
					),
					$client->messageEntityDiffReplace(
						offset : 0,
						length : 92,
						old_text : 'inCmR4WgQo51DvuN',
					),
					$client->messageEntityDiffDelete(
						offset : 0,
						length : 41,
					),
					$client->messageEntityTonAddress(
						offset : 0,
						length : 17,
					),
				),
			),
		),
	),
);
```