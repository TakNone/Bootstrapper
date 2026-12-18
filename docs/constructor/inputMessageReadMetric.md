# inputMessageReadMetric

**Description** : *Read metric for a single message exposure, describing how long the message was visible in the chat viewport*

**Layer** : 237

```tl
inputMessageReadMetric#ea8fc40d msg_id:int view_id:long time_in_view_ms:int active_time_in_view_ms:int height_to_viewport_ratio_permille:int seen_range_ratio_permille:int flags:# recommendation_id:flags.0?long recommendation_rank:flags.1?int recommendation_role:flags.2?string surface:flags.3?string event_time:flags.4?int = InputMessageReadMetric;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>msg_id</mark> | [`int`](type/int) | ID of the message |
| <mark>view_id</mark> | [`long`](type/long) | Random non-zero 64-bit ID generated for this exposure |
| <mark>time_in_view_ms</mark> | [`int`](type/int) | Total exposure time in milliseconds of at least one pixel of the message, after the 300 ms entry grace period |
| <mark>active_time_in_view_ms</mark> | [`int`](type/int) | Part of time_in_view_ms accumulated while the user is active |
| <mark>height_to_viewport_ratio_permille</mark> | [`int`](type/int) | round(max_message_height * 1000 / max_viewport_height), may exceed 1000 when the message is taller than the viewport |
| <mark>seen_range_ratio_permille</mark> | [`int`](type/int) | round(max_seen_vertical_range * 1000 / max_message_height), clamped to the 0–1000 range |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **recommendation_id** | [`flags.0?long`](type/long) | NOTHING |
| **recommendation_rank** | [`flags.1?int`](type/int) | NOTHING |
| **recommendation_role** | [`flags.2?string`](type/string) | NOTHING |
| **surface** | [`flags.3?string`](type/string) | NOTHING |
| **event_time** | [`flags.4?int`](type/int) | NOTHING |

---

## Type

[InputMessageReadMetric](type/InputMessageReadMetric)

---

## Example

```php
$inputMessageReadMetric = $client->inputMessageReadMetric(
	msg_id : 58,
	view_id : 313937058522459484,
	time_in_view_ms : 7,
	active_time_in_view_ms : 48,
	height_to_viewport_ratio_permille : 74,
	seen_range_ratio_permille : 23,
	recommendation_id : 2696893498544432218,
	recommendation_rank : 65,
	recommendation_role : 'j1u27ca065mtilf4',
	surface : 'HxZCl6phFJOENbBG',
	event_time : 81,
);
```