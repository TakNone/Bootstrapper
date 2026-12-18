# payments.starGiftOnchainOfferTxMessage

**Layer** : 237

```tl
payments.starGiftOnchainOfferTxMessage#889c8615 flags:# destination:string value:long mode:int body:bytes init_state:flags.0?payments.StarGiftOnchainOfferTxInitState = payments.StarGiftOnchainOfferTxMessage;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>destination</mark> | [`string`](type/string) | NOTHING |
| <mark>value</mark> | [`long`](type/long) | NOTHING |
| <mark>mode</mark> | [`int`](type/int) | NOTHING |
| <mark>body</mark> | [`bytes`](type/bytes) | NOTHING |
| **init_state** | [`flags.0?payments.StarGiftOnchainOfferTxInitState`](type/payments.StarGiftOnchainOfferTxInitState) | NOTHING |

---

## Type

[payments.StarGiftOnchainOfferTxMessage](type/payments.StarGiftOnchainOfferTxMessage)

---

## Example

```php
$paymentsStarGiftOnchainOfferTxMessage = $client->payments->starGiftOnchainOfferTxMessage(
	destination : 'qvIzSahNFrBiTucm',
	value : 6764080071678123732,
	mode : 24,
	body : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
	init_state : $client->payments->starGiftOnchainOfferTxInitState(
		code : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
		data : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
	),
);
```