# inputFeedEvent

**Layer** : 237

```tl
inputFeedEvent#6f89170e peer:InputPeer msg_id:int action:string surface:string flags:# recommendation_id:flags.0?long recommendation_rank:flags.1?int recommendation_role:flags.2?string kind:flags.3?string duration_ms:flags.4?int event_time:flags.5?int random_id:flags.6?long = InputFeedEvent;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>peer</mark> | [`InputPeer`](type/InputPeer) | NOTHING |
| <mark>msg_id</mark> | [`int`](type/int) | NOTHING |
| <mark>action</mark> | [`string`](type/string) | NOTHING |
| <mark>surface</mark> | [`string`](type/string) | NOTHING |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **recommendation_id** | [`flags.0?long`](type/long) | NOTHING |
| **recommendation_rank** | [`flags.1?int`](type/int) | NOTHING |
| **recommendation_role** | [`flags.2?string`](type/string) | NOTHING |
| **kind** | [`flags.3?string`](type/string) | NOTHING |
| **duration_ms** | [`flags.4?int`](type/int) | NOTHING |
| **event_time** | [`flags.5?int`](type/int) | NOTHING |
| **random_id** | [`flags.6?long`](type/long) | NOTHING |

---

## Type

[InputFeedEvent](type/InputFeedEvent)

---

## Example

```php
$inputFeedEvent = $client->inputFeedEvent(
	peer : $client->get_input_peer(peer : '@LiveProtoChat'),
	msg_id : 74,
	action : 'M45enSvAptDhwWH1',
	surface : 'YL4kGHZE50qRIKjr',
	recommendation_id : -3979777775098810648,
	recommendation_rank : 88,
	recommendation_role : 'bR9tdxnrvXZ7Pygk',
	kind : 'Rd0W65ahCO7yksKe',
	duration_ms : 98,
	event_time : 26,
	random_id : -2860370842324098635,
);
```