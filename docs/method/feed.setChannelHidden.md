# feed.setChannelHidden

**Layer** : 237

```tl
feed.setChannelHidden#1e9646f1 channel:InputChannel hidden:Bool = Bool;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>channel</mark> | [`InputChannel`](type/InputChannel) | NOTHING |
| <mark>hidden</mark> | [`Bool`](type/Bool) | NOTHING |

---

## Result

[Bool](type/Bool)

---

## Example

```php
$bool = $client->feed->setChannelHidden(
	channel : $client->get_input_channel(channel : '@LiveProto'),
	hidden : false,
);
```