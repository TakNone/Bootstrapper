# updatePeerSettings

**Description** : *Settings of a certain peer have changed*

**Layer** : 237

```tl
updatePeerSettings#6a7e7366 peer:Peer settings:PeerSettings = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>peer</mark> | [`Peer`](type/Peer) | The peer |
| <mark>settings</mark> | [`PeerSettings`](type/PeerSettings) | Associated peer settings |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updatePeerSettings(
	peer : $client->peerUser(
		user_id : -2535597182269690993,
	),
	settings : $client->peerSettings(
		report_spam : true,
		add_contact : true,
		block_contact : true,
		share_contact : true,
		need_contacts_exception : true,
		report_geo : true,
		autoarchived : true,
		invite_members : true,
		request_chat_broadcast : true,
		business_bot_paused : true,
		business_bot_can_reply : true,
		spam : true,
		geo_distance : 63,
		request_chat_title : 'eNkmEn5urALjqTtQ',
		request_chat_date : 12,
		business_bot_id : 5613065274830756268,
		business_bot_manage_url : 'https://docs.liveproto.dev',
		charge_paid_message_stars : -1963266553947271265,
		registration_month : '37idWaDuI6wFBKHT',
		phone_country : '+1234567890',
		name_change_date : 86,
		photo_change_date : 40,
		bot_inviter_id : 6804421043216522698,
		bot_owner_id : 3022338902413855633,
	),
);
```