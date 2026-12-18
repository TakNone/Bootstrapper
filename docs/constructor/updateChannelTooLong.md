# updateChannelTooLong

**Description** : *There are new updates in the specified channel, the client must fetch them manually by invoking updates\.getChannelDifference as specified in the documentation &raquo;*

**Layer** : 237

```tl
updateChannelTooLong#f4e4e5a flags:# channel_id:long pts:flags.0?int last_msg_id:flags.1?int last_msg_date:flags.1?int = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>channel_id</mark> | [`long`](type/long) | The channel |
| **pts** | [`flags.0?int`](type/int) | The PTS |
| **last_msg_id** | [`flags.1?int`](type/int) | NOTHING |
| **last_msg_date** | [`flags.1?int`](type/int) | NOTHING |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateChannelTooLong(
	channel_id : 6081518601657245232,
	pts : 72,
	last_msg_id : 80,
	last_msg_date : 38,
);
```