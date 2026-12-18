# bots.getProfileWidgetPublicData

**Layer** : 237

```tl
bots.getProfileWidgetPublicData#72a0d773 bot:InputUser hash:long = messages.WidgetPublicData;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>bot</mark> | [`InputUser`](type/InputUser) | NOTHING |
| <mark>hash</mark> | [`long`](type/long) | NOTHING |

---

## Result

[messages.WidgetPublicData](type/messages.WidgetPublicData)

---

## Example

```php
$messagesWidgetPublicData = $client->bots->getProfileWidgetPublicData(
	bot : $client->get_input_user(user : '@TakNone'),
	hash : 0,
);
```