# updateBotGuestChatQuery

**Description** : *Sent to guest bots &raquo; when a user invokes the bot as a guest in a chat\. The bot should reply by invoking messages\.setBotGuestChatResult, see here &raquo; for more info*

**Layer** : 237

```tl
updateBotGuestChatQuery#cdd4093d flags:# query_id:long message:Message reference_messages:flags.0?Vector<Message> qts:int = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>query_id</mark> | [`long`](type/long) | Query identifier, to be passed to messages.setBotGuestChatResult when replying |
| <mark>message</mark> | [`Message`](type/Message) | The message that triggered the query |
| **reference_messages** | [`flags.0?Vector<Message>`](type/Message) | Additional context messages referenced by the triggering message (for example replied-to messages) |
| <mark>qts</mark> | [`int`](type/int) | Persistent timestamp (qts) of the update, used by bots to receive updates of this type |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateBotGuestChatQuery(
	query_id : 8673280261493086930,
	message : $client->messageEmpty(
		id : 62,
		peer_id : $client->peerUser(
			user_id : -7539223839185653772,
		),
	),
	reference_messages : array(
		$client->messageEmpty(
			id : 64,
			peer_id : $client->peerUser(
				user_id : 2405605710551342531,
			),
		),
		$client->message(
			out : true,
			mentioned : true,
			media_unread : true,
			silent : true,
			post : true,
			from_scheduled : true,
			legacy : true,
			edit_hide : true,
			pinned : true,
			noforwards : true,
			invert_media : true,
			offline : true,
			video_processing_pending : true,
			paid_suggested_post_stars : true,
			paid_suggested_post_ton : true,
			id : 38,
			from_id : $client->peerUser(
				user_id : 243632680845185354,
			),
			from_boosts_applied : 29,
			from_rank : 'rnB8Ao1gwPiSqjb0',
			peer_id : $client->peerUser(
				user_id : -7910961550214667934,
			),
			saved_peer_id : $client->peerUser(
				user_id : -922481367287669898,
			),
			fwd_from : $client->messageFwdHeader(
				imported : true,
				saved_out : true,
				from_id : $client->peerUser(
					user_id : 7610093420131594919,
				),
				from_name : 'Zu2XBMjOcl35h4fr',
				date : 86,
				channel_post : 55,
				post_author : 'gsfCXkYyLnWTvitm',
				saved_from_peer : $client->peerUser(
					user_id : -4164560804596563740,
				),
				saved_from_msg_id : 52,
				saved_from_id : $client->peerUser(
					user_id : 352029952089523353,
				),
				saved_from_name : 'QpASac7XgowIE8F1',
				saved_date : 2,
				psa_type : 'XmjuZs2EUKInvOMJ',
			),
			via_bot_id : 830963459817929421,
			via_business_bot_id : 8587522885121619216,
			guestchat_via_from : $client->peerUser(
				user_id : 3850700710852473731,
			),
			reply_to : $client->messageReplyHeader(
				reply_to_scheduled : true,
				forum_topic : true,
				quote : true,
				reply_to_ephemeral : true,
				reply_to_msg_id : 13,
				reply_to_peer_id : $client->peerUser(
					user_id : -3646135586121696007,
				),
				reply_from : $client->messageFwdHeader(
					imported : true,
					saved_out : true,
					from_id : $client->peerUser(...),
					from_name : 'BPSspR1wqcmMtl5x',
					date : 90,
					channel_post : 56,
					post_author : 'vs95XGgZhm7FAjrI',
					saved_from_peer : $client->peerUser(...),
					saved_from_msg_id : 0,
					saved_from_id : $client->peerUser(...),
					saved_from_name : 'usTaGpgcFfIvYrxJ',
					saved_date : 48,
					psa_type : 'xS6G0Nwe1h4Vb2QW',
				),
				reply_media : $client->messageMediaEmpty(),
				reply_to_top_id : 52,
				quote_text : 'ILtazyRHEsBDcZrk',
				quote_entities : array(
					$client->messageEntityUnknown(
						offset : 0,
						length : 22,
					),
					$client->messageEntityMention(
						offset : 0,
						length : 17,
					),
					$client->messageEntityHashtag(
						offset : 0,
						length : 48,
					),
					$client->messageEntityBotCommand(
						offset : 0,
						length : 41,
					),
					$client->messageEntityUrl(
						offset : 0,
						length : 40,
					),
					$client->messageEntityEmail(
						offset : 0,
						length : 85,
					),
					$client->messageEntityBold(
						offset : 0,
						length : 15,
					),
					$client->messageEntityItalic(
						offset : 0,
						length : 83,
					),
					$client->messageEntityCode(
						offset : 0,
						length : 74,
					),
					$client->messageEntityPre(
						offset : 0,
						length : 21,
						language : 'zKVDb2ogY7PCM3Xn',
					),
					$client->messageEntityTextUrl(
						offset : 0,
						length : 39,
						url : 'https://docs.liveproto.dev',
					),
					$client->messageEntityMentionName(
						offset : 0,
						length : 8,
						user_id : -4582911999323840185,
					),
					$client->inputMessageEntityMentionName(
						offset : 0,
						length : 66,
						user_id : $client->get_input_user(user : '@TakNone'),
					),
					$client->messageEntityPhone(
						offset : 0,
						length : 5,
					),
					$client->messageEntityCashtag(
						offset : 0,
						length : 38,
					),
					$client->messageEntityUnderline(
						offset : 0,
						length : 28,
					),
					$client->messageEntityStrike(
						offset : 0,
						length : 68,
					),
					$client->messageEntityBankCard(
						offset : 0,
						length : 74,
					),
					$client->messageEntitySpoiler(
						offset : 0,
						length : 5,
					),
					$client->messageEntityCustomEmoji(
						offset : 0,
						length : 53,
						document_id : 5983775710786721625,
					),
					$client->messageEntityBlockquote(
						collapsed : true,
						offset : 0,
						length : 47,
					),
					$client->messageEntityFormattedDate(
						relative : true,
						short_time : true,
						long_time : true,
						short_date : true,
						long_date : true,
						day_of_week : true,
						offset : 0,
						length : 40,
						date : 15,
					),
					$client->messageEntityDiffInsert(
						offset : 0,
						length : 53,
					),
					$client->messageEntityDiffReplace(
						offset : 0,
						length : 41,
						old_text : 'qBojfnabdhpA0Ulk',
					),
					$client->messageEntityDiffDelete(
						offset : 0,
						length : 98,
					),
					$client->messageEntityTonAddress(
						offset : 0,
						length : 92,
					),
				),
				quote_offset : 95,
				todo_item_id : 13,
				poll_option : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				quote_rich : array(
					$client->textEmpty(),
					$client->textPlain(
						text : 'zeYDcUyNnRTIAfSE',
					),
					$client->textBold(
						text : $client->textEmpty(...),
					),
					$client->textItalic(
						text : $client->textEmpty(...),
					),
					$client->textUnderline(
						text : $client->textEmpty(...),
					),
					$client->textStrike(
						text : $client->textEmpty(...),
					),
					$client->textFixed(
						text : $client->textEmpty(...),
					),
					$client->textUrl(
						text : $client->textEmpty(...),
						url : 'https://docs.liveproto.dev',
						webpage_id : -8999693099609480834,
					),
					$client->textEmail(
						text : $client->textEmpty(...),
						email : 'reply@liveproto.dev',
					),
					$client->textConcat(
						texts : array(
							$client->textEmpty(...),
							$client->textPlain(...),
							$client->textBold(...),
							$client->textItalic(...),
							$client->textUnderline(...),
							$client->textStrike(...),
							$client->textFixed(...),
							$client->textUrl(...),
							$client->textEmail(...),
							$client->textConcat(...),
							$client->textSubscript(...),
							$client->textSuperscript(...),
							$client->textMarked(...),
							$client->textPhone(...),
							$client->textImage(...),
							$client->textAnchor(...),
							$client->textMath(...),
							$client->textCustomEmoji(...),
							$client->textSpoiler(...),
							$client->textMention(...),
							$client->textHashtag(...),
							$client->textBotCommand(...),
							$client->textCashtag(...),
							$client->textAutoUrl(...),
							$client->textAutoEmail(...),
							$client->textAutoPhone(...),
							$client->textBankCard(...),
							$client->textMentionName(...),
							$client->textDate(...),
							$client->textDiff(...),
							$client->textButton(...),
							$client->textTonAddress(...),
						),
					),
					$client->textSubscript(
						text : $client->textEmpty(...),
					),
					$client->textSuperscript(
						text : $client->textEmpty(...),
					),
					$client->textMarked(
						text : $client->textEmpty(...),
					),
					$client->textPhone(
						text : $client->textEmpty(...),
						phone : '+1234567890',
					),
					$client->textImage(
						document_id : -6526496662869851899,
						w : 73,
						h : 97,
					),
					$client->textAnchor(
						text : $client->textEmpty(...),
						name : 'WHbfBOqAhS3gGTwi',
					),
					$client->textMath(
						source : '89Rn5TujY374Lvqx',
					),
					$client->textCustomEmoji(
						document_id : -3656038634402150393,
						alt : 'YdngwaN7Zu0Dzmj4',
					),
					$client->textSpoiler(
						text : $client->textEmpty(...),
					),
					$client->textMention(
						text : $client->textEmpty(...),
					),
					$client->textHashtag(
						text : $client->textEmpty(...),
					),
					$client->textBotCommand(
						text : $client->textEmpty(...),
					),
					$client->textCashtag(
						text : $client->textEmpty(...),
					),
					$client->textAutoUrl(
						text : $client->textEmpty(...),
					),
					$client->textAutoEmail(
						text : $client->textEmpty(...),
					),
					$client->textAutoPhone(
						text : $client->textEmpty(...),
					),
					$client->textBankCard(
						text : $client->textEmpty(...),
					),
					$client->textMentionName(
						text : $client->textEmpty(...),
						user_id : 743505134245549376,
					),
					$client->textDate(
						relative : true,
						short_time : true,
						long_time : true,
						short_date : true,
						long_date : true,
						day_of_week : true,
						text : $client->textEmpty(...),
						date : 5,
					),
					$client->textDiff(
						text : $client->textEmpty(...),
						old_text : $client->textEmpty(...),
					),
					$client->textButton(
						text : $client->textEmpty(...),
						type : $client->inlineButtonTypeUrl(...),
						style : $client->richButtonStyle(...),
					),
					$client->textTonAddress(
						text : $client->textEmpty(...),
					),
				),
			),
			date : 20,
			message : 'iCsmtRp5NuUXJbvK',
			media : $client->messageMediaEmpty(),
			reply_markup : $client->replyKeyboardHide(
				selective : true,
			),
			entities : array(
				$client->messageEntityUnknown(
					offset : 0,
					length : 50,
				),
				$client->messageEntityMention(
					offset : 0,
					length : 61,
				),
				$client->messageEntityHashtag(
					offset : 0,
					length : 5,
				),
				$client->messageEntityBotCommand(
					offset : 0,
					length : 19,
				),
				$client->messageEntityUrl(
					offset : 0,
					length : 70,
				),
				$client->messageEntityEmail(
					offset : 0,
					length : 84,
				),
				$client->messageEntityBold(
					offset : 0,
					length : 81,
				),
				$client->messageEntityItalic(
					offset : 0,
					length : 25,
				),
				$client->messageEntityCode(
					offset : 0,
					length : 91,
				),
				$client->messageEntityPre(
					offset : 0,
					length : 10,
					language : 'Lin4Y1fT0sdrWyJm',
				),
				$client->messageEntityTextUrl(
					offset : 0,
					length : 92,
					url : 'https://docs.liveproto.dev',
				),
				$client->messageEntityMentionName(
					offset : 0,
					length : 15,
					user_id : -2894405091011271651,
				),
				$client->inputMessageEntityMentionName(
					offset : 0,
					length : 83,
					user_id : $client->get_input_user(user : '@TakNone'),
				),
				$client->messageEntityPhone(
					offset : 0,
					length : 71,
				),
				$client->messageEntityCashtag(
					offset : 0,
					length : 49,
				),
				$client->messageEntityUnderline(
					offset : 0,
					length : 51,
				),
				$client->messageEntityStrike(
					offset : 0,
					length : 71,
				),
				$client->messageEntityBankCard(
					offset : 0,
					length : 94,
				),
				$client->messageEntitySpoiler(
					offset : 0,
					length : 0,
				),
				$client->messageEntityCustomEmoji(
					offset : 0,
					length : 39,
					document_id : -5281968335635480508,
				),
				$client->messageEntityBlockquote(
					collapsed : true,
					offset : 0,
					length : 64,
				),
				$client->messageEntityFormattedDate(
					relative : true,
					short_time : true,
					long_time : true,
					short_date : true,
					long_date : true,
					day_of_week : true,
					offset : 0,
					length : 80,
					date : 65,
				),
				$client->messageEntityDiffInsert(
					offset : 0,
					length : 14,
				),
				$client->messageEntityDiffReplace(
					offset : 0,
					length : 40,
					old_text : 'gqI9BSHb2yMDt6ld',
				),
				$client->messageEntityDiffDelete(
					offset : 0,
					length : 26,
				),
				$client->messageEntityTonAddress(
					offset : 0,
					length : 13,
				),
			),
			views : 67,
			forwards : 17,
			replies : $client->messageReplies(
				comments : true,
				replies : 75,
				replies_pts : 22,
				recent_repliers : array(
					$client->peerUser(
						user_id : 5238571772815876817,
					),
					$client->peerChat(
						chat_id : -7636401063918636846,
					),
					$client->peerChannel(
						channel_id : 4424265742722205515,
					),
				),
				channel_id : 241680164653811391,
				max_id : 92,
				read_max_id : 43,
			),
			edit_date : 72,
			post_author : 'UdXZCRsjuSYimT9O',
			grouped_id : 4214121625200144944,
			reactions : $client->messageReactions(
				min : true,
				can_see_list : true,
				reactions_as_tags : true,
				results : array(
					$client->reactionCount(
						chosen_order : 34,
						reaction : $client->reactionEmpty(...),
						count : 13,
					),
				),
				recent_reactions : array(
					$client->messagePeerReaction(
						big : true,
						unread : true,
						my : true,
						peer_id : $client->peerUser(...),
						date : 90,
						reaction : $client->reactionEmpty(...),
					),
				),
				top_reactors : array(
					$client->messageReactor(
						top : true,
						my : true,
						anonymous : true,
						peer_id : $client->peerUser(...),
						count : 94,
					),
				),
			),
			restriction_reason : array(
				$client->restrictionReason(
					platform : '7WfQn0qUdmTBxO54',
					reason : 'DETnbt8jXBx4wF7W',
					text : 'so2x17I4hAUpSLKX',
				),
			),
			ttl_period : 13,
			quick_reply_shortcut_id : 11,
			effect : 975521505286420595,
			factcheck : $client->factCheck(
				need_check : true,
				country : '2LTSaEhjvAIw1mgQ',
				text : $client->textWithEntities(
					text : 'WUlxIN8rT9RejfBM',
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
				hash : 0,
			),
			report_delivery_until_date : 89,
			paid_message_stars : 432062048947823273,
			suggested_post : $client->suggestedPost(
				accepted : true,
				rejected : true,
				price : $client->starsAmount(
					amount : -965264465695052226,
					nanos : 78,
				),
				schedule_date : 94,
			),
			schedule_repeat_period : 93,
			summary_from_language : 'UJNMQDaw8g3qjK1B',
			rich_message : $client->richMessage(
				rtl : true,
				part : true,
				blocks : array(
					$client->pageBlockUnsupported(),
					$client->pageBlockTitle(
						text : $client->textEmpty(...),
					),
					$client->pageBlockSubtitle(
						text : $client->textEmpty(...),
					),
					$client->pageBlockAuthorDate(
						author : $client->textEmpty(...),
						published_date : 98,
					),
					$client->pageBlockHeader(
						text : $client->textEmpty(...),
					),
					$client->pageBlockSubheader(
						text : $client->textEmpty(...),
					),
					$client->pageBlockParagraph(
						text : $client->textEmpty(...),
					),
					$client->pageBlockPreformatted(
						text : $client->textEmpty(...),
						language : 'sedAlPKbm5NG1yOj',
					),
					$client->pageBlockFooter(
						text : $client->textEmpty(...),
					),
					$client->pageBlockDivider(),
					$client->pageBlockAnchor(
						name : 'EXjDVvG6gha0df2n',
					),
					$client->pageBlockList(
						items : array(
							$client->pageListItemText(...),
							$client->pageListItemBlocks(...),
						),
					),
					$client->pageBlockBlockquote(
						collapsed : true,
						text : $client->textEmpty(...),
						caption : $client->textEmpty(...),
					),
					$client->pageBlockPullquote(
						text : $client->textEmpty(...),
						caption : $client->textEmpty(...),
					),
					$client->pageBlockPhoto(
						spoiler : true,
						photo_id : -4614978347418943234,
						caption : $client->pageCaption(...),
						url : 'https://docs.liveproto.dev',
						webpage_id : -9159694875471319565,
					),
					$client->pageBlockVideo(
						autoplay : true,
						loop : true,
						spoiler : true,
						video_id : 4329498683403451862,
						caption : $client->pageCaption(...),
					),
					$client->pageBlockCover(
						cover : $client->pageBlockUnsupported(...),
					),
					$client->pageBlockEmbed(
						full_width : true,
						allow_scrolling : true,
						url : 'https://docs.liveproto.dev',
						html : 'I1cxVMiH85O0wjAl',
						poster_photo_id : -1770758614802181805,
						w : 14,
						h : 84,
						caption : $client->pageCaption(...),
					),
					$client->pageBlockEmbedPost(
						url : 'https://docs.liveproto.dev',
						webpage_id : -7211996795882428421,
						author_photo_id : 5920476466338775220,
						author : 'oCG9SJH01I7YtkzD',
						date : 69,
						blocks : array(
							$client->pageBlockUnsupported(...),
							$client->pageBlockTitle(...),
							$client->pageBlockSubtitle(...),
							$client->pageBlockAuthorDate(...),
							$client->pageBlockHeader(...),
							$client->pageBlockSubheader(...),
							$client->pageBlockParagraph(...),
							$client->pageBlockPreformatted(...),
							$client->pageBlockFooter(...),
							$client->pageBlockDivider(...),
							$client->pageBlockAnchor(...),
							$client->pageBlockList(...),
							$client->pageBlockBlockquote(...),
							$client->pageBlockPullquote(...),
							$client->pageBlockPhoto(...),
							$client->pageBlockVideo(...),
							$client->pageBlockCover(...),
							$client->pageBlockEmbed(...),
							$client->pageBlockEmbedPost(...),
							$client->pageBlockCollage(...),
							$client->pageBlockSlideshow(...),
							$client->pageBlockChannel(...),
							$client->pageBlockAudio(...),
							$client->pageBlockKicker(...),
							$client->pageBlockTable(...),
							$client->pageBlockOrderedList(...),
							$client->pageBlockDetails(...),
							$client->pageBlockRelatedArticles(...),
							$client->pageBlockMap(...),
							$client->pageBlockHeading1(...),
							$client->pageBlockHeading2(...),
							$client->pageBlockHeading3(...),
							$client->pageBlockHeading4(...),
							$client->pageBlockHeading5(...),
							$client->pageBlockHeading6(...),
							$client->pageBlockMath(...),
							$client->pageBlockThinking(...),
							$client->inputPageBlockMap(...),
							$client->pageBlockBlockquoteBlocks(...),
							$client->pageBlockButtonRow(...),
							$client->pageBlockDocument(...),
						),
						caption : $client->pageCaption(...),
					),
					$client->pageBlockCollage(
						items : array(
							$client->pageBlockUnsupported(...),
							$client->pageBlockTitle(...),
							$client->pageBlockSubtitle(...),
							$client->pageBlockAuthorDate(...),
							$client->pageBlockHeader(...),
							$client->pageBlockSubheader(...),
							$client->pageBlockParagraph(...),
							$client->pageBlockPreformatted(...),
							$client->pageBlockFooter(...),
							$client->pageBlockDivider(...),
							$client->pageBlockAnchor(...),
							$client->pageBlockList(...),
							$client->pageBlockBlockquote(...),
							$client->pageBlockPullquote(...),
							$client->pageBlockPhoto(...),
							$client->pageBlockVideo(...),
							$client->pageBlockCover(...),
							$client->pageBlockEmbed(...),
							$client->pageBlockEmbedPost(...),
							$client->pageBlockCollage(...),
							$client->pageBlockSlideshow(...),
							$client->pageBlockChannel(...),
							$client->pageBlockAudio(...),
							$client->pageBlockKicker(...),
							$client->pageBlockTable(...),
							$client->pageBlockOrderedList(...),
							$client->pageBlockDetails(...),
							$client->pageBlockRelatedArticles(...),
							$client->pageBlockMap(...),
							$client->pageBlockHeading1(...),
							$client->pageBlockHeading2(...),
							$client->pageBlockHeading3(...),
							$client->pageBlockHeading4(...),
							$client->pageBlockHeading5(...),
							$client->pageBlockHeading6(...),
							$client->pageBlockMath(...),
							$client->pageBlockThinking(...),
							$client->inputPageBlockMap(...),
							$client->pageBlockBlockquoteBlocks(...),
							$client->pageBlockButtonRow(...),
							$client->pageBlockDocument(...),
						),
						caption : $client->pageCaption(...),
					),
					$client->pageBlockSlideshow(
						items : array(
							$client->pageBlockUnsupported(...),
							$client->pageBlockTitle(...),
							$client->pageBlockSubtitle(...),
							$client->pageBlockAuthorDate(...),
							$client->pageBlockHeader(...),
							$client->pageBlockSubheader(...),
							$client->pageBlockParagraph(...),
							$client->pageBlockPreformatted(...),
							$client->pageBlockFooter(...),
							$client->pageBlockDivider(...),
							$client->pageBlockAnchor(...),
							$client->pageBlockList(...),
							$client->pageBlockBlockquote(...),
							$client->pageBlockPullquote(...),
							$client->pageBlockPhoto(...),
							$client->pageBlockVideo(...),
							$client->pageBlockCover(...),
							$client->pageBlockEmbed(...),
							$client->pageBlockEmbedPost(...),
							$client->pageBlockCollage(...),
							$client->pageBlockSlideshow(...),
							$client->pageBlockChannel(...),
							$client->pageBlockAudio(...),
							$client->pageBlockKicker(...),
							$client->pageBlockTable(...),
							$client->pageBlockOrderedList(...),
							$client->pageBlockDetails(...),
							$client->pageBlockRelatedArticles(...),
							$client->pageBlockMap(...),
							$client->pageBlockHeading1(...),
							$client->pageBlockHeading2(...),
							$client->pageBlockHeading3(...),
							$client->pageBlockHeading4(...),
							$client->pageBlockHeading5(...),
							$client->pageBlockHeading6(...),
							$client->pageBlockMath(...),
							$client->pageBlockThinking(...),
							$client->inputPageBlockMap(...),
							$client->pageBlockBlockquoteBlocks(...),
							$client->pageBlockButtonRow(...),
							$client->pageBlockDocument(...),
						),
						caption : $client->pageCaption(...),
					),
					$client->pageBlockChannel(
						channel : $client->chatEmpty(...),
					),
					$client->pageBlockAudio(
						audio_id : 8594331126595214108,
						caption : $client->pageCaption(...),
					),
					$client->pageBlockKicker(
						text : $client->textEmpty(...),
					),
					$client->pageBlockTable(
						bordered : true,
						striped : true,
						compact : true,
						title : $client->textEmpty(...),
						rows : array(
							$client->pageTableRow(...),
						),
					),
					$client->pageBlockOrderedList(
						reversed : true,
						items : array(
							$client->pageListOrderedItemText(...),
							$client->pageListOrderedItemBlocks(...),
						),
						start : 94,
						type : 'FS6BHMxOrNPg3f0E',
					),
					$client->pageBlockDetails(
						open : true,
						blocks : array(
							$client->pageBlockUnsupported(...),
							$client->pageBlockTitle(...),
							$client->pageBlockSubtitle(...),
							$client->pageBlockAuthorDate(...),
							$client->pageBlockHeader(...),
							$client->pageBlockSubheader(...),
							$client->pageBlockParagraph(...),
							$client->pageBlockPreformatted(...),
							$client->pageBlockFooter(...),
							$client->pageBlockDivider(...),
							$client->pageBlockAnchor(...),
							$client->pageBlockList(...),
							$client->pageBlockBlockquote(...),
							$client->pageBlockPullquote(...),
							$client->pageBlockPhoto(...),
							$client->pageBlockVideo(...),
							$client->pageBlockCover(...),
							$client->pageBlockEmbed(...),
							$client->pageBlockEmbedPost(...),
							$client->pageBlockCollage(...),
							$client->pageBlockSlideshow(...),
							$client->pageBlockChannel(...),
							$client->pageBlockAudio(...),
							$client->pageBlockKicker(...),
							$client->pageBlockTable(...),
							$client->pageBlockOrderedList(...),
							$client->pageBlockDetails(...),
							$client->pageBlockRelatedArticles(...),
							$client->pageBlockMap(...),
							$client->pageBlockHeading1(...),
							$client->pageBlockHeading2(...),
							$client->pageBlockHeading3(...),
							$client->pageBlockHeading4(...),
							$client->pageBlockHeading5(...),
							$client->pageBlockHeading6(...),
							$client->pageBlockMath(...),
							$client->pageBlockThinking(...),
							$client->inputPageBlockMap(...),
							$client->pageBlockBlockquoteBlocks(...),
							$client->pageBlockButtonRow(...),
							$client->pageBlockDocument(...),
						),
						title : $client->textEmpty(...),
					),
					$client->pageBlockRelatedArticles(
						title : $client->textEmpty(...),
						articles : array(
							$client->pageRelatedArticle(...),
						),
					),
					$client->pageBlockMap(
						geo : $client->geoPointEmpty(...),
						zoom : 41,
						w : 18,
						h : 61,
						caption : $client->pageCaption(...),
					),
					$client->pageBlockHeading1(
						text : $client->textEmpty(...),
					),
					$client->pageBlockHeading2(
						text : $client->textEmpty(...),
					),
					$client->pageBlockHeading3(
						text : $client->textEmpty(...),
					),
					$client->pageBlockHeading4(
						text : $client->textEmpty(...),
					),
					$client->pageBlockHeading5(
						text : $client->textEmpty(...),
					),
					$client->pageBlockHeading6(
						text : $client->textEmpty(...),
					),
					$client->pageBlockMath(
						source : 'tReCd5Wu6nklTOsY',
					),
					$client->pageBlockThinking(
						text : $client->textEmpty(...),
					),
					$client->inputPageBlockMap(
						geo : $client->inputGeoPointEmpty(...),
						zoom : 75,
						w : 84,
						h : 80,
						caption : $client->pageCaption(...),
					),
					$client->pageBlockBlockquoteBlocks(
						collapsed : true,
						blocks : array(
							$client->pageBlockUnsupported(...),
							$client->pageBlockTitle(...),
							$client->pageBlockSubtitle(...),
							$client->pageBlockAuthorDate(...),
							$client->pageBlockHeader(...),
							$client->pageBlockSubheader(...),
							$client->pageBlockParagraph(...),
							$client->pageBlockPreformatted(...),
							$client->pageBlockFooter(...),
							$client->pageBlockDivider(...),
							$client->pageBlockAnchor(...),
							$client->pageBlockList(...),
							$client->pageBlockBlockquote(...),
							$client->pageBlockPullquote(...),
							$client->pageBlockPhoto(...),
							$client->pageBlockVideo(...),
							$client->pageBlockCover(...),
							$client->pageBlockEmbed(...),
							$client->pageBlockEmbedPost(...),
							$client->pageBlockCollage(...),
							$client->pageBlockSlideshow(...),
							$client->pageBlockChannel(...),
							$client->pageBlockAudio(...),
							$client->pageBlockKicker(...),
							$client->pageBlockTable(...),
							$client->pageBlockOrderedList(...),
							$client->pageBlockDetails(...),
							$client->pageBlockRelatedArticles(...),
							$client->pageBlockMap(...),
							$client->pageBlockHeading1(...),
							$client->pageBlockHeading2(...),
							$client->pageBlockHeading3(...),
							$client->pageBlockHeading4(...),
							$client->pageBlockHeading5(...),
							$client->pageBlockHeading6(...),
							$client->pageBlockMath(...),
							$client->pageBlockThinking(...),
							$client->inputPageBlockMap(...),
							$client->pageBlockBlockquoteBlocks(...),
							$client->pageBlockButtonRow(...),
							$client->pageBlockDocument(...),
						),
						caption : $client->textEmpty(...),
					),
					$client->pageBlockButtonRow(
						align_left : true,
						align_center : true,
						align_right : true,
						buttons : array(
							$client->pageButton(...),
						),
					),
					$client->pageBlockDocument(
						document_id : 994433142404840018,
						caption : $client->pageCaption(...),
					),
				),
				photos : array(
					$client->photoEmpty(
						id : -3408123489485610923,
					),
					$client->photo(
						has_stickers : true,
						id : 51190023703514870,
						access_hash : 4350389937588491009,
						file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						date : 84,
						sizes : array(
							$client->photoSizeEmpty(...),
							$client->photoSize(...),
							$client->photoCachedSize(...),
							$client->photoStrippedSize(...),
							$client->photoSizeProgressive(...),
							$client->photoPathSize(...),
						),
						video_sizes : array(
							$client->videoSize(...),
							$client->videoSizeEmojiMarkup(...),
							$client->videoSizeStickerMarkup(...),
						),
						dc_id : 64,
					),
				),
				documents : array(
					$client->documentEmpty(
						id : -4638652800392771118,
					),
					$client->document(
						id : -8736682964975559915,
						access_hash : -1062342177060439834,
						file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						date : 10,
						mime_type : 'pUas1vChA5SQZ9cM',
						size : 4565713170683983476,
						thumbs : array(
							$client->photoSizeEmpty(...),
							$client->photoSize(...),
							$client->photoCachedSize(...),
							$client->photoStrippedSize(...),
							$client->photoSizeProgressive(...),
							$client->photoPathSize(...),
						),
						video_thumbs : array(
							$client->videoSize(...),
							$client->videoSizeEmojiMarkup(...),
							$client->videoSizeStickerMarkup(...),
						),
						dc_id : 41,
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
				),
			),
		),
		$client->messageService(
			out : true,
			mentioned : true,
			media_unread : true,
			reactions_are_possible : true,
			silent : true,
			post : true,
			legacy : true,
			id : 21,
			from_id : $client->peerUser(
				user_id : -3054567445607964311,
			),
			peer_id : $client->peerUser(
				user_id : 7433711708271351662,
			),
			saved_peer_id : $client->peerUser(
				user_id : -8235726873103162654,
			),
			reply_to : $client->messageReplyHeader(
				reply_to_scheduled : true,
				forum_topic : true,
				quote : true,
				reply_to_ephemeral : true,
				reply_to_msg_id : 97,
				reply_to_peer_id : $client->peerUser(
					user_id : -2895002371806633915,
				),
				reply_from : $client->messageFwdHeader(
					imported : true,
					saved_out : true,
					from_id : $client->peerUser(...),
					from_name : 'yfCcBJ4jq5UIgNud',
					date : 62,
					channel_post : 8,
					post_author : 'Qeba8ozUt9qTIiEl',
					saved_from_peer : $client->peerUser(...),
					saved_from_msg_id : 93,
					saved_from_id : $client->peerUser(...),
					saved_from_name : 'hrTKxpSEPiRdwIN3',
					saved_date : 53,
					psa_type : 'MqGFoCL4NmBvHaUX',
				),
				reply_media : $client->messageMediaEmpty(),
				reply_to_top_id : 19,
				quote_text : '98HbqOTpe7CLAWmK',
				quote_entities : array(
					$client->messageEntityUnknown(
						offset : 0,
						length : 0,
					),
					$client->messageEntityMention(
						offset : 0,
						length : 23,
					),
					$client->messageEntityHashtag(
						offset : 0,
						length : 80,
					),
					$client->messageEntityBotCommand(
						offset : 0,
						length : 71,
					),
					$client->messageEntityUrl(
						offset : 0,
						length : 20,
					),
					$client->messageEntityEmail(
						offset : 0,
						length : 4,
					),
					$client->messageEntityBold(
						offset : 0,
						length : 74,
					),
					$client->messageEntityItalic(
						offset : 0,
						length : 38,
					),
					$client->messageEntityCode(
						offset : 0,
						length : 81,
					),
					$client->messageEntityPre(
						offset : 0,
						length : 59,
						language : 'a2pxi4glZfwNCbGU',
					),
					$client->messageEntityTextUrl(
						offset : 0,
						length : 61,
						url : 'https://docs.liveproto.dev',
					),
					$client->messageEntityMentionName(
						offset : 0,
						length : 94,
						user_id : 1525770361092064525,
					),
					$client->inputMessageEntityMentionName(
						offset : 0,
						length : 52,
						user_id : $client->get_input_user(user : '@TakNone'),
					),
					$client->messageEntityPhone(
						offset : 0,
						length : 94,
					),
					$client->messageEntityCashtag(
						offset : 0,
						length : 61,
					),
					$client->messageEntityUnderline(
						offset : 0,
						length : 37,
					),
					$client->messageEntityStrike(
						offset : 0,
						length : 93,
					),
					$client->messageEntityBankCard(
						offset : 0,
						length : 29,
					),
					$client->messageEntitySpoiler(
						offset : 0,
						length : 75,
					),
					$client->messageEntityCustomEmoji(
						offset : 0,
						length : 44,
						document_id : 6704271597158410601,
					),
					$client->messageEntityBlockquote(
						collapsed : true,
						offset : 0,
						length : 81,
					),
					$client->messageEntityFormattedDate(
						relative : true,
						short_time : true,
						long_time : true,
						short_date : true,
						long_date : true,
						day_of_week : true,
						offset : 0,
						length : 32,
						date : 60,
					),
					$client->messageEntityDiffInsert(
						offset : 0,
						length : 4,
					),
					$client->messageEntityDiffReplace(
						offset : 0,
						length : 66,
						old_text : 'IJbeG1WZxrlc6akB',
					),
					$client->messageEntityDiffDelete(
						offset : 0,
						length : 2,
					),
					$client->messageEntityTonAddress(
						offset : 0,
						length : 87,
					),
				),
				quote_offset : 65,
				todo_item_id : 81,
				poll_option : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				quote_rich : array(
					$client->textEmpty(),
					$client->textPlain(
						text : 'NtTn3Ymyb572xoCW',
					),
					$client->textBold(
						text : $client->textEmpty(...),
					),
					$client->textItalic(
						text : $client->textEmpty(...),
					),
					$client->textUnderline(
						text : $client->textEmpty(...),
					),
					$client->textStrike(
						text : $client->textEmpty(...),
					),
					$client->textFixed(
						text : $client->textEmpty(...),
					),
					$client->textUrl(
						text : $client->textEmpty(...),
						url : 'https://docs.liveproto.dev',
						webpage_id : -634090837712227268,
					),
					$client->textEmail(
						text : $client->textEmpty(...),
						email : 'reply@liveproto.dev',
					),
					$client->textConcat(
						texts : array(
							$client->textEmpty(...),
							$client->textPlain(...),
							$client->textBold(...),
							$client->textItalic(...),
							$client->textUnderline(...),
							$client->textStrike(...),
							$client->textFixed(...),
							$client->textUrl(...),
							$client->textEmail(...),
							$client->textConcat(...),
							$client->textSubscript(...),
							$client->textSuperscript(...),
							$client->textMarked(...),
							$client->textPhone(...),
							$client->textImage(...),
							$client->textAnchor(...),
							$client->textMath(...),
							$client->textCustomEmoji(...),
							$client->textSpoiler(...),
							$client->textMention(...),
							$client->textHashtag(...),
							$client->textBotCommand(...),
							$client->textCashtag(...),
							$client->textAutoUrl(...),
							$client->textAutoEmail(...),
							$client->textAutoPhone(...),
							$client->textBankCard(...),
							$client->textMentionName(...),
							$client->textDate(...),
							$client->textDiff(...),
							$client->textButton(...),
							$client->textTonAddress(...),
						),
					),
					$client->textSubscript(
						text : $client->textEmpty(...),
					),
					$client->textSuperscript(
						text : $client->textEmpty(...),
					),
					$client->textMarked(
						text : $client->textEmpty(...),
					),
					$client->textPhone(
						text : $client->textEmpty(...),
						phone : '+1234567890',
					),
					$client->textImage(
						document_id : -7936143582866584447,
						w : 64,
						h : 37,
					),
					$client->textAnchor(
						text : $client->textEmpty(...),
						name : 'mw3uhDIJTUyQtZGN',
					),
					$client->textMath(
						source : 'ijZp3HsJ2leWD0yF',
					),
					$client->textCustomEmoji(
						document_id : 96525624324535585,
						alt : 'z9SdmO8Kiv1lNn2t',
					),
					$client->textSpoiler(
						text : $client->textEmpty(...),
					),
					$client->textMention(
						text : $client->textEmpty(...),
					),
					$client->textHashtag(
						text : $client->textEmpty(...),
					),
					$client->textBotCommand(
						text : $client->textEmpty(...),
					),
					$client->textCashtag(
						text : $client->textEmpty(...),
					),
					$client->textAutoUrl(
						text : $client->textEmpty(...),
					),
					$client->textAutoEmail(
						text : $client->textEmpty(...),
					),
					$client->textAutoPhone(
						text : $client->textEmpty(...),
					),
					$client->textBankCard(
						text : $client->textEmpty(...),
					),
					$client->textMentionName(
						text : $client->textEmpty(...),
						user_id : -7314561631087102357,
					),
					$client->textDate(
						relative : true,
						short_time : true,
						long_time : true,
						short_date : true,
						long_date : true,
						day_of_week : true,
						text : $client->textEmpty(...),
						date : 71,
					),
					$client->textDiff(
						text : $client->textEmpty(...),
						old_text : $client->textEmpty(...),
					),
					$client->textButton(
						text : $client->textEmpty(...),
						type : $client->inlineButtonTypeUrl(...),
						style : $client->richButtonStyle(...),
					),
					$client->textTonAddress(
						text : $client->textEmpty(...),
					),
				),
			),
			date : 46,
			action : $client->messageActionEmpty(),
			reactions : $client->messageReactions(
				min : true,
				can_see_list : true,
				reactions_as_tags : true,
				results : array(
					$client->reactionCount(
						chosen_order : 21,
						reaction : $client->reactionEmpty(...),
						count : 29,
					),
				),
				recent_reactions : array(
					$client->messagePeerReaction(
						big : true,
						unread : true,
						my : true,
						peer_id : $client->peerUser(...),
						date : 52,
						reaction : $client->reactionEmpty(...),
					),
				),
				top_reactors : array(
					$client->messageReactor(
						top : true,
						my : true,
						anonymous : true,
						peer_id : $client->peerUser(...),
						count : 53,
					),
				),
			),
			ttl_period : 83,
		),
	),
	qts : 24,
);
```