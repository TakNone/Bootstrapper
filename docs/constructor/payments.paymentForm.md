# payments.paymentForm

**Description** : *Payment form*

**Layer** : 237

```tl
payments.paymentForm#a0058751 flags:# can_save_credentials:flags.2?true password_missing:flags.3?true form_id:long bot_id:long title:string description:string photo:flags.5?WebDocument invoice:Invoice provider_id:long url:string native_provider:flags.4?string native_params:flags.4?DataJSON additional_methods:flags.6?Vector<PaymentFormMethod> saved_info:flags.0?PaymentRequestedInfo saved_credentials:flags.1?Vector<PaymentSavedCredentials> users:Vector<User> = payments.PaymentForm;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **can_save_credentials** | [`flags.2?true`](type/true) | Whether the user can choose to save credentials |
| **password_missing** | [`flags.3?true`](type/true) | Indicates that the user can save payment credentials, but only after setting up a 2FA password (currently the account doesn't have a 2FA password) |
| <mark>form_id</mark> | [`long`](type/long) | Form ID |
| <mark>bot_id</mark> | [`long`](type/long) | Bot ID |
| <mark>title</mark> | [`string`](type/string) | Form title |
| <mark>description</mark> | [`string`](type/string) | Description |
| **photo** | [`flags.5?WebDocument`](type/WebDocument) | Product photo |
| <mark>invoice</mark> | [`Invoice`](type/Invoice) | Invoice |
| <mark>provider_id</mark> | [`long`](type/long) | Payment provider ID |
| <mark>url</mark> | [`string`](type/string) | Payment form URL |
| **native_provider** | [`flags.4?string`](type/string) | Payment provider name.One of the following:- stripe |
| **native_params** | [`flags.4?DataJSON`](type/DataJSON) | Contains information about the payment provider, if available, to support it natively without the need for opening the URL.A JSON object that can contain the following fields:- apple_pay_merchant_id: Apple Pay merchant ID- google_pay_public_key: Google Pay public key- need_country: True, if the user country must be provided,- need_zip: True, if the user ZIP/postal code must be provided,- need_cardholder_name: True, if the cardholder name must be provided |
| **additional_methods** | [`flags.6?Vector<PaymentFormMethod>`](type/PaymentFormMethod) | Additional payment methods |
| **saved_info** | [`flags.0?PaymentRequestedInfo`](type/PaymentRequestedInfo) | Saved server-side order information |
| **saved_credentials** | [`flags.1?Vector<PaymentSavedCredentials>`](type/PaymentSavedCredentials) | Contains information about saved card credentials |
| <mark>users</mark> | [`Vector<User>`](type/User) | Users |

---

## Type

[payments.PaymentForm](type/payments.PaymentForm)

---

## Example

```php
$paymentsPaymentForm = $client->payments->paymentForm(
	can_save_credentials : true,
	password_missing : true,
	form_id : 7821743390400485284,
	bot_id : 6258001548084474866,
	title : '1WJVjutnozmKRikM',
	description : 'eTny67vu9iO50bFQ',
	photo : $client->webDocument(
		url : 'https://docs.liveproto.dev',
		access_hash : 668165162115386486,
		size : 56,
		mime_type : 'OknIFdCLRmxfS3D7',
		attributes : array(
			$client->documentAttributeImageSize(
				w : 79,
				h : 80,
			),
			$client->documentAttributeAnimated(),
			$client->documentAttributeSticker(
				mask : true,
				alt : '0YWMv9C7uGIqBXdZ',
				stickerset : $client->inputStickerSetEmpty(),
				mask_coords : $client->maskCoords(
					n : 93,
					x : -1213637.0947265625,
					y : -195922.3203125,
					zoom : -465639.7685546875,
				),
			),
			$client->documentAttributeVideo(
				round_message : true,
				supports_streaming : true,
				nosound : true,
				duration : 370544.841796875,
				w : 43,
				h : 9,
				preload_prefix_size : 0,
				video_start_ts : -954434.6416015625,
				video_codec : '81josJXxwEWP0geQ',
			),
			$client->documentAttributeAudio(
				voice : true,
				duration : 99,
				title : 'JYceb3LHjQ9RiEwv',
				performer : 'kFrsgQqiNl6Uwnmf',
				waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->documentAttributeFilename(
				file_name : 'Pi5r82TUMksNwDOV',
			),
			$client->documentAttributeHasStickers(),
			$client->documentAttributeCustomEmoji(
				free : true,
				text_color : true,
				alt : 'CcHVJabSO9EyeFZA',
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
		currency : 'sZDA2KXbQPp87iId',
		prices : array(
			$client->labeledPrice(
				label : 'IotBWKHjPLVEQY8v',
				amount : -8470432841061844020,
			),
		),
		max_tip_amount : 3882730173665620175,
		suggested_tip_amounts : array(8402969017648842108),
		terms_url : 'https://docs.liveproto.dev',
		subscription_period : 60,
	),
	provider_id : -1766146084562100697,
	url : 'https://docs.liveproto.dev',
	native_provider : 'rbkHITn8pDW5sjRA',
	native_params : $client->dataJSON(
		data : 'QtJ4M9ienTbudYw6',
	),
	additional_methods : array(
		$client->paymentFormMethod(
			url : 'https://docs.liveproto.dev',
			title : '53GtFrd6S1jhUwJC',
		),
	),
	saved_info : $client->paymentRequestedInfo(
		name : 'nNSib2okrAHOq1Z9',
		phone : '+1234567890',
		email : 'reply@liveproto.dev',
		shipping_address : $client->postAddress(
			street_line1 : 'JrA6NlYGZHUfkS9v',
			street_line2 : 'O2KIr4qTZzkgAwCc',
			city : 'fbGvpdA3s7BPR9jm',
			state : 'ebARpWfkzivKCLQS',
			country_iso2 : '78UG6OqrWaXkFspH',
			post_code : '6c8bsoMSjEr2D94z',
		),
	),
	saved_credentials : array(
		$client->paymentSavedCredentialsCard(
			id : 'P0SvHbWVY72jnMFq',
			title : 'Z9dIzt7m8LVCnlvJ',
		),
	),
	users : array(
		$client->userEmpty(
			id : -6748949747307286218,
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
			id : 6653114419940905096,
			access_hash : -6632824797229662493,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 29,
			restriction_reason : array(
				$client->restrictionReason(
					platform : 'BL6qAUgJthlWC4K0',
					reason : 'nMJ6RUdkcGq3IwoQ',
					text : 'eh4Boty53EurNpWO',
				),
			),
			bot_inline_placeholder : 'QNK7ayvFk0zVY6tP',
			lang_code : 'x78qfoD1GwBNKgkA',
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
				max_id : 6,
			),
			color : $client->peerColor(
				color : 98,
				background_emoji_id : 3718545381320989762,
			),
			profile_color : $client->peerColor(
				color : 94,
				background_emoji_id : 5023389665861408699,
			),
			bot_active_users : 64,
			bot_verification_icon : 393855098853886272,
			send_paid_messages_stars : -6264874410855759680,
			linked_community_id : -1126651260832272955,
		),
	),
);
```