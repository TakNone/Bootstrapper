# inputBotInlineMessageMediaInvoice

**Description** : *An invoice*

**Layer** : 237

```tl
inputBotInlineMessageMediaInvoice#d7e78225 flags:# title:string description:string photo:flags.0?InputWebDocument invoice:Invoice payload:bytes provider:string provider_data:DataJSON reply_markup:flags.2?ReplyMarkup = InputBotInlineMessage;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>title</mark> | [`string`](type/string) | Product name, 1-32 characters |
| <mark>description</mark> | [`string`](type/string) | Product description, 1-255 characters |
| **photo** | [`flags.0?InputWebDocument`](type/InputWebDocument) | Invoice photo |
| <mark>invoice</mark> | [`Invoice`](type/Invoice) | The invoice |
| <mark>payload</mark> | [`bytes`](type/bytes) | Bot-defined invoice payload, 1-128 bytes. This will not be displayed to the user, use for your internal processes |
| <mark>provider</mark> | [`string`](type/string) | Payments provider token, obtained via Botfather |
| <mark>provider_data</mark> | [`DataJSON`](type/DataJSON) | A JSON-serialized object for data about the invoice, which will be shared with the payment provider. A detailed description of the required fields should be provided by the payment provider |
| **reply_markup** | [`flags.2?ReplyMarkup`](type/ReplyMarkup) | Inline keyboard |

---

## Type

[InputBotInlineMessage](type/InputBotInlineMessage)

---

## Example

```php
$inputBotInlineMessage = $client->inputBotInlineMessageMediaInvoice(
	title : 'nZPwrU9FspBz3f0h',
	description : 'fWDlwQCbSFdHx31j',
	photo : $client->inputWebDocument(
		url : 'https://docs.liveproto.dev',
		size : 98,
		mime_type : 'ZH9GAzyS7eD0s64Y',
		attributes : array(
			$client->documentAttributeImageSize(
				w : 66,
				h : 30,
			),
			$client->documentAttributeAnimated(),
			$client->documentAttributeSticker(
				mask : true,
				alt : 'Xgrx7ln1uk62i9zZ',
				stickerset : $client->inputStickerSetEmpty(),
				mask_coords : $client->maskCoords(
					n : 91,
					x : 1660689.517578125,
					y : 611306.671875,
					zoom : 452729.5869140625,
				),
			),
			$client->documentAttributeVideo(
				round_message : true,
				supports_streaming : true,
				nosound : true,
				duration : -1499387.1826171875,
				w : 79,
				h : 33,
				preload_prefix_size : 0,
				video_start_ts : -207229.314453125,
				video_codec : 'v2c0MtUoygeu9rVB',
			),
			$client->documentAttributeAudio(
				voice : true,
				duration : 35,
				title : 'MNhcrk5iZ6Ffs1Bb',
				performer : 'MJsetuE94hv6jIao',
				waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->documentAttributeFilename(
				file_name : 'lHNZPiEGJ6R4gxQF',
			),
			$client->documentAttributeHasStickers(),
			$client->documentAttributeCustomEmoji(
				free : true,
				text_color : true,
				alt : 'IBPChuvNTrkA08zn',
				stickerset : $client->inputStickerSetEmpty(),
			),
		),
	),
	invoice : $client->invoice(
		test : true,
		name_requested : true,
		phone_requested : true,
		email_requested : true,
		shipping_address_requested : true,
		flexible : true,
		phone_to_provider : true,
		email_to_provider : true,
		recurring : true,
		currency : 'shCAEtc7oDvrHixU',
		prices : array(
			$client->labeledPrice(
				label : 'GNoYhkE1iDWzcqfQ',
				amount : 7589718651953701908,
			),
		),
		max_tip_amount : -2603708427823818181,
		suggested_tip_amounts : array(-4314641770976663110),
		terms_url : 'https://docs.liveproto.dev',
		subscription_period : 11,
	),
	payload : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
	provider : 'u7UrieqloVpvk5E6',
	provider_data : $client->dataJSON(
		data : 'TOuVId1YZXywQspF',
	),
	reply_markup : $client->replyKeyboardHide(
		selective : true,
	),
);
```