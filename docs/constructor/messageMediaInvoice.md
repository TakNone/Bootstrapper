# messageMediaInvoice

**Description** : *Invoice*

**Layer** : 237

```tl
messageMediaInvoice#f6a548d3 flags:# shipping_address_requested:flags.1?true test:flags.3?true title:string description:string photo:flags.0?WebDocument receipt_msg_id:flags.2?int currency:string total_amount:long start_param:string extended_media:flags.4?MessageExtendedMedia = MessageMedia;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **shipping_address_requested** | [`flags.1?true`](type/true) | Whether the shipping address was requested |
| **test** | [`flags.3?true`](type/true) | Whether this is an example invoice |
| <mark>title</mark> | [`string`](type/string) | Product name, 1-32 characters |
| <mark>description</mark> | [`string`](type/string) | Product description, 1-255 characters |
| **photo** | [`flags.0?WebDocument`](type/WebDocument) | URL of the product photo for the invoice. Can be a photo of the goods or a marketing image for a service. People like it better when they see what they are paying for |
| **receipt_msg_id** | [`flags.2?int`](type/int) | Message ID of receipt: if set, clients should change the text of the first keyboardButtonBuy button always attached to the message to a localized version of the word Receipt |
| <mark>currency</mark> | [`string`](type/string) | Three-letter ISO 4217 currency code, or XTR for Telegram Stars |
| <mark>total_amount</mark> | [`long`](type/long) | Total price in the smallest units of the currency (integer, not float/double). For example, for a price of US$ 1.45 pass amount = 145. See the exp parameter in currencies.json, it shows the number of digits past the decimal point for each currency (2 for the majority of currencies) |
| <mark>start_param</mark> | [`string`](type/string) | Unique bot deep-linking parameter that can be used to generate this invoice |
| **extended_media** | [`flags.4?MessageExtendedMedia`](type/MessageExtendedMedia) | Deprecated |

---

## Type

[MessageMedia](type/MessageMedia)

---

## Example

```php
$messageMedia = $client->messageMediaInvoice(
	shipping_address_requested : true,
	test : true,
	title : 'dUWVfbA15IovM2tj',
	description : 'c7KAiZyJwgY81PHB',
	photo : $client->webDocument(
		url : 'https://docs.liveproto.dev',
		access_hash : 3703700017862410577,
		size : 85,
		mime_type : 'xBSrd3RiyJK9VuWl',
		attributes : array(
			$client->documentAttributeImageSize(
				w : 3,
				h : 75,
			),
			$client->documentAttributeAnimated(),
			$client->documentAttributeSticker(
				mask : true,
				alt : 'DzWfnyis0HpbK35X',
				stickerset : $client->inputStickerSetEmpty(),
				mask_coords : $client->maskCoords(
					n : 28,
					x : 95451.4736328125,
					y : -573022.458984375,
					zoom : -1765781.9794921875,
				),
			),
			$client->documentAttributeVideo(
				round_message : true,
				supports_streaming : true,
				nosound : true,
				duration : 308409.205078125,
				w : 34,
				h : 67,
				preload_prefix_size : 18,
				video_start_ts : 1918527.458984375,
				video_codec : '5k4V27u08sJhH1oO',
			),
			$client->documentAttributeAudio(
				voice : true,
				duration : 55,
				title : 'MUiq9pBumYI8ho54',
				performer : 'BoTraxg14fLsqwMi',
				waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->documentAttributeFilename(
				file_name : 'uM4znceApGh6Qd2W',
			),
			$client->documentAttributeHasStickers(),
			$client->documentAttributeCustomEmoji(
				free : true,
				text_color : true,
				alt : 'ECjmD3Suv7apK52d',
				stickerset : $client->inputStickerSetEmpty(),
			),
		),
	),
	receipt_msg_id : 2,
	currency : 'MmhY7o2SWi9tCzAu',
	total_amount : -5187090137236409775,
	start_param : 'crp1YhCqUWlKIJMG',
	extended_media : $client->messageExtendedMediaPreview(
		w : 38,
		h : 19,
		thumb : $client->photoSizeEmpty(
			type : 'KolrnyCJSET2BQMu',
		),
		video_duration : 23,
	),
);
```