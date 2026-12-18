# updateWalletTonConnectSession

**Layer** : 237

```tl
updateWalletTonConnectSession#50a38e0e session:TonConnectSession = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>session</mark> | [`TonConnectSession`](type/TonConnectSession) | NOTHING |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateWalletTonConnectSession(
	session : $client->tonConnectSession(
		pending : true,
		closing : true,
		closed : true,
		id : -9157721535566524251,
		dapp_client_id : 'PwW82aHUuzd9ob0t',
		client_id : '9SiMBXdKOpfHNzvg',
		nonce : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
		manifest : $client->tonConnectManifest(
			url : 'https://docs.liveproto.dev',
			name : 'Y8WtzxfFbPGUm1eV',
			icon : $client->webDocument(
				url : 'https://docs.liveproto.dev',
				access_hash : 3291872091956270619,
				size : 69,
				mime_type : 'dOxFWuAhyrGTSUBl',
				attributes : array(
					$client->documentAttributeImageSize(...),
					$client->documentAttributeAnimated(...),
					$client->documentAttributeSticker(...),
					$client->documentAttributeVideo(...),
					$client->documentAttributeAudio(...),
					$client->documentAttributeFilename(...),
					$client->documentAttributeHasStickers(...),
					$client->documentAttributeCustomEmoji(...),
				),
			),
		),
		manifest_error : 3,
		date : 67,
	),
);
```