# inputAiComposeStyle

**Layer** : 237

```tl
inputAiComposeStyle#a82101f0 flags:# emojify:flags.2?true proofread:flags.3?true tone:flags.0?InputAiComposeTone to_lang:flags.1?string = InputAiComposeStyle;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **emojify** | [`flags.2?true`](type/true) | NOTHING |
| **proofread** | [`flags.3?true`](type/true) | NOTHING |
| **tone** | [`flags.0?InputAiComposeTone`](type/InputAiComposeTone) | NOTHING |
| **to_lang** | [`flags.1?string`](type/string) | NOTHING |

---

## Type

[InputAiComposeStyle](type/InputAiComposeStyle)

---

## Example

```php
$inputAiComposeStyle = $client->inputAiComposeStyle(
	emojify : true,
	proofread : true,
	tone : $client->inputAiComposeToneDefault(
		tone : 'S6qk27nXdcNClzeT',
	),
	to_lang : 'NOoRjFSazhGQPpUB',
);
```