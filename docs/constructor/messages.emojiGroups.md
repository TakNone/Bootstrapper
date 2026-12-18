# messages.emojiGroups

**Description** : *Represents a list of emoji categories*

**Layer** : 237

```tl
messages.emojiGroups#881fb94b hash:int groups:Vector<EmojiGroup> = messages.EmojiGroups;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>hash</mark> | [`int`](type/int) | Hash used for caching, for more info click here |
| <mark>groups</mark> | [`Vector<EmojiGroup>`](type/EmojiGroup) | A list of emoji categories |

---

## Type

[messages.EmojiGroups](type/messages.EmojiGroups)

---

## Example

```php
$messagesEmojiGroups = $client->messages->emojiGroups(
	hash : 0,
	groups : array(
		$client->emojiGroup(
			title : 'Boh5QUmPGrt2wOKL',
			icon_emoji_id : 3901636738919347455,
			emoticons : array('OE9ivUnJLy1Nuh0k'),
		),
		$client->emojiGroupGreeting(
			title : 'PKJnqC1I5wDtiAQF',
			icon_emoji_id : 59952256543931688,
			emoticons : array('23uYyrKWax5SEX9L'),
		),
		$client->emojiGroupPremium(
			title : 'QwdRHYpNJz6fGhPZ',
			icon_emoji_id : 7238453101838826981,
		),
	),
);
```