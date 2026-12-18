# inputRichFilePhoto

**Layer** : 237

```tl
inputRichFilePhoto#9b00622b id:string photo:InputPhoto = InputRichFile;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>id</mark> | [`string`](type/string) | NOTHING |
| <mark>photo</mark> | [`InputPhoto`](type/InputPhoto) | NOTHING |

---

## Type

[InputRichFile](type/InputRichFile)

---

## Example

```php
$inputRichFile = $client->inputRichFilePhoto(
	id : 'sp98HkrjAyLbWq4V',
	photo : $client->inputPhotoEmpty(),
);
```