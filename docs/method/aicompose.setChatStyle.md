# aicompose.setChatStyle

**Layer** : 237

```tl
aicompose.setChatStyle#5d9939c0 flags:# peer:InputPeer style:flags.0?InputAiComposeStyle = Bool;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>peer</mark> | [`InputPeer`](type/InputPeer) | NOTHING |
| **style** | [`flags.0?InputAiComposeStyle`](type/InputAiComposeStyle) | NOTHING |

---

## Result

[Bool](type/Bool)

---

## Example

```php
$bool = $client->aicompose->setChatStyle(
	peer : $client->get_input_peer(peer : '@LiveProtoChat'),
	style : $client->inputAiComposeStyle(
		emojify : true,
		proofread : true,
		tone : $client->inputAiComposeToneDefault(
			tone : 'A09w4hUluVgkFDsC',
		),
		to_lang : 'CPfa2GilmnEuvQxj',
	),
);
```