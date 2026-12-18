# webPageAttributeStory

**Description** : *Webpage preview of a Telegram story*

**Layer** : 237

```tl
webPageAttributeStory#2e94c3e7 flags:# peer:Peer id:int story:flags.0?StoryItem = WebPageAttribute;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| <mark>peer</mark> | [`Peer`](type/Peer) | Peer that posted the story |
| <mark>id</mark> | [`int`](type/int) | Story ID |
| **story** | [`flags.0?StoryItem`](type/StoryItem) | May contain the story, if not the story should be fetched when and if needed using stories.getStoriesByID with the above id and peer |

---

## Type

[WebPageAttribute](type/WebPageAttribute)

---

## Example

```php
$webPageAttribute = $client->webPageAttributeStory(
	peer : $client->peerUser(
		user_id : -7025819870733860076,
	),
	id : 79,
	story : $client->storyItemDeleted(
		id : 68,
	),
);
```