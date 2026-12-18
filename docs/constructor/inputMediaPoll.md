# inputMediaPoll

**Description** : *A poll*

**Layer** : 237

```tl
inputMediaPoll#883a4108 flags:# poll:Poll correct_answers:flags.0?Vector<int> attached_media:flags.3?InputMedia solution:flags.1?string solution_entities:flags.1?Vector<MessageEntity> solution_media:flags.2?InputMedia = InputMedia;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>poll</mark> | [`Poll`](type/Poll) | The poll to send |
| **correct_answers** | [`flags.0?Vector<int>`](type/int) | 0-based indices of the correct answers in the answers vector (for quiz polls) |
| **attached_media** | [`flags.3?InputMedia`](type/InputMedia) | Optional media attachment to display alongside the poll |
| **solution** | [`flags.1?string`](type/string) | Text that is shown when a user chooses an incorrect answer or taps on the lamp icon in a quiz-style poll, 0-200 characters with at most 2 line feeds |
| **solution_entities** | [`flags.1?Vector<MessageEntity>`](type/MessageEntity) | Styled text message entities for the solution explanation |
| **solution_media** | [`flags.2?InputMedia`](type/InputMedia) | Optional media attachment shown alongside the quiz solution explanation |

---

## Type

[InputMedia](type/InputMedia)

---

## Example

```php
$inputMedia = $client->inputMediaPoll(
	poll : $client->poll(
		id : 7566242691077293347,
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
			text : 'mKPAFE3U4YZcItvM',
			entities : array(
				$client->messageEntityUnknown(
					offset : 0,
					length : 22,
				),
				$client->messageEntityMention(
					offset : 0,
					length : 0,
				),
				$client->messageEntityHashtag(
					offset : 0,
					length : 99,
				),
				$client->messageEntityBotCommand(
					offset : 0,
					length : 58,
				),
				$client->messageEntityUrl(
					offset : 0,
					length : 73,
				),
				$client->messageEntityEmail(
					offset : 0,
					length : 47,
				),
				$client->messageEntityBold(
					offset : 0,
					length : 7,
				),
				$client->messageEntityItalic(
					offset : 0,
					length : 93,
				),
				$client->messageEntityCode(
					offset : 0,
					length : 8,
				),
				$client->messageEntityPre(
					offset : 0,
					length : 100,
					language : 'D8V0P7rkvo4UWfNE',
				),
				$client->messageEntityTextUrl(
					offset : 0,
					length : 92,
					url : 'https://docs.liveproto.dev',
				),
				$client->messageEntityMentionName(
					offset : 0,
					length : 1,
					user_id : -8699349047151436122,
				),
				$client->inputMessageEntityMentionName(
					offset : 0,
					length : 4,
					user_id : $client->get_input_user(user : '@TakNone'),
				),
				$client->messageEntityPhone(
					offset : 0,
					length : 70,
				),
				$client->messageEntityCashtag(
					offset : 0,
					length : 5,
				),
				$client->messageEntityUnderline(
					offset : 0,
					length : 97,
				),
				$client->messageEntityStrike(
					offset : 0,
					length : 99,
				),
				$client->messageEntityBankCard(
					offset : 0,
					length : 93,
				),
				$client->messageEntitySpoiler(
					offset : 0,
					length : 48,
				),
				$client->messageEntityCustomEmoji(
					offset : 0,
					length : 97,
					document_id : -3817746349569025975,
				),
				$client->messageEntityBlockquote(
					collapsed : true,
					offset : 0,
					length : 71,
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
					date : 50,
				),
				$client->messageEntityDiffInsert(
					offset : 0,
					length : 86,
				),
				$client->messageEntityDiffReplace(
					offset : 0,
					length : 34,
					old_text : 'aqpxW0gAb1fQjh5o',
				),
				$client->messageEntityDiffDelete(
					offset : 0,
					length : 17,
				),
				$client->messageEntityTonAddress(
					offset : 0,
					length : 12,
				),
			),
		),
		answers : array(
			$client->pollAnswer(
				text : $client->textWithEntities(
					text : 'C2fK9XJzduVrh51F',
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
				option : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				media : $client->messageMediaEmpty(),
				added_by : $client->peerUser(
					user_id : -5582981548697451969,
				),
				date : 93,
			),
			$client->inputPollAnswer(
				text : $client->textWithEntities(
					text : 'VmZfDpKzO8d5rs90',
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
				media : $client->get_input_media_uploaded(path : 'file.mp4',file_type : Tak\Liveproto\Enums\FileType::DOCUMENT),
			),
		),
		close_period : 91,
		close_date : 38,
		countries_iso2 : array('QjU7wcKuaHJvVEi5'),
		hash : 0,
	),
	correct_answers : array(0),
	attached_media : $client->get_input_media_uploaded(path : 'file.mp4',file_type : Tak\Liveproto\Enums\FileType::DOCUMENT),
	solution : 'MGQga1P9KqdN7cpe',
	solution_entities : array(
		$client->messageEntityUnknown(
			offset : 0,
			length : 32,
		),
		$client->messageEntityMention(
			offset : 0,
			length : 27,
		),
		$client->messageEntityHashtag(
			offset : 0,
			length : 28,
		),
		$client->messageEntityBotCommand(
			offset : 0,
			length : 27,
		),
		$client->messageEntityUrl(
			offset : 0,
			length : 57,
		),
		$client->messageEntityEmail(
			offset : 0,
			length : 29,
		),
		$client->messageEntityBold(
			offset : 0,
			length : 31,
		),
		$client->messageEntityItalic(
			offset : 0,
			length : 30,
		),
		$client->messageEntityCode(
			offset : 0,
			length : 3,
		),
		$client->messageEntityPre(
			offset : 0,
			length : 44,
			language : 'aHyk4sgENIFbfo37',
		),
		$client->messageEntityTextUrl(
			offset : 0,
			length : 46,
			url : 'https://docs.liveproto.dev',
		),
		$client->messageEntityMentionName(
			offset : 0,
			length : 92,
			user_id : -1594783586330881309,
		),
		$client->inputMessageEntityMentionName(
			offset : 0,
			length : 64,
			user_id : $client->get_input_user(user : '@TakNone'),
		),
		$client->messageEntityPhone(
			offset : 0,
			length : 38,
		),
		$client->messageEntityCashtag(
			offset : 0,
			length : 1,
		),
		$client->messageEntityUnderline(
			offset : 0,
			length : 77,
		),
		$client->messageEntityStrike(
			offset : 0,
			length : 6,
		),
		$client->messageEntityBankCard(
			offset : 0,
			length : 24,
		),
		$client->messageEntitySpoiler(
			offset : 0,
			length : 31,
		),
		$client->messageEntityCustomEmoji(
			offset : 0,
			length : 29,
			document_id : 7864277014153141470,
		),
		$client->messageEntityBlockquote(
			collapsed : true,
			offset : 0,
			length : 11,
		),
		$client->messageEntityFormattedDate(
			relative : true,
			short_time : true,
			long_time : true,
			short_date : true,
			long_date : true,
			day_of_week : true,
			offset : 0,
			length : 61,
			date : 100,
		),
		$client->messageEntityDiffInsert(
			offset : 0,
			length : 86,
		),
		$client->messageEntityDiffReplace(
			offset : 0,
			length : 37,
			old_text : '06D84IVQ2brPXKTR',
		),
		$client->messageEntityDiffDelete(
			offset : 0,
			length : 33,
		),
		$client->messageEntityTonAddress(
			offset : 0,
			length : 27,
		),
	),
	solution_media : $client->get_input_media_uploaded(path : 'file.mp4',file_type : Tak\Liveproto\Enums\FileType::DOCUMENT),
);
```