# toncenter.apiResponse

**Layer** : 237

```tl
toncenter.apiResponse#ac8dfe19 response:DataJSON = toncenter.ApiResponse;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>response</mark> | [`DataJSON`](type/DataJSON) | NOTHING |

---

## Type

[toncenter.ApiResponse](type/toncenter.ApiResponse)

---

## Example

```php
$toncenterApiResponse = $client->toncenter->apiResponse(
	response : $client->dataJSON(
		data : 'QfrqYJwl7zxFBEZg',
	),
);
```