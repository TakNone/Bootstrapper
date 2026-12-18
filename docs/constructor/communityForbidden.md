# communityForbidden

**Layer** : 237

```tl
communityForbidden#fd3cdab8 flags:# id:long access_hash:flags.13?long title:string = Chat;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>id</mark> | [`long`](type/long) | NOTHING |
| **access_hash** | [`flags.13?long`](type/long) | NOTHING |
| <mark>title</mark> | [`string`](type/string) | NOTHING |

---

## Type

[Chat](type/Chat)

---

## Example

```php
$chat = $client->communityForbidden(
	id : 1999762059626667976,
	access_hash : 4344050731365750927,
	title : 'V9lyEeBCrjLG7KMa',
);
```