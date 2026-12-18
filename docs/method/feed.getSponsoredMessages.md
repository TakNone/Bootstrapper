# feed.getSponsoredMessages

**Layer** : 237

```tl
feed.getSponsoredMessages#87af16d4 flags:# for_you:flags.0?true = messages.SponsoredMessages;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **for_you** | [`flags.0?true`](type/true) | NOTHING |

---

## Result

[messages.SponsoredMessages](type/messages.SponsoredMessages)

---

## Example

```php
$messagesSponsoredMessages = $client->feed->getSponsoredMessages(
	for_you : true,
);
```