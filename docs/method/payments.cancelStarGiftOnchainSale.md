# payments.cancelStarGiftOnchainSale

**Layer** : 237

```tl
payments.cancelStarGiftOnchainSale#a24f493a slug:string = payments.StarGiftOnchainSalePayload;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>slug</mark> | [`string`](type/string) | NOTHING |

---

## Result

[payments.StarGiftOnchainSalePayload](type/payments.StarGiftOnchainSalePayload)

---

## Example

```php
$paymentsStarGiftOnchainSalePayload = $client->payments->cancelStarGiftOnchainSale(
	slug : 'KYob0jn6Z9vHIEga',
);
```