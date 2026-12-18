# inputMediaInvoice

**Description** : *Generated invoice of a bot payment*

**Layer** : 237

```tl
inputMediaInvoice#405fef0d flags:# title:string description:string photo:flags.0?InputWebDocument invoice:Invoice payload:bytes provider:flags.3?string provider_data:DataJSON start_param:flags.1?string extended_media:flags.2?InputMedia = InputMedia;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>title</mark> | [`string`](type/string) | Product name, 1-32 characters |
| <mark>description</mark> | [`string`](type/string) | Product description, 1-255 characters |
| **photo** | [`flags.0?InputWebDocument`](type/InputWebDocument) | URL of the product photo for the invoice. Can be a photo of the goods or a marketing image for a service. People like it better when they see what they are paying for |
| <mark>invoice</mark> | [`Invoice`](type/Invoice) | The actual invoice |
| <mark>payload</mark> | [`bytes`](type/bytes) | Bot-defined invoice payload, 1-128 bytes. This will not be displayed to the user, use for your internal processes |
| **provider** | [`flags.3?string`](type/string) | Payments provider token, obtained via Botfather |
| <mark>provider_data</mark> | [`DataJSON`](type/DataJSON) | JSON-encoded data about the invoice, which will be shared with the payment provider. A detailed description of required fields should be provided by the payment provider |
| **start_param** | [`flags.1?string`](type/string) | Unique bot deep links start parameter. If present, forwarded copies of the sent message will have a URL button with a deep link to the bot (instead of a Pay button), with the value used as the start parameter. If absent, forwarded copies of the sent message will have a Pay button, allowing multiple users to pay directly from the forwarded message, using the same invoice |
| **extended_media** | [`flags.2?InputMedia`](type/InputMedia) | Deprecated |

---

## Type

[InputMedia](type/InputMedia)

---

## Example

```php
$inputMedia = $client->inputMediaInvoice(
	title : 'uf6pwdKHgiW24tN5',
	description : 'p0yWX3bPHJelUhas',
	photo : $client->inputWebDocument(
		url : 'https://docs.liveproto.dev',
		size : 24,
		mime_type : 'DTQIKFrJwhYixp4e',
		attributes : array(
			$client->documentAttributeImageSize(
				w : 34,
				h : 75,
			),
			$client->documentAttributeAnimated(),
			$client->documentAttributeSticker(
				mask : true,
				alt : 'W7zNM3BskQbZHLhS',
				stickerset : $client->inputStickerSetEmpty(),
				mask_coords : $client->maskCoords(
					n : 34,
					x : 276699.3017578125,
					y : 2051553.1923828125,
					zoom : 206637.48046875,
				),
			),
			$client->documentAttributeVideo(
				round_message : true,
				supports_streaming : true,
				nosound : true,
				duration : -1862847.7802734375,
				w : 37,
				h : 76,
				preload_prefix_size : 34,
				video_start_ts : -213072.306640625,
				video_codec : 'oJmjkYW0S5fgcyIB',
			),
			$client->documentAttributeAudio(
				voice : true,
				duration : 1,
				title : '8T5njN1gzY7HRAWc',
				performer : 'zoSIPcuZypjDhB8U',
				waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->documentAttributeFilename(
				file_name : 'Pw5U2LE3JtC9krKG',
			),
			$client->documentAttributeHasStickers(),
			$client->documentAttributeCustomEmoji(
				free : true,
				text_color : true,
				alt : 'oUjWezS8Xm9uB76A',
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
		currency : '4KVgwmeHhyOsv2UG',
		prices : array(
			$client->labeledPrice(
				label : 'WBwiTquRplMxdVzD',
				amount : 1543921609635265363,
			),
		),
		max_tip_amount : -3058018093514901042,
		suggested_tip_amounts : array(-341823499902329223),
		terms_url : 'https://docs.liveproto.dev',
		subscription_period : 9,
	),
	payload : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
	provider : 'c7AbjZ2zWkXGgKHd',
	provider_data : $client->dataJSON(
		data : 'SqwQD0bTXzgEc2a8',
	),
	start_param : 'CP34nkhgJXNzcBv7',
	extended_media : $client->get_input_media_uploaded(path : 'file.mp4',file_type : Tak\Liveproto\Enums\FileType::DOCUMENT),
);
```