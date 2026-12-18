# wallet.tonConnectPending

**Layer** : 237

```tl
wallet.tonConnectPending#85c0f124 session:TonConnectSession requests:Vector<TonConnectRequest> = wallet.TonConnectPending;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>session</mark> | [`TonConnectSession`](type/TonConnectSession) | NOTHING |
| <mark>requests</mark> | [`Vector<TonConnectRequest>`](type/TonConnectRequest) | NOTHING |

---

## Type

[wallet.TonConnectPending](type/wallet.TonConnectPending)

---

## Example

```php
$walletTonConnectPending = $client->wallet->tonConnectPending(
	session : $client->tonConnectSession(
		pending : true,
		closing : true,
		closed : true,
		id : 2702876950553264408,
		dapp_client_id : 'qwPOv41auA5i27kX',
		client_id : 'VNqwHj0gkX2RhLQv',
		nonce : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
		manifest : $client->tonConnectManifest(
			url : 'https://docs.liveproto.dev',
			name : 'Lk4tZxhG01A7MW85',
			icon : $client->webDocument(
				url : 'https://docs.liveproto.dev',
				access_hash : 6339538743435180198,
				size : 87,
				mime_type : 'YQvLVZ4Rw93OuWpr',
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
		manifest_error : 99,
		date : 25,
	),
	requests : array(
		$client->tonConnectRequest(
			session_id : 2567668878959307710,
			msg_id : 48,
			body : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			expires : 61,
			topic : 'tWnEJIAuYjo3wNqc',
			trace_id : 'N3HXY9bIJOFxdWre',
		),
	),
);
```