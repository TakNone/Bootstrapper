# payments.sendStarGiftOnchainOffer

**Layer** : 237

```tl
payments.sendStarGiftOnchainOffer#b57d903e slug:string amount:long duration:int random_id:long = payments.StarGiftOnchainOfferTx;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>slug</mark> | [`string`](type/string) | NOTHING |
| <mark>amount</mark> | [`long`](type/long) | NOTHING |
| <mark>duration</mark> | [`int`](type/int) | NOTHING |
| <mark>random_id</mark> | [`long`](type/long) | NOTHING |

---

## Result

[payments.StarGiftOnchainOfferTx](type/payments.StarGiftOnchainOfferTx)

---

## Example

```php
$paymentsStarGiftOnchainOfferTx = $client->payments->sendStarGiftOnchainOffer(
	slug : 'XoktH9IAfxUNrbnh',
	amount : 3834616208131578534,
	duration : 66,
	random_id : 8879572995426803355,
);
```