# updateWebBrowserException

**Layer** : 237

```tl
updateWebBrowserException#140502d1 flags:# delete:flags.1?true open_external_browser:flags.0?Bool exception:WebDomainException = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **delete** | [`flags.1?true`](type/true) | NOTHING |
| **open_external_browser** | [`flags.0?Bool`](type/Bool) | NOTHING |
| <mark>exception</mark> | [`WebDomainException`](type/WebDomainException) | NOTHING |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateWebBrowserException(
	delete : true,
	open_external_browser : false,
	exception : $client->webDomainException(
		domain : 'LqtxRanX5CWzTGYd',
		url : 'https://docs.liveproto.dev',
		title : 'OkT3Xg0s8jJfEpyC',
		favicon : -223370774057205886,
	),
);
```