# aiComposeTone

**Description** : *A custom AI composer tone &raquo;, used to rephrase messages in a specific style with the AI message composer*

**Layer** : 237

```tl
aiComposeTone#cff63ea9 flags:# creator:flags.0?true id:long access_hash:long slug:string title:string emoji_id:flags.1?long prompt:flags.4?string installs_count:flags.2?int author_id:flags.3?long example_english:flags.5?AiComposeToneExample = AiComposeTone;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **creator** | [`flags.0?true`](type/true) | Whether the current user is the creator of this tone |
| <mark>id</mark> | [`long`](type/long) | Tone identifier |
| <mark>access_hash</mark> | [`long`](type/long) | Tone access hash |
| <mark>slug</mark> | [`string`](type/string) | Unique tone slug, used to share and install the tone via AI compose tone links » |
| <mark>title</mark> | [`string`](type/string) | Human-readable tone name, up to aicompose_tone_title_length_max » UTF-8 characters long |
| **emoji_id** | [`flags.1?long`](type/long) | Custom emoji ID of the tone's icon |
| **prompt** | [`flags.4?string`](type/string) | The prompt that describes how the AI should rephrase messages using this tone, up to aicompose_tone_prompt_length_max » UTF-8 characters long; only present for tones created by the current user |
| **installs_count** | [`flags.2?int`](type/int) | Number of users that have installed this tone |
| **author_id** | [`flags.3?long`](type/long) | ID of the user that created this tone, if made public by the author |
| **example_english** | [`flags.5?AiComposeToneExample`](type/AiComposeToneExample) | An example showing how a sample English message is rephrased by this tone; use aicompose.getToneExample to fetch more examples |

---

## Type

[AiComposeTone](type/AiComposeTone)

---

## Example

```php
$aiComposeTone = $client->aiComposeTone(
	creator : true,
	id : 3916513647153289068,
	access_hash : 3889742693698575080,
	slug : 'B0UgbHdZOvLFc63N',
	title : 't4oqEV8f5izTsPGQ',
	emoji_id : 4931074808919481184,
	prompt : 'TPKuZVjyRLiBamgw',
	installs_count : 44,
	author_id : -3805940070710095163,
	example_english : $client->aiComposeToneExample(
		from : $client->textWithEntities(
			text : 'P7HvjGtKw46BmzSF',
			entities : array(
				$client->messageEntityUnknown(
					offset : 0,
					length : 97,
				),
				$client->messageEntityMention(
					offset : 0,
					length : 18,
				),
				$client->messageEntityHashtag(
					offset : 0,
					length : 89,
				),
				$client->messageEntityBotCommand(
					offset : 0,
					length : 15,
				),
				$client->messageEntityUrl(
					offset : 0,
					length : 3,
				),
				$client->messageEntityEmail(
					offset : 0,
					length : 98,
				),
				$client->messageEntityBold(
					offset : 0,
					length : 16,
				),
				$client->messageEntityItalic(
					offset : 0,
					length : 11,
				),
				$client->messageEntityCode(
					offset : 0,
					length : 45,
				),
				$client->messageEntityPre(
					offset : 0,
					length : 72,
					language : 'dBY5n1ucm4ltk3ZW',
				),
				$client->messageEntityTextUrl(
					offset : 0,
					length : 66,
					url : 'https://docs.liveproto.dev',
				),
				$client->messageEntityMentionName(
					offset : 0,
					length : 45,
					user_id : -6302181413037495946,
				),
				$client->inputMessageEntityMentionName(
					offset : 0,
					length : 32,
					user_id : $client->get_input_user(user : '@TakNone'),
				),
				$client->messageEntityPhone(
					offset : 0,
					length : 8,
				),
				$client->messageEntityCashtag(
					offset : 0,
					length : 52,
				),
				$client->messageEntityUnderline(
					offset : 0,
					length : 69,
				),
				$client->messageEntityStrike(
					offset : 0,
					length : 95,
				),
				$client->messageEntityBankCard(
					offset : 0,
					length : 49,
				),
				$client->messageEntitySpoiler(
					offset : 0,
					length : 85,
				),
				$client->messageEntityCustomEmoji(
					offset : 0,
					length : 58,
					document_id : -5636386628577162774,
				),
				$client->messageEntityBlockquote(
					collapsed : true,
					offset : 0,
					length : 89,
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
					date : 99,
				),
				$client->messageEntityDiffInsert(
					offset : 0,
					length : 95,
				),
				$client->messageEntityDiffReplace(
					offset : 0,
					length : 81,
					old_text : 'h4Ak9spdfi1UnwNy',
				),
				$client->messageEntityDiffDelete(
					offset : 0,
					length : 95,
				),
				$client->messageEntityTonAddress(
					offset : 0,
					length : 15,
				),
			),
		),
		to : $client->textWithEntities(
			text : '4spiegvz23S8oQdV',
			entities : array(
				$client->messageEntityUnknown(
					offset : 0,
					length : 60,
				),
				$client->messageEntityMention(
					offset : 0,
					length : 12,
				),
				$client->messageEntityHashtag(
					offset : 0,
					length : 96,
				),
				$client->messageEntityBotCommand(
					offset : 0,
					length : 71,
				),
				$client->messageEntityUrl(
					offset : 0,
					length : 36,
				),
				$client->messageEntityEmail(
					offset : 0,
					length : 61,
				),
				$client->messageEntityBold(
					offset : 0,
					length : 49,
				),
				$client->messageEntityItalic(
					offset : 0,
					length : 71,
				),
				$client->messageEntityCode(
					offset : 0,
					length : 66,
				),
				$client->messageEntityPre(
					offset : 0,
					length : 62,
					language : '8hOx2LYPGi0HDeqo',
				),
				$client->messageEntityTextUrl(
					offset : 0,
					length : 88,
					url : 'https://docs.liveproto.dev',
				),
				$client->messageEntityMentionName(
					offset : 0,
					length : 34,
					user_id : 1514667704306617656,
				),
				$client->inputMessageEntityMentionName(
					offset : 0,
					length : 97,
					user_id : $client->get_input_user(user : '@TakNone'),
				),
				$client->messageEntityPhone(
					offset : 0,
					length : 31,
				),
				$client->messageEntityCashtag(
					offset : 0,
					length : 43,
				),
				$client->messageEntityUnderline(
					offset : 0,
					length : 47,
				),
				$client->messageEntityStrike(
					offset : 0,
					length : 4,
				),
				$client->messageEntityBankCard(
					offset : 0,
					length : 52,
				),
				$client->messageEntitySpoiler(
					offset : 0,
					length : 89,
				),
				$client->messageEntityCustomEmoji(
					offset : 0,
					length : 30,
					document_id : 5316875400462922309,
				),
				$client->messageEntityBlockquote(
					collapsed : true,
					offset : 0,
					length : 54,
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
					date : 24,
				),
				$client->messageEntityDiffInsert(
					offset : 0,
					length : 70,
				),
				$client->messageEntityDiffReplace(
					offset : 0,
					length : 63,
					old_text : 'jlOU4akIgJAZ6BfF',
				),
				$client->messageEntityDiffDelete(
					offset : 0,
					length : 12,
				),
				$client->messageEntityTonAddress(
					offset : 0,
					length : 92,
				),
			),
		),
	),
);
```