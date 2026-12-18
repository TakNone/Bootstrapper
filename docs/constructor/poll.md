# poll

**Description** : *Poll*

**Layer** : 237

```tl
poll#966e2dbf id:long flags:# closed:flags.0?true public_voters:flags.1?true multiple_choice:flags.2?true quiz:flags.3?true open_answers:flags.6?true revoting_disabled:flags.7?true shuffle_answers:flags.8?true hide_results_until_close:flags.9?true creator:flags.10?true subscribers_only:flags.11?true question:TextWithEntities answers:Vector<PollAnswer> close_period:flags.4?int close_date:flags.5?int countries_iso2:flags.12?Vector<string> hash:long = Poll;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>id</mark> | [`long`](type/long) | ID of the poll |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **closed** | [`flags.0?true`](type/true) | Whether the poll is closed and doesn't accept any more answers |
| **public_voters** | [`flags.1?true`](type/true) | Whether cast votes are publicly visible to all users (non-anonymous poll) |
| **multiple_choice** | [`flags.2?true`](type/true) | Whether multiple options can be chosen as answer |
| **quiz** | [`flags.3?true`](type/true) | Whether this is a quiz (with wrong and correct answers, results shown in the return type). When creating a poll, the correct answers are specified in inputMediaPoll.correct_answers |
| **open_answers** | [`flags.6?true`](type/true) | Whether users can add new answer options after the poll is created, see open-answer polls » |
| **revoting_disabled** | [`flags.7?true`](type/true) | If set, users cannot change their vote after casting it |
| **shuffle_answers** | [`flags.8?true`](type/true) | Whether answer options are displayed in a randomized order to each user |
| **hide_results_until_close** | [`flags.9?true`](type/true) | Whether vote results are hidden from all participants until the poll is closed |
| **creator** | [`flags.10?true`](type/true) | Whether the current user created this poll |
| **subscribers_only** | [`flags.11?true`](type/true) | Whether only subscribers can vote: a user may vote only if they are currently a member of the channel/supergroup and joined it at least 24 hours before the poll was posted, see subscriber-only polls » |
| <mark>question</mark> | [`TextWithEntities`](type/TextWithEntities) | The question of the poll (only Premium users can use custom emoji entities here) |
| <mark>answers</mark> | [`Vector<PollAnswer>`](type/PollAnswer) | The possible answers (2-poll_answers_max), vote using messages.sendVote |
| **close_period** | [`flags.4?int`](type/int) | Amount of time in seconds the poll will be active after creation, up to poll_close_period_max » seconds. Can't be used together with close_date |
| **close_date** | [`flags.5?int`](type/int) | Point in time (Unix timestamp) when the poll will be automatically closed. Up to poll_close_period_max » seconds in the future; can't be used together with close_period |
| **countries_iso2** | [`flags.12?Vector<string>`](type/string) | If set, only users from the specified ISO 3166-1 alpha-2 country codes may vote, see country-restricted polls »; a user may vote only if the phone_country_iso2 » configuration parameter is contained in this list |
| <mark>hash</mark> | [`long`](type/long) | Hash for use with messages.getPollResults |

---

## Type

[Poll](type/Poll)

---

## Example

```php
$poll = $client->poll(
	id : -6003691907704964115,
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
		text : 'lDV2GF3mHizucZ9P',
		entities : array(
			$client->messageEntityUnknown(
				offset : 0,
				length : 58,
			),
			$client->messageEntityMention(
				offset : 0,
				length : 26,
			),
			$client->messageEntityHashtag(
				offset : 0,
				length : 64,
			),
			$client->messageEntityBotCommand(
				offset : 0,
				length : 41,
			),
			$client->messageEntityUrl(
				offset : 0,
				length : 12,
			),
			$client->messageEntityEmail(
				offset : 0,
				length : 7,
			),
			$client->messageEntityBold(
				offset : 0,
				length : 30,
			),
			$client->messageEntityItalic(
				offset : 0,
				length : 31,
			),
			$client->messageEntityCode(
				offset : 0,
				length : 66,
			),
			$client->messageEntityPre(
				offset : 0,
				length : 31,
				language : 'BPpqkJF2AW6YyeCl',
			),
			$client->messageEntityTextUrl(
				offset : 0,
				length : 56,
				url : 'https://docs.liveproto.dev',
			),
			$client->messageEntityMentionName(
				offset : 0,
				length : 58,
				user_id : 1028897728231188405,
			),
			$client->inputMessageEntityMentionName(
				offset : 0,
				length : 65,
				user_id : $client->get_input_user(user : '@TakNone'),
			),
			$client->messageEntityPhone(
				offset : 0,
				length : 2,
			),
			$client->messageEntityCashtag(
				offset : 0,
				length : 46,
			),
			$client->messageEntityUnderline(
				offset : 0,
				length : 72,
			),
			$client->messageEntityStrike(
				offset : 0,
				length : 79,
			),
			$client->messageEntityBankCard(
				offset : 0,
				length : 85,
			),
			$client->messageEntitySpoiler(
				offset : 0,
				length : 66,
			),
			$client->messageEntityCustomEmoji(
				offset : 0,
				length : 96,
				document_id : -4114428798518803887,
			),
			$client->messageEntityBlockquote(
				collapsed : true,
				offset : 0,
				length : 50,
			),
			$client->messageEntityFormattedDate(
				relative : true,
				short_time : true,
				long_time : true,
				short_date : true,
				long_date : true,
				day_of_week : true,
				offset : 0,
				length : 48,
				date : 20,
			),
			$client->messageEntityDiffInsert(
				offset : 0,
				length : 74,
			),
			$client->messageEntityDiffReplace(
				offset : 0,
				length : 12,
				old_text : 'tOegnFlrLbWU92AH',
			),
			$client->messageEntityDiffDelete(
				offset : 0,
				length : 94,
			),
			$client->messageEntityTonAddress(
				offset : 0,
				length : 23,
			),
		),
	),
	answers : array(
		$client->pollAnswer(
			text : $client->textWithEntities(
				text : 'AsSGykjBdVmexFHY',
				entities : array(
					$client->messageEntityUnknown(
						offset : 0,
						length : 70,
					),
					$client->messageEntityMention(
						offset : 0,
						length : 46,
					),
					$client->messageEntityHashtag(
						offset : 0,
						length : 75,
					),
					$client->messageEntityBotCommand(
						offset : 0,
						length : 66,
					),
					$client->messageEntityUrl(
						offset : 0,
						length : 90,
					),
					$client->messageEntityEmail(
						offset : 0,
						length : 81,
					),
					$client->messageEntityBold(
						offset : 0,
						length : 63,
					),
					$client->messageEntityItalic(
						offset : 0,
						length : 49,
					),
					$client->messageEntityCode(
						offset : 0,
						length : 85,
					),
					$client->messageEntityPre(
						offset : 0,
						length : 79,
						language : 'v5g0iBw9nX1QIdDx',
					),
					$client->messageEntityTextUrl(
						offset : 0,
						length : 17,
						url : 'https://docs.liveproto.dev',
					),
					$client->messageEntityMentionName(
						offset : 0,
						length : 38,
						user_id : 8654771510762287427,
					),
					$client->inputMessageEntityMentionName(
						offset : 0,
						length : 84,
						user_id : $client->get_input_user(user : '@TakNone'),
					),
					$client->messageEntityPhone(
						offset : 0,
						length : 66,
					),
					$client->messageEntityCashtag(
						offset : 0,
						length : 81,
					),
					$client->messageEntityUnderline(
						offset : 0,
						length : 13,
					),
					$client->messageEntityStrike(
						offset : 0,
						length : 100,
					),
					$client->messageEntityBankCard(
						offset : 0,
						length : 69,
					),
					$client->messageEntitySpoiler(
						offset : 0,
						length : 45,
					),
					$client->messageEntityCustomEmoji(
						offset : 0,
						length : 72,
						document_id : 4907247566304500464,
					),
					$client->messageEntityBlockquote(
						collapsed : true,
						offset : 0,
						length : 50,
					),
					$client->messageEntityFormattedDate(
						relative : true,
						short_time : true,
						long_time : true,
						short_date : true,
						long_date : true,
						day_of_week : true,
						offset : 0,
						length : 25,
						date : 10,
					),
					$client->messageEntityDiffInsert(
						offset : 0,
						length : 82,
					),
					$client->messageEntityDiffReplace(
						offset : 0,
						length : 97,
						old_text : 'WE2MrH3n9YU0Lpig',
					),
					$client->messageEntityDiffDelete(
						offset : 0,
						length : 60,
					),
					$client->messageEntityTonAddress(
						offset : 0,
						length : 8,
					),
				),
			),
			option : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			media : $client->messageMediaEmpty(),
			added_by : $client->peerUser(
				user_id : 2127947198508352057,
			),
			date : 33,
		),
		$client->inputPollAnswer(
			text : $client->textWithEntities(
				text : 'qKBez0NX8osQDO42',
				entities : array(
					$client->messageEntityUnknown(
						offset : 0,
						length : 20,
					),
					$client->messageEntityMention(
						offset : 0,
						length : 47,
					),
					$client->messageEntityHashtag(
						offset : 0,
						length : 85,
					),
					$client->messageEntityBotCommand(
						offset : 0,
						length : 89,
					),
					$client->messageEntityUrl(
						offset : 0,
						length : 22,
					),
					$client->messageEntityEmail(
						offset : 0,
						length : 52,
					),
					$client->messageEntityBold(
						offset : 0,
						length : 23,
					),
					$client->messageEntityItalic(
						offset : 0,
						length : 18,
					),
					$client->messageEntityCode(
						offset : 0,
						length : 59,
					),
					$client->messageEntityPre(
						offset : 0,
						length : 43,
						language : 'u9BJH4imbQKztAxF',
					),
					$client->messageEntityTextUrl(
						offset : 0,
						length : 63,
						url : 'https://docs.liveproto.dev',
					),
					$client->messageEntityMentionName(
						offset : 0,
						length : 44,
						user_id : -3562310856943653046,
					),
					$client->inputMessageEntityMentionName(
						offset : 0,
						length : 93,
						user_id : $client->get_input_user(user : '@TakNone'),
					),
					$client->messageEntityPhone(
						offset : 0,
						length : 73,
					),
					$client->messageEntityCashtag(
						offset : 0,
						length : 62,
					),
					$client->messageEntityUnderline(
						offset : 0,
						length : 1,
					),
					$client->messageEntityStrike(
						offset : 0,
						length : 73,
					),
					$client->messageEntityBankCard(
						offset : 0,
						length : 95,
					),
					$client->messageEntitySpoiler(
						offset : 0,
						length : 82,
					),
					$client->messageEntityCustomEmoji(
						offset : 0,
						length : 83,
						document_id : -7133089448009384890,
					),
					$client->messageEntityBlockquote(
						collapsed : true,
						offset : 0,
						length : 50,
					),
					$client->messageEntityFormattedDate(
						relative : true,
						short_time : true,
						long_time : true,
						short_date : true,
						long_date : true,
						day_of_week : true,
						offset : 0,
						length : 71,
						date : 37,
					),
					$client->messageEntityDiffInsert(
						offset : 0,
						length : 84,
					),
					$client->messageEntityDiffReplace(
						offset : 0,
						length : 28,
						old_text : 'Uj7IDZCkVQMPvFKW',
					),
					$client->messageEntityDiffDelete(
						offset : 0,
						length : 0,
					),
					$client->messageEntityTonAddress(
						offset : 0,
						length : 40,
					),
				),
			),
			media : $client->get_input_media_uploaded(path : 'file.mp4',file_type : Tak\Liveproto\Enums\FileType::DOCUMENT),
		),
	),
	close_period : 97,
	close_date : 31,
	countries_iso2 : array('AsrSyl2w6x07uImW'),
	hash : 0,
);
```