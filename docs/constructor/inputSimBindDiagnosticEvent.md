# inputSimBindDiagnosticEvent

**Layer** : 237

```tl
inputSimBindDiagnosticEvent#ca57b6f6 flags:# sim_present:flags.11?true sim_changed:flags.12?true event_id:string correlation_id:flags.14?string trigger:string network:string client_date:int subscriptions:flags.0?Vector<InputSimBindDiagnosticSubscription> active_subscription_count:flags.1?int background_seconds:flags.2?int check_duration_ms:flags.3?int reason:flags.4?string ui_event:flags.5?string local_bound_subscription_id:flags.6?int code_entry:flags.7?string retriever_result:flags.8?string retriever_error:flags.15?string cached_state_age_seconds:flags.9?int last_server_outcome:flags.10?string sim:flags.13?InputSimInfo = InputSimBindDiagnosticEvent;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **sim_present** | [`flags.11?true`](type/true) | NOTHING |
| **sim_changed** | [`flags.12?true`](type/true) | NOTHING |
| <mark>event_id</mark> | [`string`](type/string) | NOTHING |
| **correlation_id** | [`flags.14?string`](type/string) | NOTHING |
| <mark>trigger</mark> | [`string`](type/string) | NOTHING |
| <mark>network</mark> | [`string`](type/string) | NOTHING |
| <mark>client_date</mark> | [`int`](type/int) | NOTHING |
| **subscriptions** | [`flags.0?Vector<InputSimBindDiagnosticSubscription>`](type/InputSimBindDiagnosticSubscription) | NOTHING |
| **active_subscription_count** | [`flags.1?int`](type/int) | NOTHING |
| **background_seconds** | [`flags.2?int`](type/int) | NOTHING |
| **check_duration_ms** | [`flags.3?int`](type/int) | NOTHING |
| **reason** | [`flags.4?string`](type/string) | NOTHING |
| **ui_event** | [`flags.5?string`](type/string) | NOTHING |
| **local_bound_subscription_id** | [`flags.6?int`](type/int) | NOTHING |
| **code_entry** | [`flags.7?string`](type/string) | NOTHING |
| **retriever_result** | [`flags.8?string`](type/string) | NOTHING |
| **retriever_error** | [`flags.15?string`](type/string) | NOTHING |
| **cached_state_age_seconds** | [`flags.9?int`](type/int) | NOTHING |
| **last_server_outcome** | [`flags.10?string`](type/string) | NOTHING |
| **sim** | [`flags.13?InputSimInfo`](type/InputSimInfo) | NOTHING |

---

## Type

[InputSimBindDiagnosticEvent](type/InputSimBindDiagnosticEvent)

---

## Example

```php
$inputSimBindDiagnosticEvent = $client->inputSimBindDiagnosticEvent(
	sim_present : true,
	sim_changed : true,
	event_id : 'J5e1OIQ9SzZPEAja',
	correlation_id : 'nlrMQi1bfOGujm2R',
	trigger : 'dzsEGk3NQrXR4oC9',
	network : '4cnwYLValSM2eHjF',
	client_date : 98,
	subscriptions : array(
		$client->inputSimBindDiagnosticSubscription(
			subscription_id : 13,
			slot_index : 79,
			sim_state : 45,
			home_mcc_mnc : '2SJi6z1qm4lf9bsL',
		),
	),
	active_subscription_count : 57,
	background_seconds : 27,
	check_duration_ms : 57,
	reason : 'suL9bAcZaz0kHlto',
	ui_event : 'zvCdGrpYHi3fNk7a',
	local_bound_subscription_id : 21,
	code_entry : 'We79xXkMSqGEo6CU',
	retriever_result : 'EmKiTWBLMIjGdPU2',
	retriever_error : 'nMN8BpzwUPbVFjhE',
	cached_state_age_seconds : 58,
	last_server_outcome : '6TsSBLNjrEG0QVRl',
	sim : $client->inputSimInfo(
		ambiguous : true,
		subscription_id : 31,
		carrier : 'OFnLirwURWeC4jBT',
		ios_token : 'XFfbmJ2pGK0TIkCS',
	),
);
```