# updatePeerLocated

**Description** : *List of peers near you was updated*

**Layer** : 237

```tl
updatePeerLocated#b4afcfb0 peers:Vector<PeerLocated> = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>peers</mark> | [`Vector<PeerLocated>`](type/PeerLocated) | Geolocated peer list update |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updatePeerLocated(
	peers : array(
		$client->peerLocated(
			peer : $client->peerUser(
				user_id : -9173786376573970111,
			),
			expires : 2,
			distance : 38,
		),
		$client->peerSelfLocated(
			expires : 19,
		),
	),
);
```