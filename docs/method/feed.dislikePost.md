# feed.dislikePost

**Layer** : 237

```tl
feed.dislikePost#4d70175c peer:InputPeer msg_id:int = Bool;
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
$bool = $client->feed->dislikePost(
	peer : $client->get_input_peer(peer : '@LiveProtoChat'),
	msg_id : 67,
);
```