# payments.starGiftOnchainOfferTx

**Layer** : 237

```tl
payments.starGiftOnchainOfferTx#fe5681cf flags:# offer_id:long offer_address:string expires_at:int message:payments.StarGiftOnchainOfferTxMessage gasless_message:flags.3?payments.StarGiftOnchainOfferTxMessage rent_budget:flags.0?long execution_allowance:flags.0?long forward_amount:flags.1?long fine:flags.2?long = payments.StarGiftOnchainOfferTx;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>offer_id</mark> | [`long`](type/long) | NOTHING |
| <mark>offer_address</mark> | [`string`](type/string) | NOTHING |
| <mark>expires_at</mark> | [`int`](type/int) | NOTHING |
| <mark>message</mark> | [`payments.StarGiftOnchainOfferTxMessage`](type/payments.StarGiftOnchainOfferTxMessage) | NOTHING |
| **gasless_message** | [`flags.3?payments.StarGiftOnchainOfferTxMessage`](type/payments.StarGiftOnchainOfferTxMessage) | NOTHING |
| **rent_budget** | [`flags.0?long`](type/long) | NOTHING |
| **execution_allowance** | [`flags.0?long`](type/long) | NOTHING |
| **forward_amount** | [`flags.1?long`](type/long) | NOTHING |
| **fine** | [`flags.2?long`](type/long) | NOTHING |

---

## Type

[payments.StarGiftOnchainOfferTx](type/payments.StarGiftOnchainOfferTx)

---

## Example

```php
$paymentsStarGiftOnchainOfferTx = $client->payments->starGiftOnchainOfferTx(
	offer_id : 359777078218660651,
	offer_address : 'MZGVkH5oaTwWLYEg',
	expires_at : 98,
	message : $client->payments->starGiftOnchainOfferTxMessage(
		destination : 'DBIi4w9MJ6TsrKWX',
		value : -7076470993747643966,
		mode : 11,
		body : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
		init_state : $client->payments->starGiftOnchainOfferTxInitState(
			code : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			data : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
		),
	),
	gasless_message : $client->payments->starGiftOnchainOfferTxMessage(
		destination : 'EH6NlzjiCcoBXhdM',
		value : 2083974752721535638,
		mode : 8,
		body : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
		init_state : $client->payments->starGiftOnchainOfferTxInitState(
			code : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			data : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
		),
	),
	rent_budget : -7177307907011647575,
	execution_allowance : 1815586418863234883,
	forward_amount : -6981271758830834785,
	fine : -9121977494810404486,
);
```