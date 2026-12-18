# bots.setBotSettings

**Layer** : 237

```tl
bots.setBotSettings#7cc0c0ca flags:# bot:flags.0?InputUser inline_mode:flags.1?Bool inline_placeholder:flags.2?string inline_geo:flags.3?Bool inline_feedback:flags.4?int nochats:flags.5?Bool chat_history:flags.6?Bool business:flags.7?Bool can_manage_bots:flags.8?Bool guestchat:flags.9?Bool guard:flags.10?Bool forum_view:flags.11?Bool forum_can_manage_topics:flags.12?Bool forum_sidebar:flags.13?Bool bot_to_bot_communication_mode:flags.14?Bool callback_mode:flags.15?string = User;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **bot** | [`flags.0?InputUser`](type/InputUser) | NOTHING |
| **inline_mode** | [`flags.1?Bool`](type/Bool) | NOTHING |
| **inline_placeholder** | [`flags.2?string`](type/string) | NOTHING |
| **inline_geo** | [`flags.3?Bool`](type/Bool) | NOTHING |
| **inline_feedback** | [`flags.4?int`](type/int) | NOTHING |
| **nochats** | [`flags.5?Bool`](type/Bool) | NOTHING |
| **chat_history** | [`flags.6?Bool`](type/Bool) | NOTHING |
| **business** | [`flags.7?Bool`](type/Bool) | NOTHING |
| **can_manage_bots** | [`flags.8?Bool`](type/Bool) | NOTHING |
| **guestchat** | [`flags.9?Bool`](type/Bool) | NOTHING |
| **guard** | [`flags.10?Bool`](type/Bool) | NOTHING |
| **forum_view** | [`flags.11?Bool`](type/Bool) | NOTHING |
| **forum_can_manage_topics** | [`flags.12?Bool`](type/Bool) | NOTHING |
| **forum_sidebar** | [`flags.13?Bool`](type/Bool) | NOTHING |
| **bot_to_bot_communication_mode** | [`flags.14?Bool`](type/Bool) | NOTHING |
| **callback_mode** | [`flags.15?string`](type/string) | NOTHING |

---

## Result

[User](type/User)

---

## Example

```php
$user = $client->bots->setBotSettings(
	bot : $client->get_input_user(user : '@TakNone'),
	inline_mode : false,
	inline_placeholder : 'F2iDEwseS1fdKotM',
	inline_geo : false,
	inline_feedback : 78,
	nochats : true,
	chat_history : false,
	business : false,
	can_manage_bots : false,
	guestchat : true,
	guard : false,
	forum_view : true,
	forum_can_manage_topics : false,
	forum_sidebar : false,
	bot_to_bot_communication_mode : false,
	callback_mode : 'hv6zWKUV1sTG8jfd',
);
```