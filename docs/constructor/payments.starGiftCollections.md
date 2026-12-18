# payments.starGiftCollections

**Description** : *Represents a list of star gift collections &raquo;*

**Layer** : 237

```tl
payments.starGiftCollections#8a2932f3 collections:Vector<StarGiftCollection> = payments.StarGiftCollections;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>collections</mark> | [`Vector<StarGiftCollection>`](type/StarGiftCollection) | Star gift collections |

---

## Type

[payments.StarGiftCollections](type/payments.StarGiftCollections)

---

## Example

```php
$paymentsStarGiftCollections = $client->payments->starGiftCollections(
	collections : array(
		$client->starGiftCollection(
			collection_id : 26,
			title : 'zrCKmnxpWdZhkAIa',
			icon : $client->documentEmpty(
				id : 2543843196283014458,
			),
			gifts_count : 91,
			hash : 0,
		),
	),
);
```