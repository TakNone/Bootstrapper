# botInlineMessageMediaInvoice

**Description** : *Send an invoice*

**Layer** : 237

```tl
botInlineMessageMediaInvoice#354a9b09 flags:# shipping_address_requested:flags.1?true test:flags.3?true title:string description:string photo:flags.0?WebDocument currency:string total_amount:long reply_markup:flags.2?ReplyMarkup = BotInlineMessage;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **shipping_address_requested** | [`flags.1?true`](type/true) | Set this flag if you require the user's shipping address to complete the order |
| **test** | [`flags.3?true`](type/true) | Test invoice |
| <mark>title</mark> | [`string`](type/string) | Product name, 1-32 characters |
| <mark>description</mark> | [`string`](type/string) | Product description, 1-255 characters |
| **photo** | [`flags.0?WebDocument`](type/WebDocument) | Product photo |
| <mark>currency</mark> | [`string`](type/string) | Three-letter ISO 4217 currency code, or XTR for Telegram Stars |
| <mark>total_amount</mark> | [`long`](type/long) | Total price in the smallest units of the currency (integer, not float/double). For example, for a price of US$ 1.45 pass amount = 145. See the exp parameter in currencies.json, it shows the number of digits past the decimal point for each currency (2 for the majority of currencies) |
| **reply_markup** | [`flags.2?ReplyMarkup`](type/ReplyMarkup) | Inline keyboard |

---

## Type

[BotInlineMessage](type/BotInlineMessage)

---

## Example

```php
$botInlineMessage = $client->botInlineMessageMediaInvoice(
	shipping_address_requested : true,
	test : true,
	title : 'F0t58kS2ix3dyW4V',
	description : 'GXlqYuOiZCAn74r8',
	photo : $client->webDocument(
		url : 'https://docs.liveproto.dev',
		access_hash : -6508032855238369184,
		size : 31,
		mime_type : 'KXWQpfarx475F9wm',
		attributes : array(
			$client->documentAttributeImageSize(
				w : 98,
				h : 23,
			),
			$client->documentAttributeAnimated(),
			$client->documentAttributeSticker(
				mask : true,
				alt : 'F6zkJsGOvqxcXa7n',
				stickerset : $client->inputStickerSetEmpty(),
				mask_coords : $client->maskCoords(
					n : 66,
					x : -9840.6220703125,
					y : 1020570.662109375,
					zoom : -1019519.2353515625,
				),
			),
			$client->documentAttributeVideo(
				round_message : true,
				supports_streaming : true,
				nosound : true,
				duration : -464110.5859375,
				w : 30,
				h : 52,
				preload_prefix_size : 34,
				video_start_ts : 917192.947265625,
				video_codec : 'UYXtQEk8lcTe4j6o',
			),
			$client->documentAttributeAudio(
				voice : true,
				duration : 81,
				title : 'jdVpUPS0TRO8mYfN',
				performer : 'DBGtuWZnyACRzXgk',
				waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->documentAttributeFilename(
				file_name : 'HqaPbvfSMVt93edy',
			),
			$client->documentAttributeHasStickers(),
			$client->documentAttributeCustomEmoji(
				free : true,
				text_color : true,
				alt : 'JrkKtpE5OoDgIFsB',
				stickerset : $client->inputStickerSetEmpty(),
			),
		),
	),
	currency : 'C3LQOZux0cehtq9Y',
	total_amount : 8781029456002854320,
	reply_markup : $client->replyKeyboardHide(
		selective : true,
	),
);
```