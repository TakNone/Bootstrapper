# documentAttributeFilename

**Description** : *A simple document with a file name*

**Layer** : 237

```tl
documentAttributeFilename#15590068 file_name:string = DocumentAttribute;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>file_name</mark> | [`string`](type/string) | The file name |

---

## Type

[DocumentAttribute](type/DocumentAttribute)

---

## Example

```php
$documentAttribute = $client->documentAttributeFilename(
	file_name : '7e5tyPxNG6R2ihVF',
);
```