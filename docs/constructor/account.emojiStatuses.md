# account.emojiStatuses

**Description** : *A list of emoji statuses*

**Layer** : 237

```tl
account.emojiStatuses#90c467d1 hash:long statuses:Vector<EmojiStatus> = account.EmojiStatuses;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>hash</mark> | [`long`](type/long) | Hash used for caching, for more info click here |
| <mark>statuses</mark> | [`Vector<EmojiStatus>`](type/EmojiStatus) | Emoji statuses |

---

## Type

[account.EmojiStatuses](type/account.EmojiStatuses)

---

## Example

```php
$accountEmojiStatuses = $client->account->emojiStatuses(
	hash : 0,
	statuses : array(
		$client->emojiStatusEmpty(),
		$client->emojiStatus(
			document_id : -5536795696330200037,
			until : 56,
		),
		$client->emojiStatusCollectible(
			collectible_id : 5201719857994481869,
			document_id : -6899281998270743636,
			title : 'jxcL1dXM20RYPsm8',
			slug : 'iLg0vsCPdtqSjuFw',
			pattern_document_id : -853691332410339466,
			center_color : 5,
			edge_color : 20,
			pattern_color : 19,
			text_color : 8,
			until : 65,
		),
		$client->inputEmojiStatusCollectible(
			collectible_id : -1329199354080305662,
			until : 5,
		),
	),
);
```