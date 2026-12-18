# inputWalletCardSticker

**Layer** : 237

```tl
inputWalletCardSticker#57df45a7 coordinates:MediaAreaCoordinates nft_address:string = InputWalletCardSticker;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>coordinates</mark> | [`MediaAreaCoordinates`](type/MediaAreaCoordinates) | NOTHING |
| <mark>nft_address</mark> | [`string`](type/string) | NOTHING |

---

## Type

[InputWalletCardSticker](type/InputWalletCardSticker)

---

## Example

```php
$inputWalletCardSticker = $client->inputWalletCardSticker(
	coordinates : $client->mediaAreaCoordinates(
		x : 643399.0869140625,
		y : -1598475.970703125,
		w : 652112.7099609375,
		h : 1039903.052734375,
		rotation : -54220.8994140625,
		radius : 166606.4609375,
	),
	nft_address : 'vToE0GFXbtKuRm6h',
);
```