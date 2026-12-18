# postAddress

**Description** : *Shipping address*

**Layer** : 237

```tl
postAddress#1e8caaeb street_line1:string street_line2:string city:string state:string country_iso2:string post_code:string = PostAddress;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>street_line1</mark> | [`string`](type/string) | First line for the address |
| <mark>street_line2</mark> | [`string`](type/string) | Second line for the address |
| <mark>city</mark> | [`string`](type/string) | City |
| <mark>state</mark> | [`string`](type/string) | State, if applicable (empty otherwise) |
| <mark>country_iso2</mark> | [`string`](type/string) | ISO 3166-1 alpha-2 country code |
| <mark>post_code</mark> | [`string`](type/string) | Address post code |

---

## Type

[PostAddress](type/PostAddress)

---

## Example

```php
$postAddress = $client->postAddress(
	street_line1 : 'AroV5NtjgXlF3pR2',
	street_line2 : 'HLtJq07R3PuvWrz2',
	city : 'MDNo0ly5ebEOxPf4',
	state : 'oxzWtiX8NgRFvDT0',
	country_iso2 : 'BQkF0dpAyqtXi4SI',
	post_code : '83eqnHAEQrvPth5l',
);
```