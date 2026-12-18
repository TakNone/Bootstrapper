# payments.paymentReceiptStars

**Description** : *Receipt for payment made using Telegram Stars*

**Layer** : 237

```tl
payments.paymentReceiptStars#dabbf83a flags:# date:int bot_id:long title:string description:string photo:flags.2?WebDocument invoice:Invoice currency:string total_amount:long transaction_id:string users:Vector<User> = payments.PaymentReceipt;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>date</mark> | [`int`](type/int) | Date of generation |
| <mark>bot_id</mark> | [`long`](type/long) | Bot ID |
| <mark>title</mark> | [`string`](type/string) | Title |
| <mark>description</mark> | [`string`](type/string) | Description |
| **photo** | [`flags.2?WebDocument`](type/WebDocument) | Product photo |
| <mark>invoice</mark> | [`Invoice`](type/Invoice) | Invoice |
| <mark>currency</mark> | [`string`](type/string) | Currency, always XTR |
| <mark>total_amount</mark> | [`long`](type/long) | Amount of Telegram Stars |
| <mark>transaction_id</mark> | [`string`](type/string) | Transaction ID |
| <mark>users</mark> | [`Vector<User>`](type/User) | Info about users mentioned in the other fields |

---

## Type

[payments.PaymentReceipt](type/payments.PaymentReceipt)

---

## Example

```php
$paymentsPaymentReceipt = $client->payments->paymentReceiptStars(
	date : 29,
	bot_id : 5100308595535151790,
	title : 'ywfZohvPJRLmqrta',
	description : 'GSNxUZd98fBXCu6m',
	photo : $client->webDocument(
		url : 'https://docs.liveproto.dev',
		access_hash : -321953448608607345,
		size : 34,
		mime_type : '2uM1jUR8l53Crdpb',
		attributes : array(
			$client->documentAttributeImageSize(
				w : 2,
				h : 88,
			),
			$client->documentAttributeAnimated(),
			$client->documentAttributeSticker(
				mask : true,
				alt : 'l8fyBT94Jg5nI7NO',
				stickerset : $client->inputStickerSetEmpty(),
				mask_coords : $client->maskCoords(
					n : 83,
					x : -798832.7509765625,
					y : -207356.189453125,
					zoom : -1175084.0771484375,
				),
			),
			$client->documentAttributeVideo(
				round_message : true,
				supports_streaming : true,
				nosound : true,
				duration : -323643.3447265625,
				w : 43,
				h : 17,
				preload_prefix_size : 78,
				video_start_ts : 1185273.2138671875,
				video_codec : 'Zw9l10rC8qUdOsDY',
			),
			$client->documentAttributeAudio(
				voice : true,
				duration : 31,
				title : 'ySvVcglm4Q3KTzfp',
				performer : 'Df1ZrGjCdkh05Yxp',
				waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->documentAttributeFilename(
				file_name : 'TRDtnIV4oUPB13pH',
			),
			$client->documentAttributeHasStickers(),
			$client->documentAttributeCustomEmoji(
				free : true,
				text_color : true,
				alt : 'Yaqocs9fbzH6DN85',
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
		currency : 'IkZzKQTW0VD3jP1Y',
		prices : array(
			$client->labeledPrice(
				label : '2dn3X7ZbBDsiakYt',
				amount : 5721292679215919367,
			),
		),
		max_tip_amount : -3701255759421069971,
		suggested_tip_amounts : array(-4042436699910628272),
		terms_url : 'https://docs.liveproto.dev',
		subscription_period : 12,
	),
	currency : 'L1Wifzex698h4j5C',
	total_amount : -5037857805881368434,
	transaction_id : 'WBokf89Oxd7T4DVJ',
	users : array(
		$client->userEmpty(
			id : 9153482875535619893,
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
			id : -2815496916255827348,
			access_hash : 2878066483964416326,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 29,
			restriction_reason : array(
				$client->restrictionReason(
					platform : '8ZzkQF2vBqUX6iow',
					reason : 'cNQhvxHBSPfrZAR1',
					text : 'QpastfBUZdbGOAHk',
				),
			),
			bot_inline_placeholder : 'aWcRAYU5mVCE6r2I',
			lang_code : 'H6k4ElzF3VpWa2Di',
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
				max_id : 23,
			),
			color : $client->peerColor(
				color : 81,
				background_emoji_id : 3700648894726187005,
			),
			profile_color : $client->peerColor(
				color : 77,
				background_emoji_id : -4394629513922849394,
			),
			bot_active_users : 64,
			bot_verification_icon : 8526975431943465746,
			send_paid_messages_stars : -4969015878198917275,
			linked_community_id : 7522919687525736263,
		),
	),
);
```