# bots.editProfileWidgetData

**Layer** : 237

```tl
bots.editProfileWidgetData#35ff9572 flags:# cache_time:flags.0?int public_data:string = Bool;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **cache_time** | [`flags.0?int`](type/int) | NOTHING |
| <mark>public_data</mark> | [`string`](type/string) | NOTHING |

---

## Result

[Bool](type/Bool)

---

## Example

```php
$bool = $client->bots->editProfileWidgetData(
	cache_time : 36,
	public_data : 'r4e7oc1bOaMCzARw',
);
```