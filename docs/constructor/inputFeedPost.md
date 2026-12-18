# inputFeedPost

**Layer** : 237

```tl
inputFeedPost#86083459 peer:InputPeer msg_id:int = InputFeedPost;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>peer</mark> | [`InputPeer`](type/InputPeer) | NOTHING |
| <mark>msg_id</mark> | [`int`](type/int) | NOTHING |

---

## Type

[InputFeedPost](type/InputFeedPost)

---

## Example

```php
$inputFeedPost = $client->inputFeedPost(
	peer : $client->get_input_peer(peer : '@LiveProtoChat'),
	msg_id : 46,
);
```