# payments.updateStarGiftOnchainPrice

**Layer** : 237

```tl
payments.updateStarGiftOnchainPrice#c240e3cf slug:string amount:long = payments.StarGiftOnchainSalePayload;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>slug</mark> | [`string`](type/string) | NOTHING |
| <mark>amount</mark> | [`long`](type/long) | NOTHING |

---

## Result

[payments.StarGiftOnchainSalePayload](type/payments.StarGiftOnchainSalePayload)

---

## Example

```php
$paymentsStarGiftOnchainSalePayload = $client->payments->updateStarGiftOnchainPrice(
	slug : 'YsX2fLwy8Hqo6QlR',
	amount : 4650031626779625105,
);
```