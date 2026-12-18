# feed.interestCategory

**Layer** : 237

```tl
feed.interestCategory#6c4666e3 flags:# id:int title:string emoji:flags.0?string emoji_document_id:flags.1?long = feed.InterestCategory;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>id</mark> | [`int`](type/int) | NOTHING |
| <mark>title</mark> | [`string`](type/string) | NOTHING |
| **emoji** | [`flags.0?string`](type/string) | NOTHING |
| **emoji_document_id** | [`flags.1?long`](type/long) | NOTHING |

---

## Type

[feed.InterestCategory](type/feed.InterestCategory)

---

## Example

```php
$feedInterestCategory = $client->feed->interestCategory(
	id : 31,
	title : 'XYjtcskuyRFUbg2C',
	emoji : 'V5es4r6HIoEKCFiP',
	emoji_document_id : 3387733906560614335,
);
```