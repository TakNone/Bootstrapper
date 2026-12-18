# emojiKeywordsDifference

**Description** : *Changes to emoji keywords*

**Layer** : 237

```tl
emojiKeywordsDifference#5cc761bd lang_code:string from_version:int version:int keywords:Vector<EmojiKeyword> = EmojiKeywordsDifference;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>lang_code</mark> | [`string`](type/string) | Language code for keywords |
| <mark>from_version</mark> | [`int`](type/int) | Previous emoji keyword list version |
| <mark>version</mark> | [`int`](type/int) | Current version of emoji keyword list |
| <mark>keywords</mark> | [`Vector<EmojiKeyword>`](type/EmojiKeyword) | Emojis associated to keywords |

---

## Type

[EmojiKeywordsDifference](type/EmojiKeywordsDifference)

---

## Example

```php
$emojiKeywordsDifference = $client->emojiKeywordsDifference(
	lang_code : 'evkfxz8nJQjNOMCT',
	from_version : 4,
	version : 53,
	keywords : array(
		$client->emojiKeyword(
			keyword : 'gCdcO4JWeIAEV2bw',
			emoticons : array('PyrJsFa69eziShYq'),
		),
		$client->emojiKeywordDeleted(
			keyword : 'v8rN5dEokye79Vp3',
			emoticons : array('TO5yMLEqI1K8kutj'),
		),
	),
);
```