# channels.editChannelNews

**Layer** : 237

```tl
channels.editChannelNews#d704f985 channel:InputChannel news:Bool = Updates;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>channel</mark> | [`InputChannel`](type/InputChannel) | NOTHING |
| <mark>news</mark> | [`Bool`](type/Bool) | NOTHING |

---

## Result

[Updates](type/Updates)

---

## Example

```php
$updates = $client->channels->editChannelNews(
	channel : $client->get_input_channel(channel : '@LiveProto'),
	news : false,
);
```