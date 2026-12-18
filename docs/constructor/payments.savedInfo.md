# payments.savedInfo

**Description** : *Saved server\-side order information*

**Layer** : 237

```tl
payments.savedInfo#fb8fe43c flags:# has_saved_credentials:flags.1?true saved_info:flags.0?PaymentRequestedInfo = payments.SavedInfo;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **has_saved_credentials** | [`flags.1?true`](type/true) | Whether the user has some saved payment credentials |
| **saved_info** | [`flags.0?PaymentRequestedInfo`](type/PaymentRequestedInfo) | Saved server-side order information |

---

## Type

[payments.SavedInfo](type/payments.SavedInfo)

---

## Example

```php
$paymentsSavedInfo = $client->payments->savedInfo(
	has_saved_credentials : true,
	saved_info : $client->paymentRequestedInfo(
		name : '47TEVJqdXWFL2ymz',
		phone : '+1234567890',
		email : 'reply@liveproto.dev',
		shipping_address : $client->postAddress(
			street_line1 : 'GDQbcUonFR3OJIvB',
			street_line2 : 'gplqo8OuSAM9f0RH',
			city : 'M6jyhOCUF5lgmXDP',
			state : 'xbgF5dMtOa6IeYi0',
			country_iso2 : 'TNM6XnuOfKgymCe2',
			post_code : 'U3ryNoDKT4ESXpPu',
		),
	),
);
```