# updateEphemeralBotCallbackQuery

**Layer** : 237

```tl
updateEphemeralBotCallbackQuery#7c1079d6 flags:# query_id:long user_id:long peer:flags.0?Peer msg_id:int data:bytes chat_instance:flags.1?long message:EphemeralMessage = Update;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| <mark>query_id</mark> | [`long`](type/long) | NOTHING |
| <mark>user_id</mark> | [`long`](type/long) | NOTHING |
| **peer** | [`flags.0?Peer`](type/Peer) | NOTHING |
| <mark>msg_id</mark> | [`int`](type/int) | NOTHING |
| <mark>data</mark> | [`bytes`](type/bytes) | NOTHING |
| **chat_instance** | [`flags.1?long`](type/long) | NOTHING |
| <mark>message</mark> | [`EphemeralMessage`](type/EphemeralMessage) | NOTHING |

---

## Type

[Update](type/Update)

---

## Example

```php
$update = $client->updateEphemeralBotCallbackQuery(
	query_id : -809606361169136114,
	user_id : -3124744957870141330,
	peer : $client->peerUser(
		user_id : -4644759785004969340,
	),
	msg_id : 58,
	data : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
	chat_instance : 1664579658186131578,
	message : $client->ephemeralMessage(
		out : true,
		welcome_template : true,
		invert_media : true,
		noforwards : true,
		id : 88,
		from_id : $client->peerUser(
			user_id : -4157337034898221921,
		),
		peer_id : $client->peerUser(
			user_id : -171860678931836947,
		),
		receiver_id : 7325346988223855763,
		top_msg_id : 56,
		date : 95,
		message : 'AaxsfulS8jpWy6Ue',
		entities : array(
			$client->messageEntityUnknown(
				offset : 0,
				length : 33,
			),
			$client->messageEntityMention(
				offset : 0,
				length : 99,
			),
			$client->messageEntityHashtag(
				offset : 0,
				length : 40,
			),
			$client->messageEntityBotCommand(
				offset : 0,
				length : 47,
			),
			$client->messageEntityUrl(
				offset : 0,
				length : 94,
			),
			$client->messageEntityEmail(
				offset : 0,
				length : 54,
			),
			$client->messageEntityBold(
				offset : 0,
				length : 62,
			),
			$client->messageEntityItalic(
				offset : 0,
				length : 89,
			),
			$client->messageEntityCode(
				offset : 0,
				length : 35,
			),
			$client->messageEntityPre(
				offset : 0,
				length : 78,
				language : 'KsBd61jmDYPhWMqJ',
			),
			$client->messageEntityTextUrl(
				offset : 0,
				length : 63,
				url : 'https://docs.liveproto.dev',
			),
			$client->messageEntityMentionName(
				offset : 0,
				length : 97,
				user_id : -1045718020005049879,
			),
			$client->inputMessageEntityMentionName(
				offset : 0,
				length : 23,
				user_id : $client->get_input_user(user : '@TakNone'),
			),
			$client->messageEntityPhone(
				offset : 0,
				length : 86,
			),
			$client->messageEntityCashtag(
				offset : 0,
				length : 4,
			),
			$client->messageEntityUnderline(
				offset : 0,
				length : 52,
			),
			$client->messageEntityStrike(
				offset : 0,
				length : 41,
			),
			$client->messageEntityBankCard(
				offset : 0,
				length : 54,
			),
			$client->messageEntitySpoiler(
				offset : 0,
				length : 84,
			),
			$client->messageEntityCustomEmoji(
				offset : 0,
				length : 67,
				document_id : -8388586408469638470,
			),
			$client->messageEntityBlockquote(
				collapsed : true,
				offset : 0,
				length : 30,
			),
			$client->messageEntityFormattedDate(
				relative : true,
				short_time : true,
				long_time : true,
				short_date : true,
				long_date : true,
				day_of_week : true,
				offset : 0,
				length : 70,
				date : 77,
			),
			$client->messageEntityDiffInsert(
				offset : 0,
				length : 85,
			),
			$client->messageEntityDiffReplace(
				offset : 0,
				length : 1,
				old_text : 'Hh2cOrLM85GKsnRW',
			),
			$client->messageEntityDiffDelete(
				offset : 0,
				length : 79,
			),
			$client->messageEntityTonAddress(
				offset : 0,
				length : 74,
			),
		),
		media : $client->messageMediaEmpty(),
		reply_markup : $client->replyKeyboardHide(
			selective : true,
		),
		reply_to : $client->messageReplyHeader(
			reply_to_scheduled : true,
			forum_topic : true,
			quote : true,
			reply_to_ephemeral : true,
			reply_to_msg_id : 67,
			reply_to_peer_id : $client->peerUser(
				user_id : 2944939877603619924,
			),
			reply_from : $client->messageFwdHeader(
				imported : true,
				saved_out : true,
				from_id : $client->peerUser(...),
				from_name : '6xXeQ49crYwF08kN',
				date : 66,
				channel_post : 80,
				post_author : 'pJm67XqLWVO28lEf',
				saved_from_peer : $client->peerUser(...),
				saved_from_msg_id : 31,
				saved_from_id : $client->peerUser(...),
				saved_from_name : 'wNCSQUH4lkcsprW2',
				saved_date : 51,
				psa_type : 'WUqCwozsrXOHDPM5',
			),
			reply_media : $client->messageMediaEmpty(),
			reply_to_top_id : 4,
			quote_text : 'XGNHBsvhIUeyuc8f',
			quote_entities : array(
				$client->messageEntityUnknown(
					offset : 0,
					length : 76,
				),
				$client->messageEntityMention(
					offset : 0,
					length : 84,
				),
				$client->messageEntityHashtag(
					offset : 0,
					length : 89,
				),
				$client->messageEntityBotCommand(
					offset : 0,
					length : 92,
				),
				$client->messageEntityUrl(
					offset : 0,
					length : 25,
				),
				$client->messageEntityEmail(
					offset : 0,
					length : 51,
				),
				$client->messageEntityBold(
					offset : 0,
					length : 48,
				),
				$client->messageEntityItalic(
					offset : 0,
					length : 67,
				),
				$client->messageEntityCode(
					offset : 0,
					length : 75,
				),
				$client->messageEntityPre(
					offset : 0,
					length : 19,
					language : 'AzfNSDnvbmFyJBMT',
				),
				$client->messageEntityTextUrl(
					offset : 0,
					length : 88,
					url : 'https://docs.liveproto.dev',
				),
				$client->messageEntityMentionName(
					offset : 0,
					length : 31,
					user_id : 3823309455729756218,
				),
				$client->inputMessageEntityMentionName(
					offset : 0,
					length : 29,
					user_id : $client->get_input_user(user : '@TakNone'),
				),
				$client->messageEntityPhone(
					offset : 0,
					length : 10,
				),
				$client->messageEntityCashtag(
					offset : 0,
					length : 83,
				),
				$client->messageEntityUnderline(
					offset : 0,
					length : 11,
				),
				$client->messageEntityStrike(
					offset : 0,
					length : 78,
				),
				$client->messageEntityBankCard(
					offset : 0,
					length : 56,
				),
				$client->messageEntitySpoiler(
					offset : 0,
					length : 35,
				),
				$client->messageEntityCustomEmoji(
					offset : 0,
					length : 18,
					document_id : -7455506490056791462,
				),
				$client->messageEntityBlockquote(
					collapsed : true,
					offset : 0,
					length : 36,
				),
				$client->messageEntityFormattedDate(
					relative : true,
					short_time : true,
					long_time : true,
					short_date : true,
					long_date : true,
					day_of_week : true,
					offset : 0,
					length : 37,
					date : 78,
				),
				$client->messageEntityDiffInsert(
					offset : 0,
					length : 68,
				),
				$client->messageEntityDiffReplace(
					offset : 0,
					length : 78,
					old_text : 'lPauXZmhyI9i3oAB',
				),
				$client->messageEntityDiffDelete(
					offset : 0,
					length : 68,
				),
				$client->messageEntityTonAddress(
					offset : 0,
					length : 26,
				),
			),
			quote_offset : 94,
			todo_item_id : 31,
			poll_option : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			quote_rich : array(
				$client->textEmpty(),
				$client->textPlain(
					text : 'ecmQryC42XAEh8gU',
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
					webpage_id : 1090303404161387483,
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
					document_id : -6921896678217621849,
					w : 21,
					h : 78,
				),
				$client->textAnchor(
					text : $client->textEmpty(...),
					name : 'PYF2enZVKoCW837N',
				),
				$client->textMath(
					source : 'q8IQHfeoKGtNLAcT',
				),
				$client->textCustomEmoji(
					document_id : 1200870502792505680,
					alt : 'Gzic0Srv5NKPsURt',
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
					user_id : -6169184588170777675,
				),
				$client->textDate(
					relative : true,
					short_time : true,
					long_time : true,
					short_date : true,
					long_date : true,
					day_of_week : true,
					text : $client->textEmpty(...),
					date : 88,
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
					published_date : 8,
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
					language : 'OTAMDc9IyrSYPgek',
				),
				$client->pageBlockFooter(
					text : $client->textEmpty(...),
				),
				$client->pageBlockDivider(),
				$client->pageBlockAnchor(
					name : 'dS7NX9iZCWp825I0',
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
					photo_id : 3235388067085532361,
					caption : $client->pageCaption(...),
					url : 'https://docs.liveproto.dev',
					webpage_id : -8887944470290971242,
				),
				$client->pageBlockVideo(
					autoplay : true,
					loop : true,
					spoiler : true,
					video_id : -8983630801723535191,
					caption : $client->pageCaption(...),
				),
				$client->pageBlockCover(
					cover : $client->pageBlockUnsupported(...),
				),
				$client->pageBlockEmbed(
					full_width : true,
					allow_scrolling : true,
					url : 'https://docs.liveproto.dev',
					html : 'bv4S5HTDp318qnMB',
					poster_photo_id : -1155874035409033643,
					w : 71,
					h : 85,
					caption : $client->pageCaption(...),
				),
				$client->pageBlockEmbedPost(
					url : 'https://docs.liveproto.dev',
					webpage_id : -8331725450444600776,
					author_photo_id : -6017896558457908252,
					author : 'MmkeI1xXosPGFJyT',
					date : 10,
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
					audio_id : 6323310788850343368,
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
					start : 41,
					type : 'kSWvGlUIDsxJ0MNF',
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
					zoom : 18,
					w : 58,
					h : 94,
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
					source : 'y1HNVj9xaOrisokF',
				),
				$client->pageBlockThinking(
					text : $client->textEmpty(...),
				),
				$client->inputPageBlockMap(
					geo : $client->inputGeoPointEmpty(...),
					zoom : 94,
					w : 20,
					h : 32,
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
					document_id : 8023099795518413165,
					caption : $client->pageCaption(...),
				),
			),
			photos : array(
				$client->photoEmpty(
					id : -3655862654005503922,
				),
				$client->photo(
					has_stickers : true,
					id : 1518588253038533561,
					access_hash : -8511421337874499374,
					file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					date : 72,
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
					dc_id : 49,
				),
			),
			documents : array(
				$client->documentEmpty(
					id : 7029400994972057502,
				),
				$client->document(
					id : 6187377798374360477,
					access_hash : 4873252369536411885,
					file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					date : 94,
					mime_type : 'x1K0deOQ6WtjbaBg',
					size : -1624033662583691400,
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
					dc_id : 32,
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
		chat_instance : -7993289742477345760,
		anchor_msg_id : 4,
	),
);
```