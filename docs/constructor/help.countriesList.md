# help.countriesList

**Description** : *Name, ISO code, localized name and phone codes/patterns of all available countries*

**Layer** : 237

```tl
help.countriesList#87d0759e countries:Vector<help.Country> hash:int = help.CountriesList;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>countries</mark> | [`Vector<help.Country>`](type/help.Country) | Name, ISO code, localized name and phone codes/patterns of all available countries |
| <mark>hash</mark> | [`int`](type/int) | Hash used for caching, for more info click here |

---

## Type

[help.CountriesList](type/help.CountriesList)

---

## Example

```php
$helpCountriesList = $client->help->countriesList(
	countries : array(
		$client->help->country(
			hidden : true,
			iso2 : 'vBU7EX8M5WVuDpAn',
			default_name : 'BE2XNPcLZw9V3uq4',
			name : '5U2EZunYyxelSVP0',
			country_codes : array(
				$client->help->countryCode(
					country_code : 'hwDoVblTBSOnHA3y',
					prefixes : array('JdbHDp9oRqUhtjvO'),
					patterns : array('Iq0xBL5asfdioXp1'),
				),
			),
		),
	),
	hash : 0,
);
```