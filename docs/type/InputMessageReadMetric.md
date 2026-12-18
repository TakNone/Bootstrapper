# InputMessageReadMetric

**Description** : *Read metric for a single message exposure, describing how long the message was visible in the chat viewport*

**Layer** : 237

```tl
inputMessageReadMetric#ea8fc40d msg_id:int view_id:long time_in_view_ms:int active_time_in_view_ms:int height_to_viewport_ratio_permille:int seen_range_ratio_permille:int flags:# recommendation_id:flags.0?long recommendation_rank:flags.1?int recommendation_role:flags.2?string surface:flags.3?string event_time:flags.4?int = InputMessageReadMetric;
```

---

## Constructors

| Constructor | Description |
| :---: | :--- |
| [**inputMessageReadMetric**](constructor/inputMessageReadMetric) | Read metric for a single message exposure, describing how long the message was visible in the chat viewport |