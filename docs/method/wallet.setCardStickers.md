# wallet.setCardStickers

**Layer** : 237

```tl
wallet.setCardStickers#68509ac flags:# stickers:Vector<InputWalletCardSticker> bg_nft_address:flags.0?string = wallet.Card;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>stickers</mark> | [`Vector<InputWalletCardSticker>`](type/InputWalletCardSticker) | NOTHING |
| **bg_nft_address** | [`flags.0?string`](type/string) | NOTHING |

---

## Result

[wallet.Card](type/wallet.Card)

---

## Example

```php
$walletCard = $client->wallet->setCardStickers(
	stickers : array(
		$client->inputWalletCardSticker(
			coordinates : $client->mediaAreaCoordinates(
				x : -1370729.5966796875,
				y : -915195.34765625,
				w : 132533.919921875,
				h : 365122.7041015625,
				rotation : 629550.361328125,
				radius : 1541053.623046875,
			),
			nft_address : 'Jmi03OfunVh7MrXg',
		),
	),
	bg_nft_address : 'BI5o8irejQxCYltG',
);
```