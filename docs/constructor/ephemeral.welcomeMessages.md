# ephemeral.welcomeMessages

**Layer** : 237

```tl
ephemeral.welcomeMessages#104fc872 hash:long messages:Vector<EphemeralMessage> = ephemeral.WelcomeMessages;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>hash</mark> | [`long`](type/long) | NOTHING |
| <mark>messages</mark> | [`Vector<EphemeralMessage>`](type/EphemeralMessage) | NOTHING |

---

## Type

[ephemeral.WelcomeMessages](type/ephemeral.WelcomeMessages)

---

## Example

```php
$ephemeralWelcomeMessages = $client->ephemeral->welcomeMessages(
	hash : 0,
	messages : array(
		$client->ephemeralMessage(
			out : true,
			welcome_template : true,
			invert_media : true,
			noforwards : true,
			id : 55,
			from_id : $client->peerUser(
				user_id : -4006378383901881097,
			),
			peer_id : $client->peerUser(
				user_id : 952972715891048749,
			),
			receiver_id : -6497868846939200437,
			top_msg_id : 71,
			date : 68,
			message : '6BEnAGHd4u9wkxbt',
			entities : array(
				$client->messageEntityUnknown(
					offset : 0,
					length : 51,
				),
				$client->messageEntityMention(
					offset : 0,
					length : 64,
				),
				$client->messageEntityHashtag(
					offset : 0,
					length : 62,
				),
				$client->messageEntityBotCommand(
					offset : 0,
					length : 60,
				),
				$client->messageEntityUrl(
					offset : 0,
					length : 16,
				),
				$client->messageEntityEmail(
					offset : 0,
					length : 91,
				),
				$client->messageEntityBold(
					offset : 0,
					length : 6,
				),
				$client->messageEntityItalic(
					offset : 0,
					length : 17,
				),
				$client->messageEntityCode(
					offset : 0,
					length : 29,
				),
				$client->messageEntityPre(
					offset : 0,
					length : 50,
					language : 'nDKxtReqg3rS1F9T',
				),
				$client->messageEntityTextUrl(
					offset : 0,
					length : 73,
					url : 'https://docs.liveproto.dev',
				),
				$client->messageEntityMentionName(
					offset : 0,
					length : 69,
					user_id : 2386874235381823344,
				),
				$client->inputMessageEntityMentionName(
					offset : 0,
					length : 60,
					user_id : $client->get_input_user(user : '@TakNone'),
				),
				$client->messageEntityPhone(
					offset : 0,
					length : 51,
				),
				$client->messageEntityCashtag(
					offset : 0,
					length : 1,
				),
				$client->messageEntityUnderline(
					offset : 0,
					length : 35,
				),
				$client->messageEntityStrike(
					offset : 0,
					length : 2,
				),
				$client->messageEntityBankCard(
					offset : 0,
					length : 79,
				),
				$client->messageEntitySpoiler(
					offset : 0,
					length : 97,
				),
				$client->messageEntityCustomEmoji(
					offset : 0,
					length : 98,
					document_id : -2336851047324658230,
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
					length : 27,
					date : 97,
				),
				$client->messageEntityDiffInsert(
					offset : 0,
					length : 93,
				),
				$client->messageEntityDiffReplace(
					offset : 0,
					length : 21,
					old_text : 'czgfbVvKWkHAoCFG',
				),
				$client->messageEntityDiffDelete(
					offset : 0,
					length : 80,
				),
				$client->messageEntityTonAddress(
					offset : 0,
					length : 20,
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
				reply_to_msg_id : 59,
				reply_to_peer_id : $client->peerUser(
					user_id : 5031229787314520778,
				),
				reply_from : $client->messageFwdHeader(
					imported : true,
					saved_out : true,
					from_id : $client->peerUser(...),
					from_name : 'vbHRsGIy7BMTtjKE',
					date : 33,
					channel_post : 82,
					post_author : 'ujEHLxaVmi1TR3v4',
					saved_from_peer : $client->peerUser(...),
					saved_from_msg_id : 74,
					saved_from_id : $client->peerUser(...),
					saved_from_name : 'xDFQ7509yEnIHWwv',
					saved_date : 91,
					psa_type : 'r39GAfjVHBeJc5gE',
				),
				reply_media : $client->messageMediaEmpty(),
				reply_to_top_id : 24,
				quote_text : 'x6lWJVcsyDEOT5Xv',
				quote_entities : array(
					$client->messageEntityUnknown(
						offset : 0,
						length : 44,
					),
					$client->messageEntityMention(
						offset : 0,
						length : 60,
					),
					$client->messageEntityHashtag(
						offset : 0,
						length : 27,
					),
					$client->messageEntityBotCommand(
						offset : 0,
						length : 56,
					),
					$client->messageEntityUrl(
						offset : 0,
						length : 28,
					),
					$client->messageEntityEmail(
						offset : 0,
						length : 98,
					),
					$client->messageEntityBold(
						offset : 0,
						length : 59,
					),
					$client->messageEntityItalic(
						offset : 0,
						length : 66,
					),
					$client->messageEntityCode(
						offset : 0,
						length : 26,
					),
					$client->messageEntityPre(
						offset : 0,
						length : 76,
						language : 'XMchOnP3y9Zje6Dt',
					),
					$client->messageEntityTextUrl(
						offset : 0,
						length : 84,
						url : 'https://docs.liveproto.dev',
					),
					$client->messageEntityMentionName(
						offset : 0,
						length : 56,
						user_id : 3135392857551446114,
					),
					$client->inputMessageEntityMentionName(
						offset : 0,
						length : 34,
						user_id : $client->get_input_user(user : '@TakNone'),
					),
					$client->messageEntityPhone(
						offset : 0,
						length : 9,
					),
					$client->messageEntityCashtag(
						offset : 0,
						length : 51,
					),
					$client->messageEntityUnderline(
						offset : 0,
						length : 10,
					),
					$client->messageEntityStrike(
						offset : 0,
						length : 80,
					),
					$client->messageEntityBankCard(
						offset : 0,
						length : 53,
					),
					$client->messageEntitySpoiler(
						offset : 0,
						length : 28,
					),
					$client->messageEntityCustomEmoji(
						offset : 0,
						length : 81,
						document_id : 1944157274570602950,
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
						length : 47,
						date : 87,
					),
					$client->messageEntityDiffInsert(
						offset : 0,
						length : 41,
					),
					$client->messageEntityDiffReplace(
						offset : 0,
						length : 24,
						old_text : 'U0KwGPoeZBMqyDTQ',
					),
					$client->messageEntityDiffDelete(
						offset : 0,
						length : 96,
					),
					$client->messageEntityTonAddress(
						offset : 0,
						length : 32,
					),
				),
				quote_offset : 90,
				todo_item_id : 47,
				poll_option : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				quote_rich : array(
					$client->textEmpty(),
					$client->textPlain(
						text : 'nQghYMeLa2rkowu5',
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
						webpage_id : -3287900207400075045,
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
						document_id : 6906131238922195544,
						w : 87,
						h : 38,
					),
					$client->textAnchor(
						text : $client->textEmpty(...),
						name : 'sgYz8SKMCBqy7eP3',
					),
					$client->textMath(
						source : 'W5BSl9vnwbXEYONR',
					),
					$client->textCustomEmoji(
						document_id : 739229121708731234,
						alt : 'VQhI0fXWpmds3cux',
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
						user_id : -2538480798117046134,
					),
					$client->textDate(
						relative : true,
						short_time : true,
						long_time : true,
						short_date : true,
						long_date : true,
						day_of_week : true,
						text : $client->textEmpty(...),
						date : 54,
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
						published_date : 14,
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
						language : 'oEieKAwj0uBX9sbR',
					),
					$client->pageBlockFooter(
						text : $client->textEmpty(...),
					),
					$client->pageBlockDivider(),
					$client->pageBlockAnchor(
						name : 'l7pBMwaZkIRS89DH',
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
						photo_id : -945039497116769334,
						caption : $client->pageCaption(...),
						url : 'https://docs.liveproto.dev',
						webpage_id : -7066625459544132722,
					),
					$client->pageBlockVideo(
						autoplay : true,
						loop : true,
						spoiler : true,
						video_id : -4957441344153496389,
						caption : $client->pageCaption(...),
					),
					$client->pageBlockCover(
						cover : $client->pageBlockUnsupported(...),
					),
					$client->pageBlockEmbed(
						full_width : true,
						allow_scrolling : true,
						url : 'https://docs.liveproto.dev',
						html : '4FeAEiJvqY0Z9p72',
						poster_photo_id : -5499523029562537586,
						w : 44,
						h : 16,
						caption : $client->pageCaption(...),
					),
					$client->pageBlockEmbedPost(
						url : 'https://docs.liveproto.dev',
						webpage_id : -4582986614140395981,
						author_photo_id : -3538209876797691491,
						author : 'QHn9x3BuNP76sToE',
						date : 93,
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
						audio_id : -6219752524706116441,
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
						start : 25,
						type : 'pMYrGBSTLHEU8f2h',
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
						zoom : 54,
						w : 50,
						h : 62,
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
						source : 'NIFwbaqiQVZ18yUL',
					),
					$client->pageBlockThinking(
						text : $client->textEmpty(...),
					),
					$client->inputPageBlockMap(
						geo : $client->inputGeoPointEmpty(...),
						zoom : 78,
						w : 71,
						h : 30,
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
						document_id : -1043612011211393737,
						caption : $client->pageCaption(...),
					),
				),
				photos : array(
					$client->photoEmpty(
						id : 8425392828429509265,
					),
					$client->photo(
						has_stickers : true,
						id : -4875989857958163335,
						access_hash : 4628830435934839523,
						file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						date : 75,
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
						dc_id : 88,
					),
				),
				documents : array(
					$client->documentEmpty(
						id : -5732265300561944303,
					),
					$client->document(
						id : -1874784487482196140,
						access_hash : 6812727639330217819,
						file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
						date : 21,
						mime_type : 'PSijHf1zdACQvkga',
						size : 481670797220298829,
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
			chat_instance : -1854237428141536830,
			anchor_msg_id : 65,
		),
	),
);
```