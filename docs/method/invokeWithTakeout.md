# invokeWithTakeout

**Description** : *Invoke a method within a takeout session, see here &raquo; for more info*

**Layer** : 237

```tl
invokeWithTakeout#aca9fd2e {X:Type} takeout_id:long query:!X = X;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>takeout_id</mark> | [`long`](type/long) | Takeout session ID » |
| <mark>query</mark> | [`!X`](type/X) | Query |

---

## Result

[X](type/X)

---

## Example

```php
$x = $client->invokeWithTakeout(
	takeout_id : -3719010044963304076,
	query : $client->help->getConfig(raw : true),
);
```