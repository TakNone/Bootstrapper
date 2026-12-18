# payments.declineStarGiftOnchainOffer

**Layer** : 237

```tl
payments.declineStarGiftOnchainOffer#5a1186a6 offer_msg_id:int = Updates;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>offer_msg_id</mark> | [`int`](type/int) | NOTHING |

---

## Result

[Updates](type/Updates)

---

## Example

```php
$updates = $client->payments->declineStarGiftOnchainOffer(
	offer_msg_id : 52,
);
```