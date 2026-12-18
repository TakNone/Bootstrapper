# feed.likePost

**Layer** : 237

```tl
feed.likePost#1b4b627e peer:InputPeer msg_id:int = Bool;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>peer</mark> | [`InputPeer`](type/InputPeer) | NOTHING |
| <mark>msg_id</mark> | [`int`](type/int) | NOTHING |

---

## Result

[Bool](type/Bool)

---

## Example

```php
$bool = $client->feed->likePost(
	peer : $client->get_input_peer(peer : '@LiveProtoChat'),
	msg_id : 94,
);
```