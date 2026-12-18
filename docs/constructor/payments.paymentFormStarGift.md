# payments.paymentFormStarGift

**Description** : *Represents a payment form for a gift, see here &raquo; for more info*

**Layer** : 237

```tl
payments.paymentFormStarGift#b425cfe1 form_id:long invoice:Invoice = payments.PaymentForm;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>form_id</mark> | [`long`](type/long) | Form ID |
| <mark>invoice</mark> | [`Invoice`](type/Invoice) | Invoice |

---

## Type

[payments.PaymentForm](type/payments.PaymentForm)

---

## Example

```php
$paymentsPaymentForm = $client->payments->paymentFormStarGift(
	form_id : 1834995527658307788,
	invoice : $client->invoice(
		test : true,
		name_requested : true,
		phone_requested : true,
		email_requested : true,
		shipping_address_requested : true,
		flexible : true,
		phone_to_provider : true,
		email_to_provider : true,
		recurring : true,
		currency : 'jaVPGkNxHIbfKR74',
		prices : array(
			$client->labeledPrice(
				label : 'VfTneZoUqwx5EPyd',
				amount : 1211687171394512757,
			),
		),
		max_tip_amount : -8428525163165521151,
		suggested_tip_amounts : array(2970069607995851255),
		terms_url : 'https://docs.liveproto.dev',
		subscription_period : 60,
	),
);
```