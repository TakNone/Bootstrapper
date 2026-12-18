# help.saveAppLog

**Description** : *Saves logs of application on the server*

**Layer** : 237

```tl
help.saveAppLog#6f02f748 events:Vector<InputAppEvent> = Bool;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>events</mark> | [`Vector<InputAppEvent>`](type/InputAppEvent) | List of input events |

---

## Result

[Bool](type/Bool)

---

## Example

```php
$bool = $client->help->saveAppLog(
	events : array(
		$client->inputAppEvent(
			time : -800609.7548828125,
			type : '6NdQyXuERWpk3UPK',
			peer : 7301595989792274792,
			data : $client->jsonNull(),
		),
	),
);
```