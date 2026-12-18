# payments.starGiftOnchainFixedSalePayload

**Layer** : 237

```tl
payments.starGiftOnchainFixedSalePayload#82f9c2b7 flags:# sale_address:string messages:Vector<payments.StarGiftOnchainOfferTxMessage> gasless_messages:flags.0?Vector<payments.StarGiftOnchainOfferTxMessage> = payments.StarGiftOnchainSalePayload;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>sale_address</mark> | [`string`](type/string) | NOTHING |
| <mark>messages</mark> | [`Vector<payments.StarGiftOnchainOfferTxMessage>`](type/payments.StarGiftOnchainOfferTxMessage) | NOTHING |
| **gasless_messages** | [`flags.0?Vector<payments.StarGiftOnchainOfferTxMessage>`](type/payments.StarGiftOnchainOfferTxMessage) | NOTHING |

---

## Type

[payments.StarGiftOnchainSalePayload](type/payments.StarGiftOnchainSalePayload)

---

## Example

```php
$paymentsStarGiftOnchainSalePayload = $client->payments->starGiftOnchainFixedSalePayload(
	sale_address : '6tFj8wD54SJTM2kW',
	messages : array(
		$client->payments->starGiftOnchainOfferTxMessage(
			destination : 'Vk1aKI2CBqfJbT6z',
			value : -2942957808609288030,
			mode : 50,
			body : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			init_state : $client->payments->starGiftOnchainOfferTxInitState(
				code : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				data : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
		),
	),
	gasless_messages : array(
		$client->payments->starGiftOnchainOfferTxMessage(
			destination : '0ISbV2NUufBKewGE',
			value : 6093606338968995404,
			mode : 88,
			body : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			init_state : $client->payments->starGiftOnchainOfferTxInitState(
				code : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				data : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
		),
	),
);
```