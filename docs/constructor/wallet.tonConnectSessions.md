# wallet.tonConnectSessions

**Layer** : 237

```tl
wallet.tonConnectSessions#e1f6896 sessions:Vector<TonConnectSession> = wallet.TonConnectSessions;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>sessions</mark> | [`Vector<TonConnectSession>`](type/TonConnectSession) | NOTHING |

---

## Type

[wallet.TonConnectSessions](type/wallet.TonConnectSessions)

---

## Example

```php
$walletTonConnectSessions = $client->wallet->tonConnectSessions(
	sessions : array(
		$client->tonConnectSession(
			pending : true,
			closing : true,
			closed : true,
			id : 9158222384119703654,
			dapp_client_id : 'k1s5RrhlByZtSH9P',
			client_id : 'BRTWUweE8IklrnPm',
			nonce : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			manifest : $client->tonConnectManifest(
				url : 'https://docs.liveproto.dev',
				name : 'wmZFpP2cTJDb5kI6',
				icon : $client->webDocument(
					url : 'https://docs.liveproto.dev',
					access_hash : -4148210068365036985,
					size : 18,
					mime_type : 'sT29uOiJ7pDLhtXe',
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
			manifest_error : 71,
			date : 29,
		),
	),
);
```