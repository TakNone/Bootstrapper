# inputSimInfo

**Layer** : 237

```tl
inputSimInfo#aa73cfff flags:# ambiguous:flags.1?true subscription_id:flags.0?int carrier:flags.2?string ios_token:flags.3?string = InputSimInfo;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **ambiguous** | [`flags.1?true`](type/true) | NOTHING |
| **subscription_id** | [`flags.0?int`](type/int) | NOTHING |
| **carrier** | [`flags.2?string`](type/string) | NOTHING |
| **ios_token** | [`flags.3?string`](type/string) | NOTHING |

---

## Type

[InputSimInfo](type/InputSimInfo)

---

## Example

```php
$inputSimInfo = $client->inputSimInfo(
	ambiguous : true,
	subscription_id : 42,
	carrier : 'tWeSx7lwpIvHBzbP',
	ios_token : 'IA1z7YSfCwyirlBt',
);
```