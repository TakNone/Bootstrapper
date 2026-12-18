# chatInvite

**Description** : *Chat invite info*

**Layer** : 237

```tl
chatInvite#5c9d3702 flags:# channel:flags.0?true broadcast:flags.1?true public:flags.2?true megagroup:flags.3?true request_needed:flags.6?true verified:flags.7?true scam:flags.8?true fake:flags.9?true can_refulfill_subscription:flags.11?true title:string about:flags.5?string photo:Photo participants_count:int participants:flags.4?Vector<User> color:int subscription_pricing:flags.10?StarsSubscriptionPricing subscription_form_id:flags.12?long bot_verification:flags.13?BotVerification = ChatInvite;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **channel** | [`flags.0?true`](type/true) | Whether this is a channel/supergroup or a normal group |
| **broadcast** | [`flags.1?true`](type/true) | Whether this is a channel |
| **public** | [`flags.2?true`](type/true) | Whether this is a public channel/supergroup |
| **megagroup** | [`flags.3?true`](type/true) | Whether this is a supergroup |
| **request_needed** | [`flags.6?true`](type/true) | Whether the join request » must be first approved by an administrator |
| **verified** | [`flags.7?true`](type/true) | Is this chat or channel verified by Telegram? |
| **scam** | [`flags.8?true`](type/true) | This chat is probably a scam |
| **fake** | [`flags.9?true`](type/true) | If set, this chat was reported by many users as a fake or scam: be careful when interacting with it |
| **can_refulfill_subscription** | [`flags.11?true`](type/true) | If set, indicates that the user has already paid for the associated Telegram Star subscriptions » and it hasn't expired yet, so they may re-join the channel using messages.importChatInvite without repeating the payment |
| <mark>title</mark> | [`string`](type/string) | Chat/supergroup/channel title |
| **about** | [`flags.5?string`](type/string) | Description of the group of channel |
| <mark>photo</mark> | [`Photo`](type/Photo) | Chat/supergroup/channel photo |
| <mark>participants_count</mark> | [`int`](type/int) | Participant count |
| **participants** | [`flags.4?Vector<User>`](type/User) | A few of the participants that are in the group |
| <mark>color</mark> | [`int`](type/int) | Profile color palette ID |
| **subscription_pricing** | [`flags.10?StarsSubscriptionPricing`](type/StarsSubscriptionPricing) | For Telegram Star subscriptions », contains the pricing of the subscription the user must activate to join the private channel |
| **subscription_form_id** | [`flags.12?long`](type/long) | For Telegram Star subscriptions », the ID of the payment form for the subscription |
| **bot_verification** | [`flags.13?BotVerification`](type/BotVerification) | Describes a bot verification icon » |

---

## Type

[ChatInvite](type/ChatInvite)

---

## Example

```php
$chatInvite = $client->chatInvite(
	channel : true,
	broadcast : true,
	public : true,
	megagroup : true,
	request_needed : true,
	verified : true,
	scam : true,
	fake : true,
	can_refulfill_subscription : true,
	title : '2ICxbjJ0Z4hLDyct',
	about : 'Ts8SUPHbXfhQYmCG',
	photo : $client->photoEmpty(
		id : 4632110469358396320,
	),
	participants_count : 16,
	participants : array(
		$client->userEmpty(
			id : 7054397570313418340,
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
			id : -8706237627576902444,
			access_hash : -2864976473479845,
			first_name : 'Tak',
			last_name : 'None',
			username : 'TakNone',
			phone : '+1234567890',
			photo : $client->userProfilePhotoEmpty(),
			status : $client->userStatusEmpty(),
			bot_info_version : 37,
			restriction_reason : array(
				$client->restrictionReason(
					platform : 'FCGe2k7VH0xq4cvS',
					reason : '5Op7x8Eqw4yYKlZm',
					text : 'y8gwMiDZK5cQ6XoF',
				),
			),
			bot_inline_placeholder : 'harGW0zRqcl24jmp',
			lang_code : '7SyefTVDQ6Bt8aEh',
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
				max_id : 9,
			),
			color : $client->peerColor(
				color : 77,
				background_emoji_id : 6112531271241368183,
			),
			profile_color : $client->peerColor(
				color : 6,
				background_emoji_id : -3800625899778728778,
			),
			bot_active_users : 54,
			bot_verification_icon : -286782681837046623,
			send_paid_messages_stars : 2688546000785635475,
			linked_community_id : -7441543256451686359,
		),
	),
	color : 51,
	subscription_pricing : $client->starsSubscriptionPricing(
		period : 18,
		amount : 8452928442756229601,
	),
	subscription_form_id : -8428505277585147279,
	bot_verification : $client->botVerification(
		bot_id : 8636434140299757465,
		icon : -3889810158076866102,
		description : $client->textWithEntities(
			text : 'BAlWQdsrkuPtfpCi',
			entities : array(
				$client->messageEntityUnknown(
					offset : 0,
					length : 6,
				),
				$client->messageEntityMention(
					offset : 0,
					length : 33,
				),
				$client->messageEntityHashtag(
					offset : 0,
					length : 73,
				),
				$client->messageEntityBotCommand(
					offset : 0,
					length : 92,
				),
				$client->messageEntityUrl(
					offset : 0,
					length : 24,
				),
				$client->messageEntityEmail(
					offset : 0,
					length : 26,
				),
				$client->messageEntityBold(
					offset : 0,
					length : 89,
				),
				$client->messageEntityItalic(
					offset : 0,
					length : 19,
				),
				$client->messageEntityCode(
					offset : 0,
					length : 94,
				),
				$client->messageEntityPre(
					offset : 0,
					length : 71,
					language : 'LAPY9jiS6Oyz41Ef',
				),
				$client->messageEntityTextUrl(
					offset : 0,
					length : 7,
					url : 'https://docs.liveproto.dev',
				),
				$client->messageEntityMentionName(
					offset : 0,
					length : 85,
					user_id : -6480260644319504336,
				),
				$client->inputMessageEntityMentionName(
					offset : 0,
					length : 96,
					user_id : $client->get_input_user(user : '@TakNone'),
				),
				$client->messageEntityPhone(
					offset : 0,
					length : 26,
				),
				$client->messageEntityCashtag(
					offset : 0,
					length : 33,
				),
				$client->messageEntityUnderline(
					offset : 0,
					length : 100,
				),
				$client->messageEntityStrike(
					offset : 0,
					length : 74,
				),
				$client->messageEntityBankCard(
					offset : 0,
					length : 65,
				),
				$client->messageEntitySpoiler(
					offset : 0,
					length : 40,
				),
				$client->messageEntityCustomEmoji(
					offset : 0,
					length : 7,
					document_id : -93110937970449857,
				),
				$client->messageEntityBlockquote(
					collapsed : true,
					offset : 0,
					length : 55,
				),
				$client->messageEntityFormattedDate(
					relative : true,
					short_time : true,
					long_time : true,
					short_date : true,
					long_date : true,
					day_of_week : true,
					offset : 0,
					length : 89,
					date : 55,
				),
				$client->messageEntityDiffInsert(
					offset : 0,
					length : 5,
				),
				$client->messageEntityDiffReplace(
					offset : 0,
					length : 25,
					old_text : 'Pqkn7yRHtOpZv6Lj',
				),
				$client->messageEntityDiffDelete(
					offset : 0,
					length : 6,
				),
				$client->messageEntityTonAddress(
					offset : 0,
					length : 58,
				),
			),
		),
	),
);
```