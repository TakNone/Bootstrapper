# account.passkeys

**Description** : *List of passkeys &raquo; associated to the current account*

**Layer** : 237

```tl
account.passkeys#f8e0aa1c passkeys:Vector<Passkey> = account.Passkeys;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>passkeys</mark> | [`Vector<Passkey>`](type/Passkey) | List of passkeys that can be used to log into the current account |

---

## Type

[account.Passkeys](type/account.Passkeys)

---

## Example

```php
$accountPasskeys = $client->account->passkeys(
	passkeys : array(
		$client->passkey(
			id : 'm3QLq7j2lhRoXVrJ',
			name : 'FxQ4arncuipls2JK',
			date : 41,
			software_emoji_id : 3083717793357183299,
			last_usage_date : 32,
		),
	),
);
```