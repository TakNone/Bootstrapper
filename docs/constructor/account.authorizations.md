# account.authorizations

**Description** : *Logged\-in sessions*

**Layer** : 237

```tl
account.authorizations#4bff8ea0 authorization_ttl_days:int authorizations:Vector<Authorization> = account.Authorizations;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>authorization_ttl_days</mark> | [`int`](type/int) | Time-to-live of session |
| <mark>authorizations</mark> | [`Vector<Authorization>`](type/Authorization) | Logged-in sessions |

---

## Type

[account.Authorizations](type/account.Authorizations)

---

## Example

```php
$accountAuthorizations = $client->account->authorizations(
	authorization_ttl_days : 34,
	authorizations : array(
		$client->authorization(
			current : true,
			official_app : true,
			password_pending : true,
			encrypted_requests_disabled : true,
			call_requests_disabled : true,
			unconfirmed : true,
			sim_bind_primary : true,
			hash : 0,
			device_model : 'gBosID6k5huvnqFP',
			platform : 'e8g0tvR16P4ZHSLb',
			system_version : 'j4OTgC35FoZJBQhz',
			api_id : 74,
			app_name : 'ZNp2xEABmltYCUMj',
			app_version : 'nxMRl0KiSePwhOF1',
			date_created : 62,
			date_active : 57,
			ip : '127.0.0.1',
			country : 'NRd4c9xyokJEHGMq',
			region : 'BgJl1LqCXa06rIGw',
		),
	),
);
```