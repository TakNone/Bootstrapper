# payments.paymentReceipt

**Description** : *Receipt*

**Layer** : 237

```tl
payments.paymentReceipt#70c4fe03 flags:# date:int bot_id:long provider_id:long title:string description:string photo:flags.2?WebDocument invoice:Invoice info:flags.0?PaymentRequestedInfo shipping:flags.1?ShippingOption tip_amount:flags.3?long currency:string total_amount:long credentials_title:string users:Vector<User> = payments.PaymentReceipt;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>date</mark> | [`int`](type/int) | Date of generation |
| <mark>bot_id</mark> | [`long`](type/long) | Bot ID |
| <mark>provider_id</mark> | [`long`](type/long) | Provider ID |
| <mark>title</mark> | [`string`](type/string) | Title |
| <mark>description</mark> | [`string`](type/string) | Description |
| **photo** | [`flags.2?WebDocument`](type/WebDocument) | Photo |
| <mark>invoice</mark> | [`Invoice`](type/Invoice) | Invoice |
| **info** | [`flags.0?PaymentRequestedInfo`](type/PaymentRequestedInfo) | Info |
| **shipping** | [`flags.1?ShippingOption`](type/ShippingOption) | Selected shipping option |
| **tip_amount** | [`flags.3?long`](type/long) | Tipped amount |
| <mark>currency</mark> | [`string`](type/string) | Three-letter ISO 4217 currency code |
| <mark>total_amount</mark> | [`long`](type/long) | Total amount in the smallest units of the currency (integer, not float/double). For example, for a price of US$ 1.45 pass amount = 145. See the exp parameter in currencies.json, it shows the number of digits past the decimal point for each currency (2 for the majority of currencies) |
| <mark>credentials_title</mark> | [`string`](type/string) | Payment credential name |
| <mark>users</mark> | [`Vector<User>`](type/User) | Users |

---

## Type

[payments.PaymentReceipt](type/payments.PaymentReceipt)

---

## Example

```php
$paymentsPaymentReceipt = $client->payments->paymentReceipt(
	date : 48,
	bot_id : -2075716392445196792,
	provider_id : 2751563005007592633,
	title : 'CHNzrF98fAnwacyI',
	description : 'gpPasqWzhyji3wT6',
	photo : $client->webDocument(
		url : 'https://docs.liveproto.dev',
		access_hash : 3496753945504475154,
		size : 91,
		mime_type : 'VrAEbgd8xI3FcGD0',
		attributes : array(
			$client->documentAttributeImageSize(
				w : 87,
				h : 56,
			),
			$client->documentAttributeAnimated(),
			$client->documentAttributeSticker(
				mask : true,
				alt : 'e7U6xb5NH9cJnlqh',
				stickerset : $client->inputStickerSetEmpty(),
				mask_coords : $client->maskCoords(
					n : 87,
					x : -1292139.701171875,
					y : -1558951.4853515625,
					zoom : -167344.8505859375,
				),
			),
			$client->documentAttributeVideo(
				round_message : true,
				supports_streaming : true,
				nosound : true,
				duration : 308969.2197265625,
				w : 48,
				h : 59,
				preload_prefix_size : 32,
				video_start_ts : 1649081.5,
				video_codec : 'mhsB3yYi16c72AMq',
			),
			$client->documentAttributeAudio(
				voice : true,
				duration : 70,
				title : '8LUvqMNjYEHtpkDG',
				performer : '4eXnb1a2r0WFRwZM',
				waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->documentAttributeFilename(
				file_name : 'Eu3vb91F5zVTWPdk',
			),
			$client->documentAttributeHasStickers(),
			$client->documentAttributeCustomEmoji(
				free : true,
				text_color : true,
				alt : 'JVQB1wt7z8DnRYqT',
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
		currency : 'f5oUkilQLD1PjqXc',
		prices : array(
			$client->labeledPrice(
				label : 'hiIjmDAZ5rMgxBud',
				amount : -4629955805630131880,
			),
		),
		max_tip_amount : 1198968802412673741,
		suggested_tip_amounts : array(-5717592291975853728),
		terms_url : 'https://docs.liveproto.dev',
		subscription_period : 21,
	),
	info : $client->paymentRequestedInfo(
		name : '7qcL0zSkWsYvROdG',
		phone : '+1234567890',
		email : 'reply@liveproto.dev',
		shipping_address : $client->postAddress(
			street_line1 : 'Ym9CKBeA6hXIERaP',
			street_line2 : 'Z4m1DSCpnfJc2NXF',
			city : '27QLaDZhJqSw43gm',
			state : 'Vzav8MLWQk7HRJ39',
			country_iso2 : 'vFEcHLKnOW19PZD3',
			post_code : '0ACsULkPrEnyxwVY',
		),
	),
	shipping : $client->shippingOption(
		id : 'TvYwXAQRe5lVFm01',
		title : 'a7Z14bUQsRtirpkf',
		prices : array(
			$client->labeledPrice(
				label : 'RexgurABIoVX5FaO',
				amount : -5774504766024532936,
			),
		),
	),
	tip_amount : -2543529140216808778,
	currency : 'tNBPJZ1Woysajgw9',
	total_amount : 3352338027413725005,
	credentials_title : '5WobuxztRSLKlfcU',
	users : array(
		$client->userEmpty(
			id : 5059976243940045588,
		),
		$client->user(
			self : true,
			contact : true,
			mutual_contact : true,
			deleted : true,
			bot : true,
			bot_chat_history : true,
			bot_nochats : true,
			verified : true,
			restricted : true,
			min : true,
			bot_inline_geo : true,
			support : true,
			scam : true,
			apply_min_photo : true,
			fake : true,
			bot_attach_menu : true,
			premium : true,
			attach_menu_enabled : true,
			bot_can_edit : true,
			close_friend : true,
			stories_hidden : true,
			stories_unavailable : true,
			contact_require_premium : true,
			bot_business : true,
			bot_has_main_app : true,
			bot_forum_view : true,
			bot_forum_can_manage_topics : true,
			bot_can_manage_bots : true,
			bot_guestchat : true,
			bot_guard : true,
			bot_forum_sidebar : true,
			id : -5109612978320331201,
			access_hash : -8567497141783689418,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 59,
			restriction_reason : array(
				$client->restrictionReason(
					platform : 'f95FAiHvSgXpuszt',
					reason : 'rY941MS76GqH0EAz',
					text : 'BSJxo5VEn7LcjWue',
				),
			),
			bot_inline_placeholder : 'paGVgCeA049SKkTy',
			lang_code : 'ZQs3EcBjapm5rRJS',
			emoji_status : $client->emojiStatusEmpty(),
			usernames : array(
				$client->username(
					editable : true,
					active : true,
					deletable : true,
					expired : true,
					username : 'TakNone',
				),
			),
			stories_max_id : $client->recentStory(
				live : true,
				max_id : 41,
			),
			color : $client->peerColor(
				color : 95,
				background_emoji_id : 522677184228801808,
			),
			profile_color : $client->peerColor(
				color : 81,
				background_emoji_id : -4532271819423100147,
			),
			bot_active_users : 4,
			bot_verification_icon : -2726776273460362571,
			send_paid_messages_stars : -9160441470147221173,
			linked_community_id : 3625069660195571816,
		),
	),
);
```