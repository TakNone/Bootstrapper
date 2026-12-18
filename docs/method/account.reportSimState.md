# account.reportSimState

**Layer** : 237

```tl
account.reportSimState#3e968b8 flags:# sim_present:flags.0?true sim_changed:flags.1?true sim:flags.2?InputSimInfo = Updates;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **sim_present** | [`flags.0?true`](type/true) | NOTHING |
| **sim_changed** | [`flags.1?true`](type/true) | NOTHING |
| **sim** | [`flags.2?InputSimInfo`](type/InputSimInfo) | NOTHING |

---

## Result

[Updates](type/Updates)

---

## Example

```php
$updates = $client->account->reportSimState(
	sim_present : true,
	sim_changed : true,
	sim : $client->inputSimInfo(
		ambiguous : true,
		subscription_id : 65,
		carrier : 'egI0CpvATlNYkMD3',
		ios_token : 'gPyAqu51bsDxYEz6',
	),
);
```