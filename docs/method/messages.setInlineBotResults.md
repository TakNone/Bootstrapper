# messages.setInlineBotResults

**Description** : *Answer an inline query, for bots only*

**Layer** : 237

```tl
messages.setInlineBotResults#bb12a419 flags:# gallery:flags.0?true private:flags.1?true query_id:long results:Vector<InputBotInlineResult> cache_time:int next_offset:flags.2?string switch_pm:flags.3?InlineBotSwitchPM switch_webview:flags.4?InlineBotWebView = Bool;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **gallery** | [`flags.0?true`](type/true) | Set this flag if the results are composed of media files |
| **private** | [`flags.1?true`](type/true) | Set this flag if results may be cached on the server side only for the user that sent the query. By default, results may be returned to any user who sends the same query |
| <mark>query_id</mark> | [`long`](type/long) | Unique identifier for the answered query |
| <mark>results</mark> | [`Vector<InputBotInlineResult>`](type/InputBotInlineResult) | Vector of results for the inline query |
| <mark>cache_time</mark> | [`int`](type/int) | The maximum amount of time in seconds that the result of the inline query may be cached on the server. Defaults to 300 |
| **next_offset** | [`flags.2?string`](type/string) | Pass the offset that a client should send in the next query with the same text to receive more results. Pass an empty string if there are no more results or if you don't support pagination. Offset length can't exceed 64 bytes |
| **switch_pm** | [`flags.3?InlineBotSwitchPM`](type/InlineBotSwitchPM) | If passed, clients will display a button on top of the remaining inline result list with the specified text, that switches the user to a private chat with the bot and sends the bot a start message with a certain parameter |
| **switch_webview** | [`flags.4?InlineBotWebView`](type/InlineBotWebView) | If passed, clients will display a button on top of the remaining inline result list with the specified text, that switches the user to the specified inline mode mini app |

---

## Result

[Bool](type/Bool)

---

## Possible Errors

| Type | Code | Description |
| :---: | :---: | :--- |
| **ARTICLE_TITLE_EMPTY** | `400` | The title of the article is empty |
| **AUDIO_CONTENT_URL_EMPTY** | `400` | The remote URL specified in the content field is empty |
| **AUDIO_TITLE_EMPTY** | `400` | An empty audio title was provided |
| **BUTTON_DATA_INVALID** | `400` | The data of one or more of the buttons you provided is invalid |
| **BUTTON_TYPE_INVALID** | `400` | The type of one or more of the buttons you provided is invalid |
| **BUTTON_URL_INVALID** | `400` | Button URL invalid |
| **DOCUMENT_INVALID** | `400` | The specified document is invalid |
| **FILE_CONTENT_TYPE_INVALID** | `400` | File content-type is invalid |
| **FILE_TITLE_EMPTY** | `400` | An empty file title was specified |
| **GIF_CONTENT_TYPE_INVALID** | `400` | GIF content-type invalid |
| **MEDIA_CAPTION_TOO_LONG** | `400` | The caption is too long |
| **MESSAGE_EMPTY** | `400` | The provided message is empty |
| **MESSAGE_TOO_LONG** | `400` | The provided message is too long |
| **NEXT_OFFSET_INVALID** | `400` | The specified offset is longer than 64 bytes |
| **PEER_TYPES_INVALID** | `400` | The passed keyboardButtonSwitchInline.peer_types field is invalid |
| **PHOTO_CONTENT_TYPE_INVALID** | `400` | Photo mime-type invalid |
| **PHOTO_CONTENT_URL_EMPTY** | `400` | Photo URL invalid |
| **PHOTO_INVALID** | `400` | Photo invalid |
| **PHOTO_THUMB_URL_EMPTY** | `400` | Photo thumbnail URL is empty |
| **QUERY_ID_INVALID** | `400` | The query ID is invalid |
| **REPLY_MARKUP_INVALID** | `400` | The provided reply markup is invalid |
| **RESULTS_TOO_MUCH** | `400` | Too many results were provided |
| **RESULT_ID_DUPLICATE** | `400` | You provided a duplicate result ID |
| **RESULT_ID_INVALID** | `400` | One of the specified result IDs is invalid |
| **RESULT_TYPE_INVALID** | `400` | Result type invalid |
| **SEND_MESSAGE_MEDIA_INVALID** | `400` | Invalid media provided |
| **SEND_MESSAGE_TYPE_INVALID** | `400` | The message type is invalid |
| **START_PARAM_EMPTY** | `400` | The start parameter is empty |
| **START_PARAM_INVALID** | `400` | Start parameter invalid |
| **STICKER_DOCUMENT_INVALID** | `400` | The specified sticker document is invalid |
| **SWITCH_PM_TEXT_EMPTY** | `400` | The switch_pm.text field was empty |
| **SWITCH_WEBVIEW_URL_INVALID** | `400` | The URL specified in switch_webview.url is invalid! |
| **URL_INVALID** | `400` | Invalid URL provided |
| **USER_BOT_INVALID** | `403` | User accounts must provide the bot method parameter when calling this method. If there is no such method parameter, this method can only be invoked by bot accounts |
| **USER_BOT_REQUIRED** | `400` | This method can only be called by a bot |
| **VIDEO_CONTENT_TYPE_INVALID** | `400` | The video's content type is invalid |
| **VIDEO_TITLE_EMPTY** | `400` | The specified video title is empty |
| **WEBDOCUMENT_INVALID** | `400` | Invalid webdocument URL provided |
| **WEBDOCUMENT_MIME_INVALID** | `400` | Invalid webdocument mime type provided |
| **WEBDOCUMENT_SIZE_TOO_BIG** | `400` | Webdocument is too big! |
| **WEBDOCUMENT_URL_EMPTY** | `400` | The passed web document URL is empty |
| **WEBDOCUMENT_URL_INVALID** | `400` | The specified webdocument URL is invalid |

---

## Example

```php
$bool = $client->messages->setInlineBotResults(
	gallery : true,
	private : true,
	query_id : -9184753061789444972,
	results : array(
		$client->inputBotInlineResult(
			id : 'bpnkTf8D5JHVgOoY',
			type : 'hNAXrTEYsuJS3bg5',
			title : '1bc9UaITpeut62qd',
			description : 'UIhSEkMFtLn540Kl',
			url : 'https://docs.liveproto.dev',
			thumb : $client->inputWebDocument(
				url : 'https://docs.liveproto.dev',
				size : 48,
				mime_type : 'N7iarCym3zKjPOBc',
				attributes : array(
					$client->documentAttributeImageSize(
						w : 26,
						h : 44,
					),
					$client->documentAttributeAnimated(),
					$client->documentAttributeSticker(
						mask : true,
						alt : 'E6ZxKq9fVSTn74kj',
						stickerset : $client->inputStickerSetEmpty(...),
						mask_coords : $client->maskCoords(...),
					),
					$client->documentAttributeVideo(
						round_message : true,
						supports_streaming : true,
						nosound : true,
						duration : 1285024.7138671875,
						w : 62,
						h : 91,
						preload_prefix_size : 76,
						video_start_ts : -827857.3271484375,
						video_codec : '6SFZ8MQAKVYTlqC4',
					),
					$client->documentAttributeAudio(
						voice : true,
						duration : 6,
						title : 'tGZP2rEjAiakw35d',
						performer : 'D9J34F1SlQe2hYoa',
						waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->documentAttributeFilename(
						file_name : 'TURgbqH5L13NFB0M',
					),
					$client->documentAttributeHasStickers(),
					$client->documentAttributeCustomEmoji(
						free : true,
						text_color : true,
						alt : 'BuToHJhpFSUOmwPX',
						stickerset : $client->inputStickerSetEmpty(...),
					),
				),
			),
			content : $client->inputWebDocument(
				url : 'https://docs.liveproto.dev',
				size : 24,
				mime_type : 'BeDnim3bvUIo4x2R',
				attributes : array(
					$client->documentAttributeImageSize(
						w : 84,
						h : 36,
					),
					$client->documentAttributeAnimated(),
					$client->documentAttributeSticker(
						mask : true,
						alt : 'WUvBM8q3NP0zuL9g',
						stickerset : $client->inputStickerSetEmpty(...),
						mask_coords : $client->maskCoords(...),
					),
					$client->documentAttributeVideo(
						round_message : true,
						supports_streaming : true,
						nosound : true,
						duration : -1460716.759765625,
						w : 66,
						h : 31,
						preload_prefix_size : 83,
						video_start_ts : 672067.8369140625,
						video_codec : '92unF0lki8gWjytI',
					),
					$client->documentAttributeAudio(
						voice : true,
						duration : 83,
						title : 'PI3v2MDr8CfSoTVt',
						performer : 'XxqEuM1ywrsVfOtc',
						waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
					),
					$client->documentAttributeFilename(
						file_name : 'DIPOMnTkvVuZF2bg',
					),
					$client->documentAttributeHasStickers(),
					$client->documentAttributeCustomEmoji(
						free : true,
						text_color : true,
						alt : 'Bo9g14Zk7iVbd5zt',
						stickerset : $client->inputStickerSetEmpty(...),
					),
				),
			),
			send_message : $client->inputBotInlineMessageMediaAuto(
				invert_media : true,
				message : '6O7KZBpyXG2qvuaw',
				entities : array(
					$client->messageEntityUnknown(
						offset : 0,
						length : 7,
					),
					$client->messageEntityMention(
						offset : 0,
						length : 82,
					),
					$client->messageEntityHashtag(
						offset : 0,
						length : 50,
					),
					$client->messageEntityBotCommand(
						offset : 0,
						length : 39,
					),
					$client->messageEntityUrl(
						offset : 0,
						length : 25,
					),
					$client->messageEntityEmail(
						offset : 0,
						length : 76,
					),
					$client->messageEntityBold(
						offset : 0,
						length : 75,
					),
					$client->messageEntityItalic(
						offset : 0,
						length : 86,
					),
					$client->messageEntityCode(
						offset : 0,
						length : 11,
					),
					$client->messageEntityPre(
						offset : 0,
						length : 80,
						language : 'WHaTnPtdUzwlobsi',
					),
					$client->messageEntityTextUrl(
						offset : 0,
						length : 90,
						url : 'https://docs.liveproto.dev',
					),
					$client->messageEntityMentionName(
						offset : 0,
						length : 5,
						user_id : -2486022042862272779,
					),
					$client->inputMessageEntityMentionName(
						offset : 0,
						length : 2,
						user_id : $client->get_input_user(user : '@TakNone'),
					),
					$client->messageEntityPhone(
						offset : 0,
						length : 20,
					),
					$client->messageEntityCashtag(
						offset : 0,
						length : 16,
					),
					$client->messageEntityUnderline(
						offset : 0,
						length : 42,
					),
					$client->messageEntityStrike(
						offset : 0,
						length : 77,
					),
					$client->messageEntityBankCard(
						offset : 0,
						length : 16,
					),
					$client->messageEntitySpoiler(
						offset : 0,
						length : 47,
					),
					$client->messageEntityCustomEmoji(
						offset : 0,
						length : 77,
						document_id : -7054086843368643955,
					),
					$client->messageEntityBlockquote(
						collapsed : true,
						offset : 0,
						length : 72,
					),
					$client->messageEntityFormattedDate(
						relative : true,
						short_time : true,
						long_time : true,
						short_date : true,
						long_date : true,
						day_of_week : true,
						offset : 0,
						length : 59,
						date : 13,
					),
					$client->messageEntityDiffInsert(
						offset : 0,
						length : 62,
					),
					$client->messageEntityDiffReplace(
						offset : 0,
						length : 58,
						old_text : 'EfSNDkod0iCzwx16',
					),
					$client->messageEntityDiffDelete(
						offset : 0,
						length : 16,
					),
					$client->messageEntityTonAddress(
						offset : 0,
						length : 39,
					),
				),
				reply_markup : $client->replyKeyboardHide(
					selective : true,
				),
			),
		),
		$client->inputBotInlineResultPhoto(
			id : 'TlbuR7viyQLnVoJe',
			type : 'Ju2DV9IRHzsPhLcA',
			photo : $client->inputPhotoEmpty(),
			send_message : $client->inputBotInlineMessageMediaAuto(
				invert_media : true,
				message : 'vnpcEU6uCHtBZ52e',
				entities : array(
					$client->messageEntityUnknown(
						offset : 0,
						length : 42,
					),
					$client->messageEntityMention(
						offset : 0,
						length : 14,
					),
					$client->messageEntityHashtag(
						offset : 0,
						length : 79,
					),
					$client->messageEntityBotCommand(
						offset : 0,
						length : 79,
					),
					$client->messageEntityUrl(
						offset : 0,
						length : 26,
					),
					$client->messageEntityEmail(
						offset : 0,
						length : 7,
					),
					$client->messageEntityBold(
						offset : 0,
						length : 1,
					),
					$client->messageEntityItalic(
						offset : 0,
						length : 33,
					),
					$client->messageEntityCode(
						offset : 0,
						length : 11,
					),
					$client->messageEntityPre(
						offset : 0,
						length : 87,
						language : 'c83wKnuJ9G0so1va',
					),
					$client->messageEntityTextUrl(
						offset : 0,
						length : 41,
						url : 'https://docs.liveproto.dev',
					),
					$client->messageEntityMentionName(
						offset : 0,
						length : 46,
						user_id : 5694249360820609711,
					),
					$client->inputMessageEntityMentionName(
						offset : 0,
						length : 22,
						user_id : $client->get_input_user(user : '@TakNone'),
					),
					$client->messageEntityPhone(
						offset : 0,
						length : 21,
					),
					$client->messageEntityCashtag(
						offset : 0,
						length : 11,
					),
					$client->messageEntityUnderline(
						offset : 0,
						length : 35,
					),
					$client->messageEntityStrike(
						offset : 0,
						length : 36,
					),
					$client->messageEntityBankCard(
						offset : 0,
						length : 42,
					),
					$client->messageEntitySpoiler(
						offset : 0,
						length : 56,
					),
					$client->messageEntityCustomEmoji(
						offset : 0,
						length : 94,
						document_id : 5781247816046676380,
					),
					$client->messageEntityBlockquote(
						collapsed : true,
						offset : 0,
						length : 49,
					),
					$client->messageEntityFormattedDate(
						relative : true,
						short_time : true,
						long_time : true,
						short_date : true,
						long_date : true,
						day_of_week : true,
						offset : 0,
						length : 75,
						date : 1,
					),
					$client->messageEntityDiffInsert(
						offset : 0,
						length : 75,
					),
					$client->messageEntityDiffReplace(
						offset : 0,
						length : 49,
						old_text : 'POZ8C4bBDtuxfl1T',
					),
					$client->messageEntityDiffDelete(
						offset : 0,
						length : 99,
					),
					$client->messageEntityTonAddress(
						offset : 0,
						length : 52,
					),
				),
				reply_markup : $client->replyKeyboardHide(
					selective : true,
				),
			),
		),
		$client->inputBotInlineResultDocument(
			id : 'TzNhrpLx49XcGURj',
			type : 'RD94arCLfiGWhbSk',
			title : 'm6M8A4IBFbeyt9Wf',
			description : 'ueoI3HhqvrWayVF5',
			document : $client->inputDocumentEmpty(),
			send_message : $client->inputBotInlineMessageMediaAuto(
				invert_media : true,
				message : 'RMvHg3k5NdVFu2xX',
				entities : array(
					$client->messageEntityUnknown(
						offset : 0,
						length : 11,
					),
					$client->messageEntityMention(
						offset : 0,
						length : 34,
					),
					$client->messageEntityHashtag(
						offset : 0,
						length : 33,
					),
					$client->messageEntityBotCommand(
						offset : 0,
						length : 100,
					),
					$client->messageEntityUrl(
						offset : 0,
						length : 8,
					),
					$client->messageEntityEmail(
						offset : 0,
						length : 63,
					),
					$client->messageEntityBold(
						offset : 0,
						length : 27,
					),
					$client->messageEntityItalic(
						offset : 0,
						length : 93,
					),
					$client->messageEntityCode(
						offset : 0,
						length : 58,
					),
					$client->messageEntityPre(
						offset : 0,
						length : 96,
						language : 'zXArciVEbPmW4wg1',
					),
					$client->messageEntityTextUrl(
						offset : 0,
						length : 0,
						url : 'https://docs.liveproto.dev',
					),
					$client->messageEntityMentionName(
						offset : 0,
						length : 13,
						user_id : -5431886109594074600,
					),
					$client->inputMessageEntityMentionName(
						offset : 0,
						length : 36,
						user_id : $client->get_input_user(user : '@TakNone'),
					),
					$client->messageEntityPhone(
						offset : 0,
						length : 78,
					),
					$client->messageEntityCashtag(
						offset : 0,
						length : 28,
					),
					$client->messageEntityUnderline(
						offset : 0,
						length : 0,
					),
					$client->messageEntityStrike(
						offset : 0,
						length : 64,
					),
					$client->messageEntityBankCard(
						offset : 0,
						length : 62,
					),
					$client->messageEntitySpoiler(
						offset : 0,
						length : 25,
					),
					$client->messageEntityCustomEmoji(
						offset : 0,
						length : 62,
						document_id : 3398701595544350665,
					),
					$client->messageEntityBlockquote(
						collapsed : true,
						offset : 0,
						length : 88,
					),
					$client->messageEntityFormattedDate(
						relative : true,
						short_time : true,
						long_time : true,
						short_date : true,
						long_date : true,
						day_of_week : true,
						offset : 0,
						length : 98,
						date : 2,
					),
					$client->messageEntityDiffInsert(
						offset : 0,
						length : 3,
					),
					$client->messageEntityDiffReplace(
						offset : 0,
						length : 33,
						old_text : 'tOSgf2E1FsrGaLqk',
					),
					$client->messageEntityDiffDelete(
						offset : 0,
						length : 90,
					),
					$client->messageEntityTonAddress(
						offset : 0,
						length : 44,
					),
				),
				reply_markup : $client->replyKeyboardHide(
					selective : true,
				),
			),
		),
		$client->inputBotInlineResultGame(
			id : 'CWkdw7nPFSmN9f2Z',
			short_name : 'cyPD8ubNeVhKBSxm',
			send_message : $client->inputBotInlineMessageMediaAuto(
				invert_media : true,
				message : 'gN74AMbeY6iXG0HV',
				entities : array(
					$client->messageEntityUnknown(
						offset : 0,
						length : 55,
					),
					$client->messageEntityMention(
						offset : 0,
						length : 37,
					),
					$client->messageEntityHashtag(
						offset : 0,
						length : 97,
					),
					$client->messageEntityBotCommand(
						offset : 0,
						length : 33,
					),
					$client->messageEntityUrl(
						offset : 0,
						length : 56,
					),
					$client->messageEntityEmail(
						offset : 0,
						length : 95,
					),
					$client->messageEntityBold(
						offset : 0,
						length : 41,
					),
					$client->messageEntityItalic(
						offset : 0,
						length : 93,
					),
					$client->messageEntityCode(
						offset : 0,
						length : 87,
					),
					$client->messageEntityPre(
						offset : 0,
						length : 52,
						language : 'y5Oig4smvPDG1QeZ',
					),
					$client->messageEntityTextUrl(
						offset : 0,
						length : 59,
						url : 'https://docs.liveproto.dev',
					),
					$client->messageEntityMentionName(
						offset : 0,
						length : 17,
						user_id : -2768978855492433207,
					),
					$client->inputMessageEntityMentionName(
						offset : 0,
						length : 60,
						user_id : $client->get_input_user(user : '@TakNone'),
					),
					$client->messageEntityPhone(
						offset : 0,
						length : 49,
					),
					$client->messageEntityCashtag(
						offset : 0,
						length : 70,
					),
					$client->messageEntityUnderline(
						offset : 0,
						length : 14,
					),
					$client->messageEntityStrike(
						offset : 0,
						length : 30,
					),
					$client->messageEntityBankCard(
						offset : 0,
						length : 2,
					),
					$client->messageEntitySpoiler(
						offset : 0,
						length : 90,
					),
					$client->messageEntityCustomEmoji(
						offset : 0,
						length : 83,
						document_id : -5549297394979796103,
					),
					$client->messageEntityBlockquote(
						collapsed : true,
						offset : 0,
						length : 16,
					),
					$client->messageEntityFormattedDate(
						relative : true,
						short_time : true,
						long_time : true,
						short_date : true,
						long_date : true,
						day_of_week : true,
						offset : 0,
						length : 81,
						date : 79,
					),
					$client->messageEntityDiffInsert(
						offset : 0,
						length : 47,
					),
					$client->messageEntityDiffReplace(
						offset : 0,
						length : 90,
						old_text : 'sUCmra8Zz5x0Q6cK',
					),
					$client->messageEntityDiffDelete(
						offset : 0,
						length : 42,
					),
					$client->messageEntityTonAddress(
						offset : 0,
						length : 3,
					),
				),
				reply_markup : $client->replyKeyboardHide(
					selective : true,
				),
			),
		),
	),
	cache_time : 93,
	next_offset : 'vIscAa6NPF5omph3',
	switch_pm : $client->inlineBotSwitchPM(
		text : '5VIjYzZbLg27KtFJ',
		start_param : 't5nqj8BGbLgPs0UK',
	),
	switch_webview : $client->inlineBotWebView(
		text : 'uQizd9UJxD8P0VWC',
		url : 'https://docs.liveproto.dev',
	),
);
```