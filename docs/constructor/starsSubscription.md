# starsSubscription

**Description** : *Represents a Telegram Star subscription &raquo;*

**Layer** : 237

```tl
starsSubscription#2e6eab1a flags:# canceled:flags.0?true can_refulfill:flags.1?true missing_balance:flags.2?true bot_canceled:flags.7?true id:string peer:Peer until_date:int pricing:StarsSubscriptionPricing chat_invite_hash:flags.3?string title:flags.4?string photo:flags.5?WebDocument invoice_slug:flags.6?string = StarsSubscription;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **canceled** | [`flags.0?true`](type/true) | Whether this subscription was cancelled |
| **can_refulfill** | [`flags.1?true`](type/true) | Whether we left the associated private channel, but we can still rejoin it using payments.fulfillStarsSubscription because the current subscription period hasn't expired yet |
| **missing_balance** | [`flags.2?true`](type/true) | Whether this subscription has expired because there are not enough stars on the user's balance to extend it |
| **bot_canceled** | [`flags.7?true`](type/true) | Set if this bot subscription was cancelled by the bot |
| <mark>id</mark> | [`string`](type/string) | Subscription ID |
| <mark>peer</mark> | [`Peer`](type/Peer) | Identifier of the associated private chat |
| <mark>until_date</mark> | [`int`](type/int) | Expiration date of the current subscription period |
| <mark>pricing</mark> | [`StarsSubscriptionPricing`](type/StarsSubscriptionPricing) | Pricing of the subscription in Telegram Stars |
| **chat_invite_hash** | [`flags.3?string`](type/string) | Invitation link, used to renew the subscription after cancellation or expiration |
| **title** | [`flags.4?string`](type/string) | For bot subscriptions, the title of the subscription invoice |
| **photo** | [`flags.5?WebDocument`](type/WebDocument) | For bot subscriptions, the photo from the subscription invoice |
| **invoice_slug** | [`flags.6?string`](type/string) | For bot subscriptions, the identifier of the subscription invoice |

---

## Type

[StarsSubscription](type/StarsSubscription)

---

## Example

```php
$starsSubscription = $client->starsSubscription(
	canceled : true,
	can_refulfill : true,
	missing_balance : true,
	bot_canceled : true,
	id : 'Lwsb1qp6rVtMHil3',
	peer : $client->peerUser(
		user_id : -385451121534769422,
	),
	until_date : 7,
	pricing : $client->starsSubscriptionPricing(
		period : 6,
		amount : 8390530655991976141,
	),
	chat_invite_hash : 'FqSviOcRfuVIJr0N',
	title : 'bVoASGUfFgYKDJHP',
	photo : $client->webDocument(
		url : 'https://docs.liveproto.dev',
		access_hash : 4968153273165833369,
		size : 52,
		mime_type : '7Bk0rdzqoGpJcw5M',
		attributes : array(
			$client->documentAttributeImageSize(
				w : 6,
				h : 11,
			),
			$client->documentAttributeAnimated(),
			$client->documentAttributeSticker(
				mask : true,
				alt : 'EKQArJZVXDGn6fcz',
				stickerset : $client->inputStickerSetEmpty(),
				mask_coords : $client->maskCoords(
					n : 8,
					x : 1785681.1513671875,
					y : -1986900.4169921875,
					zoom : -1317436.25,
				),
			),
			$client->documentAttributeVideo(
				round_message : true,
				supports_streaming : true,
				nosound : true,
				duration : 746620.388671875,
				w : 30,
				h : 31,
				preload_prefix_size : 91,
				video_start_ts : -607240.810546875,
				video_codec : 'SGiYNDZmBzOLV0u2',
			),
			$client->documentAttributeAudio(
				voice : true,
				duration : 35,
				title : 'mbgJjUvLtYADOR12',
				performer : 'kQC7DaVgbqonEAuS',
				waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->documentAttributeFilename(
				file_name : 'TyPU6nxCz0GMAjbF',
			),
			$client->documentAttributeHasStickers(),
			$client->documentAttributeCustomEmoji(
				free : true,
				text_color : true,
				alt : 'bfYhZdIX3DCoa4i2',
				stickerset : $client->inputStickerSetEmpty(),
			),
		),
	),
	invoice_slug : 'LaloUFhO6qcjXB4R',
);
```