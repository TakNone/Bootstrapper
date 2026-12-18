# updateSimBindState

**Layer** : 237

```tl
updateSimBindState#c5adbac5 state:account.SimBindState = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>state</mark> | [`account.SimBindState`](type/account.SimBindState) | NOTHING |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateSimBindState(
	state : $client->account->simBindState(
		bound : true,
		primary : true,
		weak : true,
		required : true,
		restricted : true,
		until_date : 33,
	),
);
```