# feed.translatePosts

**Layer** : 237

```tl
feed.translatePosts#e6d7795e posts:Vector<InputFeedPost> to_lang:string = messages.TranslatedText;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>posts</mark> | [`Vector<InputFeedPost>`](type/InputFeedPost) | NOTHING |
| <mark>to_lang</mark> | [`string`](type/string) | NOTHING |

---

## Result

[messages.TranslatedText](type/messages.TranslatedText)

---

## Example

```php
$messagesTranslatedText = $client->feed->translatePosts(
	posts : array(
		$client->inputFeedPost(
			peer : $client->get_input_peer(peer : '@LiveProtoChat'),
			msg_id : 47,
		),
		$client->inputFeedPostText(
			text : $client->textWithEntities(
				text : 'fZt90g6DFonGTy38',
				entities : array(
					$client->messageEntityUnknown(
						offset : 0,
						length : 91,
					),
					$client->messageEntityMention(
						offset : 0,
						length : 55,
					),
					$client->messageEntityHashtag(
						offset : 0,
						length : 46,
					),
					$client->messageEntityBotCommand(
						offset : 0,
						length : 89,
					),
					$client->messageEntityUrl(
						offset : 0,
						length : 88,
					),
					$client->messageEntityEmail(
						offset : 0,
						length : 62,
					),
					$client->messageEntityBold(
						offset : 0,
						length : 10,
					),
					$client->messageEntityItalic(
						offset : 0,
						length : 37,
					),
					$client->messageEntityCode(
						offset : 0,
						length : 92,
					),
					$client->messageEntityPre(
						offset : 0,
						length : 11,
						language : 'yAqmj9n7P6coJbtD',
					),
					$client->messageEntityTextUrl(
						offset : 0,
						length : 83,
						url : 'https://docs.liveproto.dev',
					),
					$client->messageEntityMentionName(
						offset : 0,
						length : 90,
						user_id : 4590525133098871758,
					),
					$client->inputMessageEntityMentionName(
						offset : 0,
						length : 47,
						user_id : $client->get_input_user(user : '@TakNone'),
					),
					$client->messageEntityPhone(
						offset : 0,
						length : 0,
					),
					$client->messageEntityCashtag(
						offset : 0,
						length : 18,
					),
					$client->messageEntityUnderline(
						offset : 0,
						length : 65,
					),
					$client->messageEntityStrike(
						offset : 0,
						length : 81,
					),
					$client->messageEntityBankCard(
						offset : 0,
						length : 21,
					),
					$client->messageEntitySpoiler(
						offset : 0,
						length : 89,
					),
					$client->messageEntityCustomEmoji(
						offset : 0,
						length : 28,
						document_id : -5962620374636290716,
					),
					$client->messageEntityBlockquote(
						collapsed : true,
						offset : 0,
						length : 82,
					),
					$client->messageEntityFormattedDate(
						relative : true,
						short_time : true,
						long_time : true,
						short_date : true,
						long_date : true,
						day_of_week : true,
						offset : 0,
						length : 86,
						date : 47,
					),
					$client->messageEntityDiffInsert(
						offset : 0,
						length : 10,
					),
					$client->messageEntityDiffReplace(
						offset : 0,
						length : 82,
						old_text : 'uTNisR3nPZaK4kDp',
					),
					$client->messageEntityDiffDelete(
						offset : 0,
						length : 88,
					),
					$client->messageEntityTonAddress(
						offset : 0,
						length : 80,
					),
				),
			),
		),
	),
	to_lang : 'WcMqDXvmrEhCPk1A',
);
```