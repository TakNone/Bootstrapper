# messages.availableReactions

**Description** : *Animations and metadata associated with message reactions &raquo;*

**Layer** : 237

```tl
messages.availableReactions#768e3aad hash:int reactions:Vector<AvailableReaction> = messages.AvailableReactions;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>hash</mark> | [`int`](type/int) | Hash used for caching, for more info click here |
| <mark>reactions</mark> | [`Vector<AvailableReaction>`](type/AvailableReaction) | Animations and metadata associated with message reactions » |

---

## Type

[messages.AvailableReactions](type/messages.AvailableReactions)

---

## Example

```php
$messagesAvailableReactions = $client->messages->availableReactions(
	hash : 0,
	reactions : array(
		$client->availableReaction(
			inactive : true,
			premium : true,
			reaction : 'k8sVf6CXgdNZKerl',
			title : 'x5KVGCwu0Yb3yWkF',
			static_icon : $client->documentEmpty(
				id : -928957185520707503,
			),
			appear_animation : $client->documentEmpty(
				id : 949380614291328155,
			),
			select_animation : $client->documentEmpty(
				id : 2145586754041446187,
			),
			activate_animation : $client->documentEmpty(
				id : -1250450182939716739,
			),
			effect_animation : $client->documentEmpty(
				id : -317117261805498476,
			),
			around_animation : $client->documentEmpty(
				id : 4483176783341293900,
			),
			center_icon : $client->documentEmpty(
				id : -7071103439776125192,
			),
		),
	),
);
```