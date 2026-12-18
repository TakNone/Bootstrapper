# payments.paymentFormStars

**Description** : *Represents a payment form, for payments to be using Telegram Stars, see here &raquo; for more info*

**Layer** : 237

```tl
payments.paymentFormStars#7bf6b15c flags:# form_id:long bot_id:long title:string description:string photo:flags.5?WebDocument invoice:Invoice users:Vector<User> = payments.PaymentForm;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>form_id</mark> | [`long`](type/long) | Form ID |
| <mark>bot_id</mark> | [`long`](type/long) | Bot ID |
| <mark>title</mark> | [`string`](type/string) | Form title |
| <mark>description</mark> | [`string`](type/string) | Description |
| **photo** | [`flags.5?WebDocument`](type/WebDocument) | Product photo |
| <mark>invoice</mark> | [`Invoice`](type/Invoice) | Invoice |
| <mark>users</mark> | [`Vector<User>`](type/User) | Info about users mentioned in the other fields |

---

## Type

[payments.PaymentForm](type/payments.PaymentForm)

---

## Example

```php
$paymentsPaymentForm = $client->payments->paymentFormStars(
	form_id : 7423523878572759488,
	bot_id : 1162775057308273074,
	title : 'Pw4MalbAIz0EdCOK',
	description : 'TG2ztmhRsQi15eyg',
	photo : $client->webDocument(
		url : 'https://docs.liveproto.dev',
		access_hash : 9024611674051522506,
		size : 80,
		mime_type : 'nbDFTIUkOLhEqxwo',
		attributes : array(
			$client->documentAttributeImageSize(
				w : 20,
				h : 74,
			),
			$client->documentAttributeAnimated(),
			$client->documentAttributeSticker(
				mask : true,
				alt : 'RwFThcMpAjutHPy7',
				stickerset : $client->inputStickerSetEmpty(),
				mask_coords : $client->maskCoords(
					n : 32,
					x : 1617209.2431640625,
					y : 1771053.9990234375,
					zoom : 981959.0537109375,
				),
			),
			$client->documentAttributeVideo(
				round_message : true,
				supports_streaming : true,
				nosound : true,
				duration : 1562382.283203125,
				w : 15,
				h : 61,
				preload_prefix_size : 81,
				video_start_ts : -1906184.6767578125,
				video_codec : 'fNcGxHXKhBVWqTp4',
			),
			$client->documentAttributeAudio(
				voice : true,
				duration : 61,
				title : 'cTmIydSeU7Ov9xB1',
				performer : 'sr31SLGJKFfQXboO',
				waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->documentAttributeFilename(
				file_name : 'SQZI4AH0bruO23xn',
			),
			$client->documentAttributeHasStickers(),
			$client->documentAttributeCustomEmoji(
				free : true,
				text_color : true,
				alt : 'P3czqsVv1F4GhulZ',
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
		currency : '2hywRIG1z7cnCvsl',
		prices : array(
			$client->labeledPrice(
				label : 'rzwHK41eLxWogMEt',
				amount : 1023722698622787268,
			),
		),
		max_tip_amount : 7393715988398952781,
		suggested_tip_amounts : array(7116955399647289299),
		terms_url : 'https://docs.liveproto.dev',
		subscription_period : 8,
	),
	users : array(
		$client->userEmpty(
			id : -6858734879017893972,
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
			id : -6188502751990420417,
			access_hash : -2555442867474362655,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 47,
			restriction_reason : array(
				$client->restrictionReason(
					platform : 't05voylPWkZFIn7X',
					reason : '41JWAaZ3cxCL8DSn',
					text : 'MmUPcXwhRJafH2OS',
				),
			),
			bot_inline_placeholder : 'qAkeLHdjpR0gMOJ5',
			lang_code : 'cGeMxSj9TYkdlRyA',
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
				max_id : 69,
			),
			color : $client->peerColor(
				color : 48,
				background_emoji_id : -917939967222257390,
			),
			profile_color : $client->peerColor(
				color : 72,
				background_emoji_id : -3066972697401589066,
			),
			bot_active_users : 69,
			bot_verification_icon : 2622671069240787778,
			send_paid_messages_stars : 5098719788148510771,
			linked_community_id : -6626921584846528136,
		),
	),
);
```