# bots.editProfileWidgetChatData

**Layer** : 237

```tl
bots.editProfileWidgetChatData#fcc22359 user_id:InputUser chat_data:string = Bool;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>user_id</mark> | [`InputUser`](type/InputUser) | NOTHING |
| <mark>chat_data</mark> | [`string`](type/string) | NOTHING |

---

## Result

[Bool](type/Bool)

---

## Example

```php
$bool = $client->bots->editProfileWidgetChatData(
	user_id : $client->get_input_user(user : '@TakNone'),
	chat_data : 'Edceh7NGslAJf3C9',
);
```