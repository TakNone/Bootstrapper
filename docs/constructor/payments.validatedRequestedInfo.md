# payments.validatedRequestedInfo

**Description** : *Validated user\-provided info*

**Layer** : 237

```tl
payments.validatedRequestedInfo#d1451883 flags:# id:flags.0?string shipping_options:flags.1?Vector<ShippingOption> = payments.ValidatedRequestedInfo;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **id** | [`flags.0?string`](type/string) | ID |
| **shipping_options** | [`flags.1?Vector<ShippingOption>`](type/ShippingOption) | Shipping options |

---

## Type

[payments.ValidatedRequestedInfo](type/payments.ValidatedRequestedInfo)

---

## Example

```php
$paymentsValidatedRequestedInfo = $client->payments->validatedRequestedInfo(
	id : 'tW1eswqkphzyarIA',
	shipping_options : array(
		$client->shippingOption(
			id : 'yArOSuVLQFf0ICWv',
			title : '1cLgW0VtJyBHPnIm',
			prices : array(
				$client->labeledPrice(
					label : 'mxAvTOtNRFP6bing',
					amount : 1668255516129865800,
				),
			),
		),
	),
);
```