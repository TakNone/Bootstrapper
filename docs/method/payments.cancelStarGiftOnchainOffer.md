# payments.cancelStarGiftOnchainOffer

**Layer** : 237

```tl
payments.cancelStarGiftOnchainOffer#1c12babc offer_msg_id:int = payments.StarGiftOnchainOfferTx;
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
$paymentsStarGiftOnchainOfferTx = $client->payments->cancelStarGiftOnchainOffer(
	offer_msg_id : 14,
);
```