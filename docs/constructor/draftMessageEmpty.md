# draftMessageEmpty

**Description** : *Empty draft*

**Layer** : 237

```tl
draftMessageEmpty#22c44bc8 flags:# date:flags.0?int ai_style:flags.1?InputAiComposeStyle = DraftMessage;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **date** | [`flags.0?int`](type/int) | When was the draft last updated |
| **ai_style** | [`flags.1?InputAiComposeStyle`](type/InputAiComposeStyle) | NOTHING |

---

## Type

[DraftMessage](type/DraftMessage)

---

## Example

```php
$draftMessage = $client->draftMessageEmpty(
	date : 39,
	ai_style : $client->inputAiComposeStyle(
		emojify : true,
		proofread : true,
		tone : $client->inputAiComposeToneDefault(
			tone : 'bzEjHkPMD1V2FUdA',
		),
		to_lang : 'Hp7M2PQKn1U6C4ej',
	),
);
```