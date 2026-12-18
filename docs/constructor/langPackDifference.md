# langPackDifference

**Description** : *Changes to the app&#039;s localization pack*

**Layer** : 237

```tl
langPackDifference#f385c1f6 lang_code:string from_version:int version:int strings:Vector<LangPackString> = LangPackDifference;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>lang_code</mark> | [`string`](type/string) | Language code |
| <mark>from_version</mark> | [`int`](type/int) | Previous version number |
| <mark>version</mark> | [`int`](type/int) | New version number |
| <mark>strings</mark> | [`Vector<LangPackString>`](type/LangPackString) | Localized strings |

---

## Type

[LangPackDifference](type/LangPackDifference)

---

## Example

```php
$langPackDifference = $client->langPackDifference(
	lang_code : 'm47BX0VwpLhbqfGa',
	from_version : 82,
	version : 0,
	strings : array(
		$client->langPackString(
			key : 'x4d0fTPWhw2vgtya',
			value : 'sor1IMpHhtDev3UJ',
		),
		$client->langPackStringPluralized(
			key : 'Wgt2TYGFfV7BqxbQ',
			zero_value : 'hVgwqkme8OnlCRLX',
			one_value : 'r81wJoBMEGa5K9NF',
			two_value : 'r9lewXPoODBzVaCg',
			few_value : 'v9xqgTwM8cFIkbVz',
			many_value : 'aXGUV6Yd1uAxmjky',
			other_value : 'tzS6fknIW0cdJNUT',
		),
		$client->langPackStringDeleted(
			key : 'NIJDifxQPZ95sLmt',
		),
	),
);
```