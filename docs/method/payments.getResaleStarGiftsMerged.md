# payments.getResaleStarGiftsMerged

**Layer** : 237

```tl
payments.getResaleStarGiftsMerged#6d2df2ad flags:# sort_by_price:flags.1?true sort_by_num:flags.2?true sort_desc:flags.4?true stars_only:flags.5?true ton_only:flags.6?true attributes_hash:flags.0?long gift_ids:Vector<long> attributes:flags.3?Vector<StarGiftAttributeId> query:flags.7?string offset:string limit:int = payments.ResaleStarGifts;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **sort_by_price** | [`flags.1?true`](type/true) | NOTHING |
| **sort_by_num** | [`flags.2?true`](type/true) | NOTHING |
| **sort_desc** | [`flags.4?true`](type/true) | NOTHING |
| **stars_only** | [`flags.5?true`](type/true) | NOTHING |
| **ton_only** | [`flags.6?true`](type/true) | NOTHING |
| **attributes_hash** | [`flags.0?long`](type/long) | NOTHING |
| <mark>gift_ids</mark> | [`Vector<long>`](type/long) | NOTHING |
| **attributes** | [`flags.3?Vector<StarGiftAttributeId>`](type/StarGiftAttributeId) | NOTHING |
| **query** | [`flags.7?string`](type/string) | NOTHING |
| <mark>offset</mark> | [`string`](type/string) | NOTHING |
| <mark>limit</mark> | [`int`](type/int) | NOTHING |

---

## Result

[payments.ResaleStarGifts](type/payments.ResaleStarGifts)

---

## Example

```php
$paymentsResaleStarGifts = $client->payments->getResaleStarGiftsMerged(
	sort_by_price : true,
	sort_by_num : true,
	sort_desc : true,
	stars_only : true,
	ton_only : true,
	attributes_hash : -1982840042082995039,
	gift_ids : array(550868780727661242),
	attributes : array(
		$client->starGiftAttributeIdModel(
			document_id : 6233744457883820988,
		),
		$client->starGiftAttributeIdPattern(
			document_id : 1312618065757996893,
		),
		$client->starGiftAttributeIdBackdrop(
			backdrop_id : 44,
		),
	),
	query : '7eVz1oZtnpFYQNP6',
	offset : 'tIzsfK9UlRj1od8G',
	limit : 52,
);
```