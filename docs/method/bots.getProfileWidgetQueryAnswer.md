# bots.getProfileWidgetQueryAnswer

**Layer** : 237

```tl
bots.getProfileWidgetQueryAnswer#85748074 bot:InputUser query_type:WidgetQueryType data:bytes = messages.BotWidgetQueryAnswer;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>bot</mark> | [`InputUser`](type/InputUser) | NOTHING |
| <mark>query_type</mark> | [`WidgetQueryType`](type/WidgetQueryType) | NOTHING |
| <mark>data</mark> | [`bytes`](type/bytes) | NOTHING |

---

## Result

[messages.BotWidgetQueryAnswer](type/messages.BotWidgetQueryAnswer)

---

## Example

```php
$messagesBotWidgetQueryAnswer = $client->bots->getProfileWidgetQueryAnswer(
	bot : $client->get_input_user(user : '@TakNone'),
	query_type : $client->widgetQueryTypeData(
		with_wallet : true,
	),
	data : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
);
```