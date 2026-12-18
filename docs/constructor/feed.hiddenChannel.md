# feed.hiddenChannel

**Layer** : 237

```tl
feed.hiddenChannel#b1e5b0c4 peer:Peer hidden_at:int = feed.HiddenChannel;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>peer</mark> | [`Peer`](type/Peer) | NOTHING |
| <mark>hidden_at</mark> | [`int`](type/int) | NOTHING |

---

## Type

[feed.HiddenChannel](type/feed.HiddenChannel)

---

## Example

```php
$feedHiddenChannel = $client->feed->hiddenChannel(
	peer : $client->peerUser(
		user_id : -2209345279764017359,
	),
	hidden_at : 93,
);
```