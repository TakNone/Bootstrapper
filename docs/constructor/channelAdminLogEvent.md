# channelAdminLogEvent

**Description** : *Admin log event*

**Layer** : 237

```tl
channelAdminLogEvent#1fad68cd id:long date:int user_id:long action:ChannelAdminLogEventAction = ChannelAdminLogEvent;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>id</mark> | [`long`](type/long) | Event ID |
| <mark>date</mark> | [`int`](type/int) | Date |
| <mark>user_id</mark> | [`long`](type/long) | User ID |
| <mark>action</mark> | [`ChannelAdminLogEventAction`](type/ChannelAdminLogEventAction) | Action |

---

## Type

[ChannelAdminLogEvent](type/ChannelAdminLogEvent)

---

## Example

```php
$channelAdminLogEvent = $client->channelAdminLogEvent(
	id : -2067979835352954659,
	date : 86,
	user_id : 4915577503955172489,
	action : $client->channelAdminLogEventActionChangeTitle(
		prev_value : 'WrRhNdm0X94gCopf',
		new_value : 'BoqViTJeUIKSngH5',
	),
);
```