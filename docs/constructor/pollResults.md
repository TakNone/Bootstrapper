# pollResults

**Description** : *Results of poll*

**Layer** : 237

```tl
pollResults#ba7bb15e flags:# min:flags.0?true has_unread_votes:flags.6?true can_view_stats:flags.7?true results:flags.1?Vector<PollAnswerVoters> total_voters:flags.2?int recent_voters:flags.3?Vector<Peer> solution:flags.4?string solution_entities:flags.4?Vector<MessageEntity> solution_media:flags.5?MessageMedia = PollResults;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **min** | [`flags.0?true`](type/true) | Similar to min objects, used for poll constructors that are the same for all users so they don't have the option chosen by the current user (you can use messages.getPollResults to get the full poll results) |
| **has_unread_votes** | [`flags.6?true`](type/true) | Whether there are unread votes in this non-anonymous poll, see polls » |
| **can_view_stats** | [`flags.7?true`](type/true) | Whether the current user can view detailed poll statistics » |
| **results** | [`flags.1?Vector<PollAnswerVoters>`](type/PollAnswerVoters) | Poll results |
| **total_voters** | [`flags.2?int`](type/int) | Total number of people that voted in the poll |
| **recent_voters** | [`flags.3?Vector<Peer>`](type/Peer) | IDs of the last users that recently voted in the poll |
| **solution** | [`flags.4?string`](type/string) | Explanation of quiz solution |
| **solution_entities** | [`flags.4?Vector<MessageEntity>`](type/MessageEntity) | Message entities for styled text in quiz solution |
| **solution_media** | [`flags.5?MessageMedia`](type/MessageMedia) | Optional media attachment shown alongside the quiz solution explanation |

---

## Type

[PollResults](type/PollResults)

---

## Example

```php
$pollResults = $client->pollResults(
	min : true,
	has_unread_votes : true,
	can_view_stats : true,
	results : array(
		$client->pollAnswerVoters(
			chosen : true,
			correct : true,
			option : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			voters : 80,
			recent_voters : array(
				$client->peerUser(
					user_id : 6093839491423956146,
				),
				$client->peerChat(
					chat_id : -512476735236418789,
				),
				$client->peerChannel(
					channel_id : -8927550594741962791,
				),
			),
		),
	),
	total_voters : 24,
	recent_voters : array(
		$client->peerUser(
			user_id : -5867301501478649704,
		),
		$client->peerChat(
			chat_id : 3848638092208717559,
		),
		$client->peerChannel(
			channel_id : 3373020329757312216,
		),
	),
	solution : 'ZBajuc2JWvxQLECp',
	solution_entities : array(
		$client->messageEntityUnknown(
			offset : 0,
			length : 30,
		),
		$client->messageEntityMention(
			offset : 0,
			length : 66,
		),
		$client->messageEntityHashtag(
			offset : 0,
			length : 40,
		),
		$client->messageEntityBotCommand(
			offset : 0,
			length : 65,
		),
		$client->messageEntityUrl(
			offset : 0,
			length : 6,
		),
		$client->messageEntityEmail(
			offset : 0,
			length : 74,
		),
		$client->messageEntityBold(
			offset : 0,
			length : 49,
		),
		$client->messageEntityItalic(
			offset : 0,
			length : 69,
		),
		$client->messageEntityCode(
			offset : 0,
			length : 15,
		),
		$client->messageEntityPre(
			offset : 0,
			length : 90,
			language : 'y7g9jfZpxYuA4mbh',
		),
		$client->messageEntityTextUrl(
			offset : 0,
			length : 12,
			url : 'https://docs.liveproto.dev',
		),
		$client->messageEntityMentionName(
			offset : 0,
			length : 3,
			user_id : 683826458137225690,
		),
		$client->inputMessageEntityMentionName(
			offset : 0,
			length : 21,
			user_id : $client->get_input_user(user : '@TakNone'),
		),
		$client->messageEntityPhone(
			offset : 0,
			length : 3,
		),
		$client->messageEntityCashtag(
			offset : 0,
			length : 61,
		),
		$client->messageEntityUnderline(
			offset : 0,
			length : 35,
		),
		$client->messageEntityStrike(
			offset : 0,
			length : 30,
		),
		$client->messageEntityBankCard(
			offset : 0,
			length : 67,
		),
		$client->messageEntitySpoiler(
			offset : 0,
			length : 27,
		),
		$client->messageEntityCustomEmoji(
			offset : 0,
			length : 38,
			document_id : 285528780032822292,
		),
		$client->messageEntityBlockquote(
			collapsed : true,
			offset : 0,
			length : 79,
		),
		$client->messageEntityFormattedDate(
			relative : true,
			short_time : true,
			long_time : true,
			short_date : true,
			long_date : true,
			day_of_week : true,
			offset : 0,
			length : 38,
			date : 48,
		),
		$client->messageEntityDiffInsert(
			offset : 0,
			length : 45,
		),
		$client->messageEntityDiffReplace(
			offset : 0,
			length : 4,
			old_text : '9xS5PHa7UqtICnOl',
		),
		$client->messageEntityDiffDelete(
			offset : 0,
			length : 90,
		),
		$client->messageEntityTonAddress(
			offset : 0,
			length : 58,
		),
	),
	solution_media : $client->messageMediaEmpty(),
);
```