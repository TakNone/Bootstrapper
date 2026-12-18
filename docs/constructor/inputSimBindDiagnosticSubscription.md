# inputSimBindDiagnosticSubscription

**Layer** : 237

```tl
inputSimBindDiagnosticSubscription#24ece61c flags:# subscription_id:int slot_index:flags.0?int sim_state:flags.1?int home_mcc_mnc:flags.2?string = InputSimBindDiagnosticSubscription;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>subscription_id</mark> | [`int`](type/int) | NOTHING |
| **slot_index** | [`flags.0?int`](type/int) | NOTHING |
| **sim_state** | [`flags.1?int`](type/int) | NOTHING |
| **home_mcc_mnc** | [`flags.2?string`](type/string) | NOTHING |

---

## Type

[InputSimBindDiagnosticSubscription](type/InputSimBindDiagnosticSubscription)

---

## Example

```php
$inputSimBindDiagnosticSubscription = $client->inputSimBindDiagnosticSubscription(
	subscription_id : 16,
	slot_index : 41,
	sim_state : 75,
	home_mcc_mnc : 'pRvVxTQeWOsYqKhF',
);
```