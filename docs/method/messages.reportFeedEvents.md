# messages.reportFeedEvents

**Layer** : 237

```tl
messages.reportFeedEvents#e4a2d5d0 events:Vector<InputFeedEvent> = Bool;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>events</mark> | [`Vector<InputFeedEvent>`](type/InputFeedEvent) | NOTHING |

---

## Result

[Bool](type/Bool)

---

## Example

```php
$bool = $client->messages->reportFeedEvents(
	events : array(
		$client->inputFeedEvent(
			peer : $client->get_input_peer(peer : '@LiveProtoChat'),
			msg_id : 18,
			action : 'euDtNPXpEhAKcoUG',
			surface : 'FP1qeALiIl40yHg5',
			recommendation_id : -6373470348187387465,
			recommendation_rank : 81,
			recommendation_role : 'PQKUwsivZmF1jx0N',
			kind : 'qbi9moS5EIXMTUDh',
			duration_ms : 62,
			event_time : 10,
			random_id : 7047023833333191180,
		),
	),
);
```