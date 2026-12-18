# starsTransaction

**Description** : *Represents a Telegram Stars or TON transaction &raquo;*

**Layer** : 237

```tl
starsTransaction#13659eb0 flags:# refund:flags.3?true pending:flags.4?true failed:flags.6?true gift:flags.10?true reaction:flags.11?true stargift_upgrade:flags.18?true business_transfer:flags.21?true stargift_resale:flags.22?true posts_search:flags.24?true stargift_prepaid_upgrade:flags.25?true stargift_drop_original_details:flags.26?true phonegroup_message:flags.27?true stargift_auction_bid:flags.28?true offer:flags.29?true id:string amount:StarsAmount date:int peer:StarsTransactionPeer title:flags.0?string description:flags.1?string photo:flags.2?WebDocument transaction_date:flags.5?int transaction_url:flags.5?string bot_payload:flags.7?bytes msg_id:flags.8?int extended_media:flags.9?Vector<MessageMedia> subscription_period:flags.12?int giveaway_post_id:flags.13?int stargift:flags.14?StarGift floodskip_number:flags.15?int starref_commission_permille:flags.16?int starref_peer:flags.17?Peer starref_amount:flags.17?StarsAmount paid_messages:flags.19?int premium_gift_months:flags.20?int ads_proceeds_from_date:flags.23?int ads_proceeds_to_date:flags.23?int = StarsTransaction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **refund** | [`flags.3?true`](type/true) | Whether this transaction is a refund |
| **pending** | [`flags.4?true`](type/true) | The transaction is currently pending |
| **failed** | [`flags.6?true`](type/true) | This transaction has failed |
| **gift** | [`flags.10?true`](type/true) | This transaction was a gift from the user in peer.peer |
| **reaction** | [`flags.11?true`](type/true) | This transaction is a paid reaction » |
| **stargift_upgrade** | [`flags.18?true`](type/true) | This transaction pays for the upgrade of a gift to a collectible gift » |
| **business_transfer** | [`flags.21?true`](type/true) | This transaction transfers stars from the balance of a user account connected to a business bot, to the balance of the business bot, see here » for more info |
| **stargift_resale** | [`flags.22?true`](type/true) | This transaction is related to the resale of a collectible gift » |
| **posts_search** | [`flags.24?true`](type/true) | Represents payment for a paid global post search » |
| **stargift_prepaid_upgrade** | [`flags.25?true`](type/true) | Represents payment for a separate prepaid upgrade of a gift |
| **stargift_drop_original_details** | [`flags.26?true`](type/true) | Represents payment for the removal of the starGiftAttributeOriginalDetails attribute from a gift, see here » for the full flow |
| **phonegroup_message** | [`flags.27?true`](type/true) | Represents payment for a paid text message sent during a group call or live video stream » |
| **stargift_auction_bid** | [`flags.28?true`](type/true) | Represents payment for placing a collectible gift auction bid » |
| **offer** | [`flags.29?true`](type/true) | Represents payment for a collectible gift purchase offer » |
| <mark>id</mark> | [`string`](type/string) | Transaction ID |
| <mark>amount</mark> | [`StarsAmount`](type/StarsAmount) | Amount of Telegram Stars or TON |
| <mark>date</mark> | [`int`](type/int) | Date of the transaction (unixtime) |
| <mark>peer</mark> | [`StarsTransactionPeer`](type/StarsTransactionPeer) | Source of the incoming transaction, or its recipient for outgoing transactions |
| **title** | [`flags.0?string`](type/string) | For transactions with bots, title of the bought product |
| **description** | [`flags.1?string`](type/string) | For transactions with bots, description of the bought product |
| **photo** | [`flags.2?WebDocument`](type/WebDocument) | For transactions with bots, photo of the bought product |
| **transaction_date** | [`flags.5?int`](type/int) | If neither pending nor failed are set, the transaction was completed successfully, and this field will contain the point in time (Unix timestamp) when the withdrawal was completed successfully |
| **transaction_url** | [`flags.5?string`](type/string) | If neither pending nor failed are set, the transaction was completed successfully, and this field will contain a URL where the withdrawal transaction can be viewed |
| **bot_payload** | [`flags.7?bytes`](type/bytes) | Bot specified invoice payload (i.e. the payload passed to inputMediaInvoice when creating the invoice) |
| **msg_id** | [`flags.8?int`](type/int) | For paid media transactions », message ID of the paid media posted to peer.peer (can point to a deleted message; either way, extended_media will always contain the bought media) |
| **extended_media** | [`flags.9?Vector<MessageMedia>`](type/MessageMedia) | The purchased paid media » |
| **subscription_period** | [`flags.12?int`](type/int) | The number of seconds between consecutive Telegram Star debiting for Telegram Star subscriptions » |
| **giveaway_post_id** | [`flags.13?int`](type/int) | ID of the message containing the messageMediaGiveaway, for incoming star giveaway prizes |
| **stargift** | [`flags.14?StarGift`](type/StarGift) | This transaction indicates a purchase or a sale (conversion back to Stars) of a gift » |
| **floodskip_number** | [`flags.15?int`](type/int) | This transaction is payment for paid bot broadcasts.  Paid broadcasts are only allowed if the allow_paid_floodskip parameter of messages.sendMessage and other message sending methods is set while trying to broadcast more than 30 messages per second to bot users. The integer value returned by this flag indicates the number of billed API calls |
| **starref_commission_permille** | [`flags.16?int`](type/int) | This transaction is the receival (or refund) of an affiliate commission (i.e. this is the transaction received by the peer that created the referral link, flag 17 is for transactions made by users that imported the referral link) |
| **starref_peer** | [`flags.17?Peer`](type/Peer) | For transactions made by referred users, the peer that received the affiliate commission |
| **starref_amount** | [`flags.17?StarsAmount`](type/StarsAmount) | For transactions made by referred users, the amount of Telegram Stars received by the affiliate, can be negative for refunds |
| **paid_messages** | [`flags.19?int`](type/int) | This transaction is related to the reception or transmission of a paid message » |
| **premium_gift_months** | [`flags.20?int`](type/int) | This transaction indicates the payment for a gifted Telegram Premium subscription » |
| **ads_proceeds_from_date** | [`flags.23?int`](type/int) | Indicates that this is payment for ad revenue from the specified unixtime (always set together with ads_proceeds_to_date) |
| **ads_proceeds_to_date** | [`flags.23?int`](type/int) | Indicates that this is payment for ad revenue to the specified unixtime |

---

## Type

[StarsTransaction](type/StarsTransaction)

---

## Example

```php
$starsTransaction = $client->starsTransaction(
	refund : true,
	pending : true,
	failed : true,
	gift : true,
	reaction : true,
	stargift_upgrade : true,
	business_transfer : true,
	stargift_resale : true,
	posts_search : true,
	stargift_prepaid_upgrade : true,
	stargift_drop_original_details : true,
	phonegroup_message : true,
	stargift_auction_bid : true,
	offer : true,
	id : 'KD72SMQ8uEoabiC3',
	amount : $client->starsAmount(
		amount : 4222123537998286135,
		nanos : 62,
	),
	date : 49,
	peer : $client->starsTransactionPeerUnsupported(),
	title : 'tQj7sIEaNMWeCpS9',
	description : 'BY8z67VPTk1lbH4D',
	photo : $client->webDocument(
		url : 'https://docs.liveproto.dev',
		access_hash : 210394347640015291,
		size : 99,
		mime_type : 'qdY3cOixaCgvpfWt',
		attributes : array(
			$client->documentAttributeImageSize(
				w : 32,
				h : 11,
			),
			$client->documentAttributeAnimated(),
			$client->documentAttributeSticker(
				mask : true,
				alt : 'zPgpJEbWoe8d4Ojc',
				stickerset : $client->inputStickerSetEmpty(),
				mask_coords : $client->maskCoords(
					n : 48,
					x : -647966.087890625,
					y : -1301274.9033203125,
					zoom : -1297772.7197265625,
				),
			),
			$client->documentAttributeVideo(
				round_message : true,
				supports_streaming : true,
				nosound : true,
				duration : 546116.6728515625,
				w : 75,
				h : 88,
				preload_prefix_size : 27,
				video_start_ts : -1960425.3505859375,
				video_codec : '68UhEadY9pnvGwIL',
			),
			$client->documentAttributeAudio(
				voice : true,
				duration : 74,
				title : 'vZp765P1jVq0yaiD',
				performer : '0OgFuwkRLN2inV6r',
				waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			),
			$client->documentAttributeFilename(
				file_name : 'Z5GajOJ6b3KnSdig',
			),
			$client->documentAttributeHasStickers(),
			$client->documentAttributeCustomEmoji(
				free : true,
				text_color : true,
				alt : 'UPxbIa1kfervwzF5',
				stickerset : $client->inputStickerSetEmpty(),
			),
		),
	),
	transaction_date : 6,
	transaction_url : 'https://docs.liveproto.dev',
	bot_payload : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
	msg_id : 37,
	extended_media : array(
		$client->messageMediaEmpty(),
		$client->messageMediaPhoto(
			spoiler : true,
			live_photo : true,
			photo : $client->photoEmpty(
				id : -3817546310987328399,
			),
			ttl_seconds : 57,
			video : $client->documentEmpty(
				id : 704969676554522454,
			),
		),
		$client->messageMediaGeo(
			geo : $client->geoPointEmpty(),
		),
		$client->messageMediaContact(
			phone_number : '+1234567890',
			first_name : 'Tak',
			last_name : 'None',
			vcard : 'ibcxCPjatL14qhyR',
			user_id : -1738372483451987872,
		),
		$client->messageMediaUnsupported(),
		$client->messageMediaDocument(
			nopremium : true,
			spoiler : true,
			video : true,
			round : true,
			voice : true,
			document : $client->documentEmpty(
				id : 3999456234293048465,
			),
			alt_documents : array(
				$client->documentEmpty(
					id : -5257687414761392908,
				),
				$client->document(
					id : -8063184377013661621,
					access_hash : 8002119124768548577,
					file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					date : 7,
					mime_type : '0FZPfHJN1riazlWS',
					size : -4411371342861999568,
					thumbs : array(
						$client->photoSizeEmpty(
							type : 'rBnCx5bIOEpfA3Ua',
						),
						$client->photoSize(
							type : 'NetkFLE1Z7WDT0z3',
							w : 63,
							h : 55,
							size : 3,
						),
						$client->photoCachedSize(
							type : 'J1ZqNAegVDOC0HcG',
							w : 50,
							h : 32,
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->photoStrippedSize(
							type : 'BhuZgzUPbXJLeWMf',
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->photoSizeProgressive(
							type : 'vQSI3guTxBH6pkaA',
							w : 85,
							h : 83,
							sizes : array(71),
						),
						$client->photoPathSize(
							type : 'dLQJ308hDryg1wmA',
							bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
					),
					video_thumbs : array(
						$client->videoSize(
							type : 'NmJuA2hG7OxESUkW',
							w : 76,
							h : 58,
							size : 80,
							video_start_ts : 1498120.0087890625,
						),
						$client->videoSizeEmojiMarkup(
							emoji_id : -4141108718474562259,
							background_colors : array(7),
						),
						$client->videoSizeStickerMarkup(
							stickerset : $client->inputStickerSetEmpty(...),
							sticker_id : -4458783220852213279,
							background_colors : array(41),
						),
					),
					dc_id : 99,
					attributes : array(
						$client->documentAttributeImageSize(
							w : 5,
							h : 54,
						),
						$client->documentAttributeAnimated(),
						$client->documentAttributeSticker(
							mask : true,
							alt : 'VSkpCtWXoczAN3FE',
							stickerset : $client->inputStickerSetEmpty(...),
							mask_coords : $client->maskCoords(...),
						),
						$client->documentAttributeVideo(
							round_message : true,
							supports_streaming : true,
							nosound : true,
							duration : -651400.4345703125,
							w : 98,
							h : 31,
							preload_prefix_size : 98,
							video_start_ts : -1915543.142578125,
							video_codec : 'L3f1iD5mBTXjQpHq',
						),
						$client->documentAttributeAudio(
							voice : true,
							duration : 70,
							title : 'K8fSLs2YQJj5hxiM',
							performer : 'xQKPrB8DMGs5ib0O',
							waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						),
						$client->documentAttributeFilename(
							file_name : 'cEg1Hd5iuaqF9my3',
						),
						$client->documentAttributeHasStickers(),
						$client->documentAttributeCustomEmoji(
							free : true,
							text_color : true,
							alt : '4a9qulUSKv1oAmbN',
							stickerset : $client->inputStickerSetEmpty(...),
						),
					),
				),
			),
			video_cover : $client->photoEmpty(
				id : 1421485556100003040,
			),
			video_timestamp : 60,
			ttl_seconds : 74,
		),
		$client->messageMediaWebPage(
			force_large_media : true,
			force_small_media : true,
			manual : true,
			safe : true,
			webpage : $client->webPageEmpty(
				id : 2127085703662709216,
				url : 'https://docs.liveproto.dev',
			),
		),
		$client->messageMediaVenue(
			geo : $client->geoPointEmpty(),
			title : 'bdSTj5cV70E86ZD4',
			address : 'fgBODknUKI09Erhl',
			provider : 'xMD6zWTtme9nQUPL',
			venue_id : 'QMCwVPWAYxy2DBKj',
			venue_type : 'ZQmExg9AIL8X7PNc',
		),
		$client->messageMediaGame(
			game : $client->game(
				id : 7155533624618271552,
				access_hash : 65673575021905129,
				short_name : 'lYEGFJmSW3tnvM1R',
				title : '9a2UeiDnAxQgGcSH',
				description : 'YRNuzmqhasXtgDJc',
				photo : $client->photoEmpty(
					id : -2998036705721306143,
				),
				document : $client->documentEmpty(
					id : -2806492354814085979,
				),
			),
		),
		$client->messageMediaInvoice(
			shipping_address_requested : true,
			test : true,
			title : 'x45vBmUo7OpKqA2D',
			description : 'JOy9ZrcWY1zu7ebU',
			photo : $client->webDocument(
				url : 'https://docs.liveproto.dev',
				access_hash : -4074760127804481106,
				size : 73,
				mime_type : 'tNqS0g7lyubeToza',
				attributes : array(
					$client->documentAttributeImageSize(
						w : 53,
						h : 21,
					),
					$client->documentAttributeAnimated(),
					$client->documentAttributeSticker(
						mask : true,
						alt : 'OYCmU5nrtjZB2eVw',
						stickerset : $client->inputStickerSetEmpty(...),
						mask_coords : $client->maskCoords(...),
					),
					$client->documentAttributeVideo(
						round_message : true,
						supports_streaming : true,
						nosound : true,
						duration : 1852620.62109375,
						w : 50,
						h : 26,
						preload_prefix_size : 78,
						video_start_ts : 120423.1806640625,
						video_codec : 'CAsWnUq3eujNMo9G',
					),
					$client->documentAttributeAudio(
						voice : true,
						duration : 66,
						title : '1i952TPL3WA6exXb',
						performer : '9oT5GKHPbXIU8lMC',
						waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->documentAttributeFilename(
						file_name : 'BKJ9jfVX2P1rpvEt',
					),
					$client->documentAttributeHasStickers(),
					$client->documentAttributeCustomEmoji(
						free : true,
						text_color : true,
						alt : 'VHfo7SUdbu2qT8Ns',
						stickerset : $client->inputStickerSetEmpty(...),
					),
				),
			),
			receipt_msg_id : 65,
			currency : '5lhxTCqgicwdmJ4D',
			total_amount : -145573166936861349,
			start_param : 'wXMHGCBcNUprW05e',
			extended_media : $client->messageExtendedMediaPreview(
				w : 78,
				h : 25,
				thumb : $client->photoSizeEmpty(
					type : 'sQDvK1Gjpt4yxuOB',
				),
				video_duration : 75,
			),
		),
		$client->messageMediaGeoLive(
			geo : $client->geoPointEmpty(),
			heading : 34,
			period : 56,
			proximity_notification_radius : 92,
		),
		$client->messageMediaPoll(
			poll : $client->poll(
				id : -7604525316476815506,
				closed : true,
				public_voters : true,
				multiple_choice : true,
				quiz : true,
				open_answers : true,
				revoting_disabled : true,
				shuffle_answers : true,
				hide_results_until_close : true,
				creator : true,
				subscribers_only : true,
				question : $client->textWithEntities(
					text : 'F9lpfgsJqnDPYjQt',
					entities : array(
						$client->messageEntityUnknown(...),
						$client->messageEntityMention(...),
						$client->messageEntityHashtag(...),
						$client->messageEntityBotCommand(...),
						$client->messageEntityUrl(...),
						$client->messageEntityEmail(...),
						$client->messageEntityBold(...),
						$client->messageEntityItalic(...),
						$client->messageEntityCode(...),
						$client->messageEntityPre(...),
						$client->messageEntityTextUrl(...),
						$client->messageEntityMentionName(...),
						$client->inputMessageEntityMentionName(...),
						$client->messageEntityPhone(...),
						$client->messageEntityCashtag(...),
						$client->messageEntityUnderline(...),
						$client->messageEntityStrike(...),
						$client->messageEntityBankCard(...),
						$client->messageEntitySpoiler(...),
						$client->messageEntityCustomEmoji(...),
						$client->messageEntityBlockquote(...),
						$client->messageEntityFormattedDate(...),
						$client->messageEntityDiffInsert(...),
						$client->messageEntityDiffReplace(...),
						$client->messageEntityDiffDelete(...),
						$client->messageEntityTonAddress(...),
					),
				),
				answers : array(
					$client->pollAnswer(
						text : $client->textWithEntities(...),
						option : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						media : $client->messageMediaEmpty(...),
						added_by : $client->peerUser(...),
						date : 5,
					),
					$client->inputPollAnswer(
						text : $client->textWithEntities(...),
						media : $client->get_input_media_uploaded(path : 'file.mp4',file_type : Tak\Liveproto\Enums\FileType::DOCUMENT),
					),
				),
				close_period : 18,
				close_date : 6,
				countries_iso2 : array('1JxDPoBwghHtASYW'),
				hash : 0,
			),
			results : $client->pollResults(
				min : true,
				has_unread_votes : true,
				can_view_stats : true,
				results : array(
					$client->pollAnswerVoters(
						chosen : true,
						correct : true,
						option : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						voters : 85,
						recent_voters : array(
							$client->peerUser(...),
							$client->peerChat(...),
							$client->peerChannel(...),
						),
					),
				),
				total_voters : 36,
				recent_voters : array(
					$client->peerUser(
						user_id : -3404506329842822540,
					),
					$client->peerChat(
						chat_id : 6182781786350512386,
					),
					$client->peerChannel(
						channel_id : -8091008690190541135,
					),
				),
				solution : '571zUMayumxPtfI4',
				solution_entities : array(
					$client->messageEntityUnknown(
						offset : 0,
						length : 39,
					),
					$client->messageEntityMention(
						offset : 0,
						length : 82,
					),
					$client->messageEntityHashtag(
						offset : 0,
						length : 55,
					),
					$client->messageEntityBotCommand(
						offset : 0,
						length : 30,
					),
					$client->messageEntityUrl(
						offset : 0,
						length : 41,
					),
					$client->messageEntityEmail(
						offset : 0,
						length : 15,
					),
					$client->messageEntityBold(
						offset : 0,
						length : 52,
					),
					$client->messageEntityItalic(
						offset : 0,
						length : 52,
					),
					$client->messageEntityCode(
						offset : 0,
						length : 37,
					),
					$client->messageEntityPre(
						offset : 0,
						length : 2,
						language : 'nCfqt0mwXl5NP9vL',
					),
					$client->messageEntityTextUrl(
						offset : 0,
						length : 73,
						url : 'https://docs.liveproto.dev',
					),
					$client->messageEntityMentionName(
						offset : 0,
						length : 17,
						user_id : 3071823302668111850,
					),
					$client->inputMessageEntityMentionName(
						offset : 0,
						length : 62,
						user_id : $client->get_input_user(user : '@TakNone'),
					),
					$client->messageEntityPhone(
						offset : 0,
						length : 81,
					),
					$client->messageEntityCashtag(
						offset : 0,
						length : 75,
					),
					$client->messageEntityUnderline(
						offset : 0,
						length : 26,
					),
					$client->messageEntityStrike(
						offset : 0,
						length : 29,
					),
					$client->messageEntityBankCard(
						offset : 0,
						length : 82,
					),
					$client->messageEntitySpoiler(
						offset : 0,
						length : 62,
					),
					$client->messageEntityCustomEmoji(
						offset : 0,
						length : 53,
						document_id : -4031910263522070007,
					),
					$client->messageEntityBlockquote(
						collapsed : true,
						offset : 0,
						length : 18,
					),
					$client->messageEntityFormattedDate(
						relative : true,
						short_time : true,
						long_time : true,
						short_date : true,
						long_date : true,
						day_of_week : true,
						offset : 0,
						length : 94,
						date : 77,
					),
					$client->messageEntityDiffInsert(
						offset : 0,
						length : 11,
					),
					$client->messageEntityDiffReplace(
						offset : 0,
						length : 58,
						old_text : 'dQt7NWa25UcbkP0T',
					),
					$client->messageEntityDiffDelete(
						offset : 0,
						length : 52,
					),
					$client->messageEntityTonAddress(
						offset : 0,
						length : 54,
					),
				),
				solution_media : $client->messageMediaEmpty(),
			),
			attached_media : $client->messageMediaEmpty(),
		),
		$client->messageMediaDice(
			value : 58,
			emoticon : 'qBNRWko9uJTP7icK',
			game_outcome : $client->messages->emojiGameOutcome(
				seed : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				stake_ton_amount : 2675715852326988468,
				ton_amount : 5828930678659351104,
			),
		),
		$client->messageMediaStory(
			via_mention : true,
			peer : $client->peerUser(
				user_id : -4397546398259537952,
			),
			id : 89,
			story : $client->storyItemDeleted(
				id : 3,
			),
		),
		$client->messageMediaGiveaway(
			only_new_subscribers : true,
			winners_are_visible : true,
			channels : array(-7333313702793144135),
			countries_iso2 : array('lujgxHOkCTqPaVhn'),
			prize_description : '1Jdqsjb79COWkX5K',
			quantity : 56,
			months : 78,
			stars : -6090367082537410155,
			until_date : 85,
		),
		$client->messageMediaGiveawayResults(
			only_new_subscribers : true,
			refunded : true,
			channel_id : 4261009145426467498,
			additional_peers_count : 20,
			launch_msg_id : 62,
			winners_count : 34,
			unclaimed_count : 97,
			winners : array(7563108170695355976),
			months : 38,
			stars : -8520091606352720404,
			prize_description : '43vF6KriRCxMIgD8',
			until_date : 93,
		),
		$client->messageMediaPaidMedia(
			stars_amount : -7247281695584146141,
			extended_media : array(
				$client->messageExtendedMediaPreview(
					w : 52,
					h : 39,
					thumb : $client->photoSizeEmpty(
						type : '3jArlS5cNHYfmGCk',
					),
					video_duration : 8,
				),
				$client->messageExtendedMedia(
					media : $client->messageMediaEmpty(),
				),
			),
		),
		$client->messageMediaToDo(
			todo : $client->todoList(
				others_can_append : true,
				others_can_complete : true,
				title : $client->textWithEntities(
					text : 'cXGVMZgR0iz3Cwl5',
					entities : array(
						$client->messageEntityUnknown(...),
						$client->messageEntityMention(...),
						$client->messageEntityHashtag(...),
						$client->messageEntityBotCommand(...),
						$client->messageEntityUrl(...),
						$client->messageEntityEmail(...),
						$client->messageEntityBold(...),
						$client->messageEntityItalic(...),
						$client->messageEntityCode(...),
						$client->messageEntityPre(...),
						$client->messageEntityTextUrl(...),
						$client->messageEntityMentionName(...),
						$client->inputMessageEntityMentionName(...),
						$client->messageEntityPhone(...),
						$client->messageEntityCashtag(...),
						$client->messageEntityUnderline(...),
						$client->messageEntityStrike(...),
						$client->messageEntityBankCard(...),
						$client->messageEntitySpoiler(...),
						$client->messageEntityCustomEmoji(...),
						$client->messageEntityBlockquote(...),
						$client->messageEntityFormattedDate(...),
						$client->messageEntityDiffInsert(...),
						$client->messageEntityDiffReplace(...),
						$client->messageEntityDiffDelete(...),
						$client->messageEntityTonAddress(...),
					),
				),
				list : array(
					$client->todoItem(
						id : 18,
						title : $client->textWithEntities(...),
					),
				),
			),
			completions : array(
				$client->todoCompletion(
					id : 86,
					completed_by : $client->peerUser(
						user_id : -5774495464317748974,
					),
					date : 89,
				),
			),
		),
		$client->messageMediaVideoStream(
			rtmp_stream : true,
			call : $client->inputGroupCall(
				id : 7029265637103143624,
				access_hash : 8997485826129730788,
			),
		),
		$client->messageMediaWidget(
			is_copy : true,
			can_query : true,
			background_query : true,
			width : 57,
			height : 19,
			payload : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			public_data : 'oClfQ0VYem6Wi1HJ',
			public_data_hash : 1258697078318822674,
			chat_data : 'C8Z5pIhOXYFzMGU4',
			widget_id : 8560682176716202508,
		),
	),
	subscription_period : 69,
	giveaway_post_id : 9,
	stargift : $client->starGift(
		limited : true,
		sold_out : true,
		birthday : true,
		require_premium : true,
		limited_per_user : true,
		peer_color_available : true,
		auction : true,
		new : true,
		id : -3311854613798408335,
		sticker : $client->documentEmpty(
			id : 5359777275009329546,
		),
		stars : 5233567517310701007,
		availability_remains : 38,
		availability_total : 36,
		availability_resale : -2272115337025960656,
		convert_stars : -2309686611200961555,
		first_sale_date : 47,
		last_sale_date : 73,
		upgrade_stars : -5253475901463089210,
		resell_min_stars : -6492019979034275791,
		title : 'l3CzodfvRAbiWxeX',
		released_by : $client->peerUser(
			user_id : -3381143871385170235,
		),
		per_user_total : 21,
		per_user_remains : 35,
		locked_until_date : 53,
		auction_slug : 'hgaOqVl4jvnAUySD',
		gifts_per_round : 97,
		auction_start_date : 0,
		upgrade_variants : 44,
		background : $client->starGiftBackground(
			center_color : 21,
			edge_color : 1,
			text_color : 96,
		),
	),
	floodskip_number : 7,
	starref_commission_permille : 77,
	starref_peer : $client->peerUser(
		user_id : -7505771754314991355,
	),
	starref_amount : $client->starsAmount(
		amount : -9036715597374577563,
		nanos : 32,
	),
	paid_messages : 75,
	premium_gift_months : 9,
	ads_proceeds_from_date : 63,
	ads_proceeds_to_date : 40,
);
```