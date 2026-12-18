# updateLangPack

**Description** : *Language pack updated*

**Layer** : 237

```tl
updateLangPack#56022f4d difference:LangPackDifference = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>difference</mark> | [`LangPackDifference`](type/LangPackDifference) | Changed strings |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateLangPack(
	difference : $client->langPackDifference(
		lang_code : 'ILOpnMRXUiGcS9Tb',
		from_version : 13,
		version : 5,
		strings : array(
			$client->langPackString(
				key : '0AKpaYFjVZM5t2yI',
				value : '8B3YXGDWh2UKbrml',
			),
			$client->langPackStringPluralized(
				key : '2PblI03eXOstpwxi',
				zero_value : 'c5mWoOguyxhVnGIE',
				one_value : 'C5kwLxHSvYZgMiEh',
				two_value : 'knxrg8Uj2IcqwPEa',
				few_value : 'noqAxEDQ65sSG8Lw',
				many_value : 'G2boZhnpSzQKLXjy',
				other_value : 'jC6I4fghP1KA3RXY',
			),
			$client->langPackStringDeleted(
				key : '0XxSYLuzI4b6UOnW',
			),
		),
	),
);
```