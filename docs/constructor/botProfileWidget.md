# botProfileWidget

**Layer** : 237

```tl
botProfileWidget#7c1a8022 flags:# can_query:flags.0?true background_query:flags.1?true payload:bytes public_data:flags.2?string public_data_hash:flags.2?long chat_data:flags.3?string = BotProfileWidget;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **can_query** | [`flags.0?true`](type/true) | NOTHING |
| **background_query** | [`flags.1?true`](type/true) | NOTHING |
| <mark>payload</mark> | [`bytes`](type/bytes) | NOTHING |
| **public_data** | [`flags.2?string`](type/string) | NOTHING |
| **public_data_hash** | [`flags.2?long`](type/long) | NOTHING |
| **chat_data** | [`flags.3?string`](type/string) | NOTHING |

---

## Type

[BotProfileWidget](type/BotProfileWidget)

---

## Example

```php
$botProfileWidget = $client->botProfileWidget(
	can_query : true,
	background_query : true,
	payload : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
	public_data : 'JgqfaxP7nXekGMRu',
	public_data_hash : 7242481856068985353,
	chat_data : 'iVze5h163wTtDufF',
);
```