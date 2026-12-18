# updateBotProfileWidget

**Layer** : 237

```tl
updateBotProfileWidget#8ecbfbed flags:# bot_id:long widget:flags.0?BotProfileWidget = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>bot_id</mark> | [`long`](type/long) | NOTHING |
| **widget** | [`flags.0?BotProfileWidget`](type/BotProfileWidget) | NOTHING |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateBotProfileWidget(
	bot_id : 4138520988970212806,
	widget : $client->botProfileWidget(
		can_query : true,
		background_query : true,
		payload : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
		public_data : 'LjBxvfAgIzDRKTPk',
		public_data_hash : 6083715112662473496,
		chat_data : 'KGIwDWO0XoBJEYtd',
	),
);
```