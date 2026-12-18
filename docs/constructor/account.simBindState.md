# account.simBindState

**Layer** : 237

```tl
account.simBindState#ea80490 flags:# bound:flags.0?true primary:flags.1?true weak:flags.2?true required:flags.4?true restricted:flags.5?true until_date:flags.3?int = account.SimBindState;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **bound** | [`flags.0?true`](type/true) | NOTHING |
| **primary** | [`flags.1?true`](type/true) | NOTHING |
| **weak** | [`flags.2?true`](type/true) | NOTHING |
| **required** | [`flags.4?true`](type/true) | NOTHING |
| **restricted** | [`flags.5?true`](type/true) | NOTHING |
| **until_date** | [`flags.3?int`](type/int) | NOTHING |

---

## Type

[account.SimBindState](type/account.SimBindState)

---

## Example

```php
$accountSimBindState = $client->account->simBindState(
	bound : true,
	primary : true,
	weak : true,
	required : true,
	restricted : true,
	until_date : 31,
);
```