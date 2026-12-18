# userFull

**Description** : *Extended user info*

**Layer** : 237

```tl
userFull#12c774ad flags:# blocked:flags.0?true phone_calls_available:flags.4?true phone_calls_private:flags.5?true can_pin_message:flags.7?true has_scheduled:flags.12?true video_calls_available:flags.13?true voice_messages_forbidden:flags.20?true translations_disabled:flags.23?true stories_pinned_available:flags.26?true blocked_my_stories_from:flags.27?true wallpaper_overridden:flags.28?true contact_require_premium:flags.29?true read_dates_private:flags.30?true flags2:# sponsored_enabled:flags2.7?true can_view_revenue:flags2.9?true bot_can_manage_emoji_status:flags2.10?true display_gifts_button:flags2.16?true noforwards_my_enabled:flags2.23?true noforwards_peer_enabled:flags2.24?true unofficial_security_risk:flags2.26?true id:long about:flags.1?string settings:PeerSettings personal_photo:flags.21?Photo profile_photo:flags.2?Photo fallback_photo:flags.22?Photo notify_settings:PeerNotifySettings bot_info:flags.3?BotInfo pinned_msg_id:flags.6?int common_chats_count:int folder_id:flags.11?int ttl_period:flags.14?int theme:flags.15?ChatTheme private_forward_name:flags.16?string bot_group_admin_rights:flags.17?ChatAdminRights bot_broadcast_admin_rights:flags.18?ChatAdminRights wallpaper:flags.24?WallPaper stories:flags.25?PeerStories business_work_hours:flags2.0?BusinessWorkHours business_location:flags2.1?BusinessLocation business_greeting_message:flags2.2?BusinessGreetingMessage business_away_message:flags2.3?BusinessAwayMessage business_intro:flags2.4?BusinessIntro birthday:flags2.5?Birthday personal_channel_id:flags2.6?long personal_channel_message:flags2.6?int stargifts_count:flags2.8?int starref_program:flags2.11?StarRefProgram bot_verification:flags2.12?BotVerification send_paid_messages_stars:flags2.14?long disallowed_gifts:flags2.15?DisallowedGiftsSettings stars_rating:flags2.17?StarsRating stars_my_pending_rating:flags2.18?StarsRating stars_my_pending_rating_date:flags2.18?int main_tab:flags2.20?ProfileTab saved_music:flags2.21?Document note:flags2.22?TextWithEntities bot_manager_id:flags2.25?long wallet_card:flags2.19?wallet.Card share_theme:flags2.27?ShareTheme bot_profile_widget:flags2.28?BotProfileWidget = UserFull;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **blocked** | [`flags.0?true`](type/true) | Whether you have blocked this user |
| **phone_calls_available** | [`flags.4?true`](type/true) | Whether this user can make VoIP calls |
| **phone_calls_private** | [`flags.5?true`](type/true) | Whether this user's privacy settings allow you to call them |
| **can_pin_message** | [`flags.7?true`](type/true) | Whether you can pin messages in the chat with this user, you can do this only for a chat with yourself |
| **has_scheduled** | [`flags.12?true`](type/true) | Whether scheduled messages are available |
| **video_calls_available** | [`flags.13?true`](type/true) | Whether the user can receive video calls |
| **voice_messages_forbidden** | [`flags.20?true`](type/true) | Whether this user doesn't allow sending voice messages in a private chat with them |
| **translations_disabled** | [`flags.23?true`](type/true) | Whether the real-time chat translation popup should be hidden |
| **stories_pinned_available** | [`flags.26?true`](type/true) | Whether this user has some pinned stories |
| **blocked_my_stories_from** | [`flags.27?true`](type/true) | Whether we've blocked this user, preventing them from seeing our stories » |
| **wallpaper_overridden** | [`flags.28?true`](type/true) | Whether the other user has chosen a custom wallpaper for us using messages.setChatWallPaper and the for_both flag, see here » for more info |
| **contact_require_premium** | [`flags.29?true`](type/true) | If set, we cannot write to this user: subscribe to Telegram Premium to get permission to write to this user. To set this flag for ourselves invoke account.setGlobalPrivacySettings, setting the settings.new_noncontact_peers_require_premium flag, see here » for more info |
| **read_dates_private** | [`flags.30?true`](type/true) | If set, we cannot fetch the exact read date of messages we send to this user using messages.getOutboxReadDate.  The exact read date of messages might still be unavailable for other reasons, see here » for more info.  To set this flag for ourselves invoke account.setGlobalPrivacySettings, setting the settings.hide_read_marks flag |
| <del style = 'opacity : 0.4'>flags2</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **sponsored_enabled** | [`flags2.7?true`](type/true) | Whether ads were re-enabled for the current account (only accessible to the currently logged-in user), see here » for more info |
| **can_view_revenue** | [`flags2.9?true`](type/true) | If set, this user can view ad revenue statistics » for this bot |
| **bot_can_manage_emoji_status** | [`flags2.10?true`](type/true) | If set, this is a bot that can change our emoji status » |
| **display_gifts_button** | [`flags2.16?true`](type/true) | If this flag is set for both us and another user (changed through globalPrivacySettings), a gift button should always be displayed in the text field in private chats with the other user: once clicked, the gift UI should be displayed, offering the user options to gift Telegram Premium » subscriptions or Telegram Gifts » |
| **noforwards_my_enabled** | [`flags2.23?true`](type/true) | If set, content protection » was enabled in this private chat by us |
| **noforwards_peer_enabled** | [`flags2.24?true`](type/true) | If set, content protection » was enabled in this private chat by this user |
| **unofficial_security_risk** | [`flags2.26?true`](type/true) | If set, this user uses an unofficial Telegram client, and messages sent to them may be less secure; clients should display a warning in the user's profile |
| <mark>id</mark> | [`long`](type/long) | User ID |
| **about** | [`flags.1?string`](type/string) | Bio of the user |
| <mark>settings</mark> | [`PeerSettings`](type/PeerSettings) | Peer settings |
| **personal_photo** | [`flags.21?Photo`](type/Photo) | Personal profile photo, to be shown instead of profile_photo |
| **profile_photo** | [`flags.2?Photo`](type/Photo) | Profile photo |
| **fallback_photo** | [`flags.22?Photo`](type/Photo) | Fallback profile photo, displayed if no photo is present in profile_photo or personal_photo, due to privacy settings |
| <mark>notify_settings</mark> | [`PeerNotifySettings`](type/PeerNotifySettings) | Notification settings |
| **bot_info** | [`flags.3?BotInfo`](type/BotInfo) | For bots, info about the bot (bot commands, etc) |
| **pinned_msg_id** | [`flags.6?int`](type/int) | Message ID of the last pinned message |
| <mark>common_chats_count</mark> | [`int`](type/int) | Chats in common with this user |
| **folder_id** | [`flags.11?int`](type/int) | Peer folder ID, for more info click here |
| **ttl_period** | [`flags.14?int`](type/int) | Time To Live of all messages in this chat; once a message is this many seconds old, it must be deleted |
| **theme** | [`flags.15?ChatTheme`](type/ChatTheme) | The chat theme associated with this user » |
| **private_forward_name** | [`flags.16?string`](type/string) | Anonymized text to be shown instead of the user's name on forwarded messages |
| **bot_group_admin_rights** | [`flags.17?ChatAdminRights`](type/ChatAdminRights) | A suggested set of administrator rights for the bot, to be shown when adding the bot as admin to a group, see here for more info on how to handle them » |
| **bot_broadcast_admin_rights** | [`flags.18?ChatAdminRights`](type/ChatAdminRights) | A suggested set of administrator rights for the bot, to be shown when adding the bot as admin to a channel, see here for more info on how to handle them » |
| **wallpaper** | [`flags.24?WallPaper`](type/WallPaper) | Wallpaper to use in the private chat with the user |
| **stories** | [`flags.25?PeerStories`](type/PeerStories) | Active stories » |
| **business_work_hours** | [`flags2.0?BusinessWorkHours`](type/BusinessWorkHours) | Telegram Business working hours » |
| **business_location** | [`flags2.1?BusinessLocation`](type/BusinessLocation) | Telegram Business location » |
| **business_greeting_message** | [`flags2.2?BusinessGreetingMessage`](type/BusinessGreetingMessage) | Telegram Business greeting message » |
| **business_away_message** | [`flags2.3?BusinessAwayMessage`](type/BusinessAwayMessage) | Telegram Business away message » |
| **business_intro** | [`flags2.4?BusinessIntro`](type/BusinessIntro) | Specifies a custom Telegram Business profile introduction » |
| **birthday** | [`flags2.5?Birthday`](type/Birthday) | Contains info about the user's birthday » |
| **personal_channel_id** | [`flags2.6?long`](type/long) | ID of the associated personal channel », that should be shown in the profile page |
| **personal_channel_message** | [`flags2.6?int`](type/int) | ID of the latest message of the associated personal channel », that should be previewed in the profile page |
| **stargifts_count** | [`flags2.8?int`](type/int) | Number of gifts the user has chosen to display on their profile |
| **starref_program** | [`flags2.11?StarRefProgram`](type/StarRefProgram) | This bot has an active referral program » |
| **bot_verification** | [`flags2.12?BotVerification`](type/BotVerification) | Describes a bot verification icon » |
| **send_paid_messages_stars** | [`flags2.14?long`](type/long) | If set and bigger than 0, this user has enabled paid messages » and we must pay the specified amount of Stars to send messages to them, see here » for the full flow. If set and equal to 0, the user requires payment in general but we were exempted from paying for any of the reasons specified in the docs » |
| **disallowed_gifts** | [`flags2.15?DisallowedGiftsSettings`](type/DisallowedGiftsSettings) | Disallows the reception of specific gift types |
| **stars_rating** | [`flags2.17?StarsRating`](type/StarsRating) | The user's star rating |
| **stars_my_pending_rating** | [`flags2.18?StarsRating`](type/StarsRating) | Our pending star rating, only visible for ourselves |
| **stars_my_pending_rating_date** | [`flags2.18?int`](type/int) | When the pending star rating will be applied, only visible for ourselves |
| **main_tab** | [`flags2.20?ProfileTab`](type/ProfileTab) | The main tab for the user's profile, see here » for more info |
| **saved_music** | [`flags2.21?Document`](type/Document) | The first song on the music tab of the profile, see here » for more info on the music profile tab |
| **note** | [`flags2.22?TextWithEntities`](type/TextWithEntities) | A private note for this contact, only visible to us; see here » for more info on contact notes |
| **bot_manager_id** | [`flags2.25?long`](type/long) | If this user is a managed bot », the ID of the user or manager bot that manages it |
| **wallet_card** | [`flags2.19?wallet.Card`](type/wallet.Card) | NOTHING |
| **share_theme** | [`flags2.27?ShareTheme`](type/ShareTheme) | NOTHING |
| **bot_profile_widget** | [`flags2.28?BotProfileWidget`](type/BotProfileWidget) | NOTHING |

---

## Type

[UserFull](type/UserFull)

---

## Example

```php
$userFull = $client->userFull(
	blocked : true,
	phone_calls_available : true,
	phone_calls_private : true,
	can_pin_message : true,
	has_scheduled : true,
	video_calls_available : true,
	voice_messages_forbidden : true,
	translations_disabled : true,
	stories_pinned_available : true,
	blocked_my_stories_from : true,
	wallpaper_overridden : true,
	contact_require_premium : true,
	read_dates_private : true,
	sponsored_enabled : true,
	can_view_revenue : true,
	bot_can_manage_emoji_status : true,
	display_gifts_button : true,
	noforwards_my_enabled : true,
	noforwards_peer_enabled : true,
	unofficial_security_risk : true,
	id : 6768568369987902290,
	about : 'VuiRKQ4DLCvrmnS0',
	settings : $client->peerSettings(
		report_spam : true,
		add_contact : true,
		block_contact : true,
		share_contact : true,
		need_contacts_exception : true,
		report_geo : true,
		autoarchived : true,
		invite_members : true,
		request_chat_broadcast : true,
		business_bot_paused : true,
		business_bot_can_reply : true,
		spam : true,
		geo_distance : 81,
		request_chat_title : 'mfe5bRFLAP1wOGK6',
		request_chat_date : 29,
		business_bot_id : -2802738034962960716,
		business_bot_manage_url : 'https://docs.liveproto.dev',
		charge_paid_message_stars : 5352283992476774537,
		registration_month : 'baVHLSWoFXUfmnP7',
		phone_country : '+1234567890',
		name_change_date : 46,
		photo_change_date : 49,
		bot_inviter_id : -1276402552736704334,
		bot_owner_id : -9199598264329261458,
	),
	personal_photo : $client->photoEmpty(
		id : 4144174313724817174,
	),
	profile_photo : $client->photoEmpty(
		id : 4175833421853521874,
	),
	fallback_photo : $client->photoEmpty(
		id : -8727892477096060083,
	),
	notify_settings : $client->peerNotifySettings(
		show_previews : false,
		silent : false,
		mute_until : 90,
		ios_sound : $client->notificationSoundDefault(),
		android_sound : $client->notificationSoundDefault(),
		other_sound : $client->notificationSoundDefault(),
		stories_muted : true,
		stories_hide_sender : false,
		stories_ios_sound : $client->notificationSoundDefault(),
		stories_android_sound : $client->notificationSoundDefault(),
		stories_other_sound : $client->notificationSoundDefault(),
	),
	bot_info : $client->botInfo(
		has_preview_medias : true,
		user_id : -3421295677118699042,
		description : 'W3UX9GCABtHRiVod',
		description_photo : $client->photoEmpty(
			id : 6815532777797373058,
		),
		description_document : $client->documentEmpty(
			id : -5146286814359431040,
		),
		commands : array(
			$client->botCommand(
				ephemeral : true,
				command : 'jX8rDmL9WI1RkKUJ',
				description : 'uLzJ2gKPXCRoMmH1',
			),
		),
		menu_button : $client->botMenuButtonDefault(),
		privacy_policy_url : 'https://docs.liveproto.dev',
		app_settings : $client->botAppSettings(
			placeholder_path : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			background_color : 15,
			background_dark_color : 70,
			header_color : 32,
			header_dark_color : 53,
		),
		verifier_settings : $client->botVerifierSettings(
			can_modify_custom_description : true,
			icon : 7970655101795185342,
			company : 'ZKCES5Md23vGfjPI',
			custom_description : $client->textWithEntities(
				text : 'bAOkoE41vlaBT9Dm',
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
		),
	),
	pinned_msg_id : 34,
	common_chats_count : 99,
	folder_id : 11,
	ttl_period : 21,
	theme : $client->chatTheme(
		emoticon : 'bqmXfRkEw3JtAcdC',
	),
	private_forward_name : 'fwDCzu8pnYePJTWy',
	bot_group_admin_rights : $client->chatAdminRights(
		change_info : true,
		post_messages : true,
		edit_messages : true,
		delete_messages : true,
		ban_users : true,
		invite_users : true,
		pin_messages : true,
		add_admins : true,
		anonymous : true,
		manage_call : true,
		other : true,
		manage_topics : true,
		post_stories : true,
		edit_stories : true,
		delete_stories : true,
		manage_direct_messages : true,
		manage_ranks : true,
		manage_linked_peers : true,
		manage_welcome_messages : true,
	),
	bot_broadcast_admin_rights : $client->chatAdminRights(
		change_info : true,
		post_messages : true,
		edit_messages : true,
		delete_messages : true,
		ban_users : true,
		invite_users : true,
		pin_messages : true,
		add_admins : true,
		anonymous : true,
		manage_call : true,
		other : true,
		manage_topics : true,
		post_stories : true,
		edit_stories : true,
		delete_stories : true,
		manage_direct_messages : true,
		manage_ranks : true,
		manage_linked_peers : true,
		manage_welcome_messages : true,
	),
	wallpaper : $client->wallPaper(
		id : -76749319635991005,
		creator : true,
		default : true,
		pattern : true,
		dark : true,
		access_hash : 4513625206350371689,
		slug : 'nFo19804dAVmervh',
		document : $client->documentEmpty(
			id : -3827156322018402423,
		),
		settings : $client->wallPaperSettings(
			blur : true,
			motion : true,
			background_color : 15,
			second_background_color : 43,
			third_background_color : 16,
			fourth_background_color : 86,
			intensity : 41,
			rotation : 97,
			emoticon : 'JRLGYfyj0dMEWVxo',
		),
	),
	stories : $client->peerStories(
		peer : $client->peerUser(
			user_id : -7791920735460427605,
		),
		max_read_id : 18,
		stories : array(
			$client->storyItemDeleted(
				id : 11,
			),
			$client->storyItemSkipped(
				close_friends : true,
				live : true,
				id : 60,
				date : 85,
				expire_date : 95,
			),
			$client->storyItem(
				pinned : true,
				public : true,
				close_friends : true,
				min : true,
				noforwards : true,
				edited : true,
				contacts : true,
				selected_contacts : true,
				out : true,
				id : 41,
				date : 94,
				from_id : $client->peerUser(
					user_id : 3809126341385155879,
				),
				fwd_from : $client->storyFwdHeader(
					modified : true,
					from : $client->peerUser(...),
					from_name : '42oDNxALtuUjOp83',
					story_id : 73,
				),
				expire_date : 17,
				caption : 'qXQ3vxRkmIGpufFs',
				entities : array(
					$client->messageEntityUnknown(
						offset : 0,
						length : 98,
					),
					$client->messageEntityMention(
						offset : 0,
						length : 64,
					),
					$client->messageEntityHashtag(
						offset : 0,
						length : 7,
					),
					$client->messageEntityBotCommand(
						offset : 0,
						length : 54,
					),
					$client->messageEntityUrl(
						offset : 0,
						length : 6,
					),
					$client->messageEntityEmail(
						offset : 0,
						length : 24,
					),
					$client->messageEntityBold(
						offset : 0,
						length : 63,
					),
					$client->messageEntityItalic(
						offset : 0,
						length : 93,
					),
					$client->messageEntityCode(
						offset : 0,
						length : 42,
					),
					$client->messageEntityPre(
						offset : 0,
						length : 75,
						language : 'pYad2XTWDg84Js5i',
					),
					$client->messageEntityTextUrl(
						offset : 0,
						length : 18,
						url : 'https://docs.liveproto.dev',
					),
					$client->messageEntityMentionName(
						offset : 0,
						length : 11,
						user_id : 5785867917107763703,
					),
					$client->inputMessageEntityMentionName(
						offset : 0,
						length : 4,
						user_id : $client->get_input_user(user : '@TakNone'),
					),
					$client->messageEntityPhone(
						offset : 0,
						length : 62,
					),
					$client->messageEntityCashtag(
						offset : 0,
						length : 30,
					),
					$client->messageEntityUnderline(
						offset : 0,
						length : 76,
					),
					$client->messageEntityStrike(
						offset : 0,
						length : 74,
					),
					$client->messageEntityBankCard(
						offset : 0,
						length : 99,
					),
					$client->messageEntitySpoiler(
						offset : 0,
						length : 23,
					),
					$client->messageEntityCustomEmoji(
						offset : 0,
						length : 28,
						document_id : 5191537705642410361,
					),
					$client->messageEntityBlockquote(
						collapsed : true,
						offset : 0,
						length : 5,
					),
					$client->messageEntityFormattedDate(
						relative : true,
						short_time : true,
						long_time : true,
						short_date : true,
						long_date : true,
						day_of_week : true,
						offset : 0,
						length : 65,
						date : 80,
					),
					$client->messageEntityDiffInsert(
						offset : 0,
						length : 83,
					),
					$client->messageEntityDiffReplace(
						offset : 0,
						length : 36,
						old_text : 'Vu9nNHlWAyzi1pkJ',
					),
					$client->messageEntityDiffDelete(
						offset : 0,
						length : 36,
					),
					$client->messageEntityTonAddress(
						offset : 0,
						length : 72,
					),
				),
				media : $client->messageMediaEmpty(),
				media_areas : array(
					$client->mediaAreaVenue(
						coordinates : $client->mediaAreaCoordinates(...),
						geo : $client->geoPointEmpty(...),
						title : 'Utn1HsIDw2huWpFS',
						address : '5MltCGZYBnAFs07J',
						provider : 'ahusPDGnrijBJteW',
						venue_id : 'cribTswF1WoIYeBC',
						venue_type : '6NGX2B0ErfTqZYbk',
					),
					$client->inputMediaAreaVenue(
						coordinates : $client->mediaAreaCoordinates(...),
						query_id : -5780739596557550851,
						result_id : '04nRIvs1C37DqoOE',
					),
					$client->mediaAreaGeoPoint(
						coordinates : $client->mediaAreaCoordinates(...),
						geo : $client->geoPointEmpty(...),
						address : $client->geoPointAddress(...),
					),
					$client->mediaAreaSuggestedReaction(
						dark : true,
						flipped : true,
						coordinates : $client->mediaAreaCoordinates(...),
						reaction : $client->reactionEmpty(...),
					),
					$client->mediaAreaChannelPost(
						coordinates : $client->mediaAreaCoordinates(...),
						channel_id : 1936565861698744601,
						msg_id : 75,
					),
					$client->inputMediaAreaChannelPost(
						coordinates : $client->mediaAreaCoordinates(...),
						channel : $client->get_input_channel(channel : '@LiveProto'),
						msg_id : 76,
					),
					$client->mediaAreaUrl(
						coordinates : $client->mediaAreaCoordinates(...),
						url : 'https://docs.liveproto.dev',
					),
					$client->mediaAreaWeather(
						coordinates : $client->mediaAreaCoordinates(...),
						emoji : 'SfWv0CNuG7jJD4tq',
						temperature_c : 623909.322265625,
						color : 68,
					),
					$client->mediaAreaStarGift(
						coordinates : $client->mediaAreaCoordinates(...),
						slug : '6Szea4BKJlNFvC91',
					),
				),
				privacy : array(
					$client->privacyValueAllowContacts(),
					$client->privacyValueAllowAll(),
					$client->privacyValueAllowUsers(
						users : array(8854884939953684921),
					),
					$client->privacyValueDisallowContacts(),
					$client->privacyValueDisallowAll(),
					$client->privacyValueDisallowUsers(
						users : array(-4098020920875092125),
					),
					$client->privacyValueAllowChatParticipants(
						chats : array(-1005924128499989644),
					),
					$client->privacyValueDisallowChatParticipants(
						chats : array(6013303654607127723),
					),
					$client->privacyValueAllowCloseFriends(),
					$client->privacyValueAllowPremium(),
					$client->privacyValueAllowBots(),
					$client->privacyValueDisallowBots(),
				),
				views : $client->storyViews(
					has_viewers : true,
					views_count : 93,
					forwards_count : 93,
					reactions : array(
						$client->reactionCount(...),
					),
					reactions_count : 34,
					recent_viewers : array(7979358040709738337),
				),
				sent_reaction : $client->reactionEmpty(),
				albums : array(93),
				music : $client->documentEmpty(
					id : -4518664735474067270,
				),
			),
		),
	),
	business_work_hours : $client->businessWorkHours(
		open_now : true,
		timezone_id : 'WJKBVh3zaZgeHvkX',
		weekly_open : array(
			$client->businessWeeklyOpen(
				start_minute : 1,
				end_minute : 59,
			),
		),
	),
	business_location : $client->businessLocation(
		geo_point : $client->geoPointEmpty(),
		address : 'HJVM2DKLksAg6EfP',
	),
	business_greeting_message : $client->businessGreetingMessage(
		shortcut_id : 0,
		recipients : $client->businessRecipients(
			existing_chats : true,
			new_chats : true,
			contacts : true,
			non_contacts : true,
			exclude_selected : true,
			users : array(-6280231257181688503),
		),
		no_activity_days : 11,
	),
	business_away_message : $client->businessAwayMessage(
		offline_only : true,
		shortcut_id : 0,
		schedule : $client->businessAwayMessageScheduleAlways(),
		recipients : $client->businessRecipients(
			existing_chats : true,
			new_chats : true,
			contacts : true,
			non_contacts : true,
			exclude_selected : true,
			users : array(59751449973431600),
		),
	),
	business_intro : $client->businessIntro(
		title : '4h2QsDuOMY7zeG0o',
		description : '7XAwx5N0Q9adSbCM',
		sticker : $client->documentEmpty(
			id : 3949470816670113393,
		),
	),
	birthday : $client->birthday(
		day : 66,
		month : 86,
		year : 25,
	),
	personal_channel_id : 6312201257174162955,
	personal_channel_message : 96,
	stargifts_count : 10,
	starref_program : $client->starRefProgram(
		bot_id : -3864597697482224366,
		commission_permille : 12,
		duration_months : 42,
		end_date : 32,
		daily_revenue_per_user : $client->starsAmount(
			amount : -4013948962415639530,
			nanos : 54,
		),
	),
	bot_verification : $client->botVerification(
		bot_id : -3241383867959884241,
		icon : 1489100405575445099,
		description : $client->textWithEntities(
			text : 'MYGDzrfEmTNeJRwW',
			entities : array(
				$client->messageEntityUnknown(
					offset : 0,
					length : 5,
				),
				$client->messageEntityMention(
					offset : 0,
					length : 3,
				),
				$client->messageEntityHashtag(
					offset : 0,
					length : 75,
				),
				$client->messageEntityBotCommand(
					offset : 0,
					length : 31,
				),
				$client->messageEntityUrl(
					offset : 0,
					length : 49,
				),
				$client->messageEntityEmail(
					offset : 0,
					length : 18,
				),
				$client->messageEntityBold(
					offset : 0,
					length : 53,
				),
				$client->messageEntityItalic(
					offset : 0,
					length : 67,
				),
				$client->messageEntityCode(
					offset : 0,
					length : 100,
				),
				$client->messageEntityPre(
					offset : 0,
					length : 63,
					language : '4qB6ASEZNGawMFYV',
				),
				$client->messageEntityTextUrl(
					offset : 0,
					length : 58,
					url : 'https://docs.liveproto.dev',
				),
				$client->messageEntityMentionName(
					offset : 0,
					length : 48,
					user_id : -6434857715620766918,
				),
				$client->inputMessageEntityMentionName(
					offset : 0,
					length : 7,
					user_id : $client->get_input_user(user : '@TakNone'),
				),
				$client->messageEntityPhone(
					offset : 0,
					length : 51,
				),
				$client->messageEntityCashtag(
					offset : 0,
					length : 61,
				),
				$client->messageEntityUnderline(
					offset : 0,
					length : 28,
				),
				$client->messageEntityStrike(
					offset : 0,
					length : 91,
				),
				$client->messageEntityBankCard(
					offset : 0,
					length : 51,
				),
				$client->messageEntitySpoiler(
					offset : 0,
					length : 9,
				),
				$client->messageEntityCustomEmoji(
					offset : 0,
					length : 74,
					document_id : 2389962925175905586,
				),
				$client->messageEntityBlockquote(
					collapsed : true,
					offset : 0,
					length : 8,
				),
				$client->messageEntityFormattedDate(
					relative : true,
					short_time : true,
					long_time : true,
					short_date : true,
					long_date : true,
					day_of_week : true,
					offset : 0,
					length : 47,
					date : 29,
				),
				$client->messageEntityDiffInsert(
					offset : 0,
					length : 59,
				),
				$client->messageEntityDiffReplace(
					offset : 0,
					length : 98,
					old_text : 'HzXdSTPkQRM7j0xb',
				),
				$client->messageEntityDiffDelete(
					offset : 0,
					length : 16,
				),
				$client->messageEntityTonAddress(
					offset : 0,
					length : 37,
				),
			),
		),
	),
	send_paid_messages_stars : -2972102134194764315,
	disallowed_gifts : $client->disallowedGiftsSettings(
		disallow_unlimited_stargifts : true,
		disallow_limited_stargifts : true,
		disallow_unique_stargifts : true,
		disallow_premium_gifts : true,
		disallow_stargifts_from_channels : true,
	),
	stars_rating : $client->starsRating(
		level : 46,
		current_level_stars : 8455907748105808288,
		stars : -2325723338090268530,
		next_level_stars : -8168374595050575222,
	),
	stars_my_pending_rating : $client->starsRating(
		level : 26,
		current_level_stars : -3642295147395013207,
		stars : 5498546089326962794,
		next_level_stars : 7902051832284953791,
	),
	stars_my_pending_rating_date : 44,
	main_tab : $client->profileTabPosts(),
	saved_music : $client->documentEmpty(
		id : 6098189329716831633,
	),
	note : $client->textWithEntities(
		text : 'BYxsqQdfmh5pLlyz',
		entities : array(
			$client->messageEntityUnknown(
				offset : 0,
				length : 100,
			),
			$client->messageEntityMention(
				offset : 0,
				length : 38,
			),
			$client->messageEntityHashtag(
				offset : 0,
				length : 60,
			),
			$client->messageEntityBotCommand(
				offset : 0,
				length : 92,
			),
			$client->messageEntityUrl(
				offset : 0,
				length : 35,
			),
			$client->messageEntityEmail(
				offset : 0,
				length : 75,
			),
			$client->messageEntityBold(
				offset : 0,
				length : 15,
			),
			$client->messageEntityItalic(
				offset : 0,
				length : 73,
			),
			$client->messageEntityCode(
				offset : 0,
				length : 43,
			),
			$client->messageEntityPre(
				offset : 0,
				length : 75,
				language : 'jTxFz0cOmiHEtl3J',
			),
			$client->messageEntityTextUrl(
				offset : 0,
				length : 81,
				url : 'https://docs.liveproto.dev',
			),
			$client->messageEntityMentionName(
				offset : 0,
				length : 14,
				user_id : 4085089994234138721,
			),
			$client->inputMessageEntityMentionName(
				offset : 0,
				length : 17,
				user_id : $client->get_input_user(user : '@TakNone'),
			),
			$client->messageEntityPhone(
				offset : 0,
				length : 11,
			),
			$client->messageEntityCashtag(
				offset : 0,
				length : 1,
			),
			$client->messageEntityUnderline(
				offset : 0,
				length : 58,
			),
			$client->messageEntityStrike(
				offset : 0,
				length : 41,
			),
			$client->messageEntityBankCard(
				offset : 0,
				length : 90,
			),
			$client->messageEntitySpoiler(
				offset : 0,
				length : 5,
			),
			$client->messageEntityCustomEmoji(
				offset : 0,
				length : 88,
				document_id : -2549819516012219267,
			),
			$client->messageEntityBlockquote(
				collapsed : true,
				offset : 0,
				length : 12,
			),
			$client->messageEntityFormattedDate(
				relative : true,
				short_time : true,
				long_time : true,
				short_date : true,
				long_date : true,
				day_of_week : true,
				offset : 0,
				length : 95,
				date : 26,
			),
			$client->messageEntityDiffInsert(
				offset : 0,
				length : 76,
			),
			$client->messageEntityDiffReplace(
				offset : 0,
				length : 99,
				old_text : 'HP6EaFjJGoBykcOU',
			),
			$client->messageEntityDiffDelete(
				offset : 0,
				length : 92,
			),
			$client->messageEntityTonAddress(
				offset : 0,
				length : 40,
			),
		),
	),
	bot_manager_id : -1831102728667369673,
	wallet_card : $client->wallet->card(
		stickers : array(
			$client->wallet->cardSticker(
				coordinates : $client->mediaAreaCoordinates(
					x : -1266326.634765625,
					y : 1874388.9033203125,
					w : -1602981.8349609375,
					h : -398030.25,
					rotation : -268677.103515625,
					radius : 284759.6171875,
				),
				nft : $client->wallet->nftItem(
					collection_address : 'e13AHYn8aEKp9VCq',
					address : 'SqRs2lTJ1KPgUxi0',
					owner_address : 'IBXQ2GzuqbmkpRK5',
					index : '15SAQ6vDsRleNPaw',
					name : 'YvloQ1gDNyeESwt9',
					description : 'edINl93juOVp5wEh',
					image : $client->webDocument(...),
					image_small : $client->webDocument(...),
					content_url : $client->webDocument(...),
					lottie : $client->webDocument(...),
					attributes : array(
						$client->wallet->nftAttribute(...),
					),
					extra : $client->dataJSON(...),
					gift : $client->starGift(...),
				),
			),
		),
		bg_nft_item : $client->wallet->nftItem(
			collection_address : '5Eg6RiCwaK7Jn0bG',
			address : 'HyLrGx8zXjvMqnUu',
			owner_address : 'RnKekBzqXdILubJQ',
			index : 'DHPpQiK4I13yqRZk',
			name : 'lniJhZA63gB8maFj',
			description : '3qgpKxXSdQmV7U4o',
			image : $client->webDocument(
				url : 'https://docs.liveproto.dev',
				access_hash : 7392139923133859137,
				size : 82,
				mime_type : 'v0SHuFn4fA5cdXEL',
				attributes : array(
					$client->documentAttributeImageSize(...),
					$client->documentAttributeAnimated(...),
					$client->documentAttributeSticker(...),
					$client->documentAttributeVideo(...),
					$client->documentAttributeAudio(...),
					$client->documentAttributeFilename(...),
					$client->documentAttributeHasStickers(...),
					$client->documentAttributeCustomEmoji(...),
				),
			),
			image_small : $client->webDocument(
				url : 'https://docs.liveproto.dev',
				access_hash : -200959503180782124,
				size : 21,
				mime_type : 'D9JFNpZemUhQAgvj',
				attributes : array(
					$client->documentAttributeImageSize(...),
					$client->documentAttributeAnimated(...),
					$client->documentAttributeSticker(...),
					$client->documentAttributeVideo(...),
					$client->documentAttributeAudio(...),
					$client->documentAttributeFilename(...),
					$client->documentAttributeHasStickers(...),
					$client->documentAttributeCustomEmoji(...),
				),
			),
			content_url : $client->webDocument(
				url : 'https://docs.liveproto.dev',
				access_hash : -6689781543403480062,
				size : 100,
				mime_type : 'hZfXQORJ3DTSIFY9',
				attributes : array(
					$client->documentAttributeImageSize(...),
					$client->documentAttributeAnimated(...),
					$client->documentAttributeSticker(...),
					$client->documentAttributeVideo(...),
					$client->documentAttributeAudio(...),
					$client->documentAttributeFilename(...),
					$client->documentAttributeHasStickers(...),
					$client->documentAttributeCustomEmoji(...),
				),
			),
			lottie : $client->webDocument(
				url : 'https://docs.liveproto.dev',
				access_hash : -6300066896264862915,
				size : 41,
				mime_type : 'Xw3MNvzCt4R6Dl52',
				attributes : array(
					$client->documentAttributeImageSize(...),
					$client->documentAttributeAnimated(...),
					$client->documentAttributeSticker(...),
					$client->documentAttributeVideo(...),
					$client->documentAttributeAudio(...),
					$client->documentAttributeFilename(...),
					$client->documentAttributeHasStickers(...),
					$client->documentAttributeCustomEmoji(...),
				),
			),
			attributes : array(
				$client->wallet->nftAttribute(
					trait_type : 'SatmkvnRW9V8zO2Z',
					value : 'fvCVNjiQBhUDSYtE',
				),
			),
			extra : $client->dataJSON(
				data : 'MZGkT9jBzO8V3QPw',
			),
			gift : $client->starGift(
				limited : true,
				sold_out : true,
				birthday : true,
				require_premium : true,
				limited_per_user : true,
				peer_color_available : true,
				auction : true,
				new : true,
				id : 1430925083648248856,
				sticker : $client->documentEmpty(...),
				stars : -1892735083623079209,
				availability_remains : 24,
				availability_total : 45,
				availability_resale : -6237036852790384527,
				convert_stars : 5797136317345788609,
				first_sale_date : 23,
				last_sale_date : 40,
				upgrade_stars : -2725582269691028961,
				resell_min_stars : 8359205703384107973,
				title : 'TOrhKMmsIQfUWRl5',
				released_by : $client->peerUser(...),
				per_user_total : 20,
				per_user_remains : 81,
				locked_until_date : 50,
				auction_slug : 't6Rq9c2ozKEbAG34',
				gifts_per_round : 87,
				auction_start_date : 14,
				upgrade_variants : 77,
				background : $client->starGiftBackground(...),
			),
		),
		address : '8EFYmpcvDuhdKe9R',
		balance : -5962340872941114379,
	),
	share_theme : $client->shareThemeDefault(),
	bot_profile_widget : $client->botProfileWidget(
		can_query : true,
		background_query : true,
		payload : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
		public_data : 'G59B2pNcjqSEOeQC',
		public_data_hash : 6593255039698635828,
		chat_data : 'iTPWeoKJt42yMUld',
	),
);
```