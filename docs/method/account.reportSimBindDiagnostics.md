# account.reportSimBindDiagnostics

**Layer** : 237

```tl
account.reportSimBindDiagnostics#12573e2 events:Vector<InputSimBindDiagnosticEvent> = Updates;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>events</mark> | [`Vector<InputSimBindDiagnosticEvent>`](type/InputSimBindDiagnosticEvent) | NOTHING |

---

## Result

[Updates](type/Updates)

---

## Example

```php
$updates = $client->account->reportSimBindDiagnostics(
	events : array(
		$client->inputSimBindDiagnosticEvent(
			sim_present : true,
			sim_changed : true,
			event_id : 'FBMdsfLN17KthpAr',
			correlation_id : 'iPEya6nXwZOs7lue',
			trigger : 'teh6qvGOIuPzdFop',
			network : '1c7DAUkHnYe2iFs9',
			client_date : 82,
			subscriptions : array(
				$client->inputSimBindDiagnosticSubscription(
					subscription_id : 3,
					slot_index : 70,
					sim_state : 46,
					home_mcc_mnc : 'cXLVkrK27j1DPxde',
				),
			),
			active_subscription_count : 37,
			background_seconds : 12,
			check_duration_ms : 23,
			reason : 'vYiSnuBl8DAh6QEV',
			ui_event : '9LCbEYZHNRAzn2Gf',
			local_bound_subscription_id : 30,
			code_entry : '5iqTMWoSP43Nd0GF',
			retriever_result : 'usp23noaEZKDWFN4',
			retriever_error : 'l7VpdWmByIt2rYD9',
			cached_state_age_seconds : 52,
			last_server_outcome : 'vrc5Tk0bhtGS4UqE',
			sim : $client->inputSimInfo(
				ambiguous : true,
				subscription_id : 0,
				carrier : 'l4y53UWfcDFun0a7',
				ios_token : 'WLpyt6EVezwPI49G',
			),
		),
	),
);
```