# messages.inviteUsersToBot

**Layer** : 237

```tl
messages.inviteUsersToBot#1db7effb bot:InputUser users:Vector<InputUser> = Bool;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>bot</mark> | [`InputUser`](type/InputUser) | NOTHING |
| <mark>users</mark> | [`Vector<InputUser>`](type/InputUser) | NOTHING |

---

## Result

[Bool](type/Bool)

---

## Example

```php
$bool = $client->messages->inviteUsersToBot(
	bot : $client->get_input_user(user : '@TakNone'),
	users : array($client->get_input_user(user : '@TakNone')),
);
```