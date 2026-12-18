# messageActionInviteToGroupCall

**Description** : *A set of users was invited to a video chat/livestream &raquo;*

**Layer** : 237

```tl
messageActionInviteToGroupCall#502f92f7 call:InputGroupCall users:Vector<long> = MessageAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>call</mark> | [`InputGroupCall`](type/InputGroupCall) | Video chat/livestream to which the users were invited |
| <mark>users</mark> | [`Vector<long>`](type/long) | The invited users |

---

## Type

[MessageAction](type/MessageAction)

---

## Example

```php
$messageAction = $client->messageActionInviteToGroupCall(
	call : $client->inputGroupCall(
		id : 203059773679524007,
		access_hash : 503068370998259605,
	),
	users : array(8244590685715822880),
);
```