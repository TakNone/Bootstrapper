# shippingOption

**Description** : *Shipping option*

**Layer** : 237

```tl
shippingOption#b6213cdf id:string title:string prices:Vector<LabeledPrice> = ShippingOption;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>id</mark> | [`string`](type/string) | Option ID |
| <mark>title</mark> | [`string`](type/string) | Title |
| <mark>prices</mark> | [`Vector<LabeledPrice>`](type/LabeledPrice) | List of price portions |

---

## Type

[ShippingOption](type/ShippingOption)

---

## Example

```php
$shippingOption = $client->shippingOption(
	id : 'GV61YWLRzw29xHoM',
	title : 'AmWerg0F5kRpVBJs',
	prices : array(
		$client->labeledPrice(
			label : '4VzsXHqbiIad67l3',
			amount : -5699192680877152133,
		),
	),
);
```