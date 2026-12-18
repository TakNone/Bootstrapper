# webDomainException

**Layer** : 237

```tl
webDomainException#933ca597 flags:# domain:string url:string title:string favicon:flags.0?long = WebDomainException;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>domain</mark> | [`string`](type/string) | NOTHING |
| <mark>url</mark> | [`string`](type/string) | NOTHING |
| <mark>title</mark> | [`string`](type/string) | NOTHING |
| **favicon** | [`flags.0?long`](type/long) | NOTHING |

---

## Type

[WebDomainException](type/WebDomainException)

---

## Example

```php
$webDomainException = $client->webDomainException(
	domain : 'xv6ByzgkAtjerQNo',
	url : 'https://docs.liveproto.dev',
	title : 'xd53lNZLDhtGo14E',
	favicon : -4496460809145961625,
);
```