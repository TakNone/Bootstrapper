# payments.acceptStarGiftOnchainOffer

**Layer** : 237

```tl
payments.acceptStarGiftOnchainOffer#fbba9ede offer_msg_id:int = payments.StarGiftOnchainOfferTx;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>offer_msg_id</mark> | [`int`](type/int) | NOTHING |

---

## Result

[payments.StarGiftOnchainOfferTx](type/payments.StarGiftOnchainOfferTx)

---

## Example

```php
$paymentsStarGiftOnchainOfferTx = $client->payments->acceptStarGiftOnchainOffer(
	offer_msg_id : 23,
);
```