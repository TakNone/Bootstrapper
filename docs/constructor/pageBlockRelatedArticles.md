# pageBlockRelatedArticles

**Description** : *Related articles*

**Layer** : 237

```tl
pageBlockRelatedArticles#16115a96 title:RichText articles:Vector<PageRelatedArticle> = PageBlock;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>title</mark> | [`RichText`](type/RichText) | Title |
| <mark>articles</mark> | [`Vector<PageRelatedArticle>`](type/PageRelatedArticle) | Related articles |

---

## Type

[PageBlock](type/PageBlock)

---

## Example

```php
$pageBlock = $client->pageBlockRelatedArticles(
	title : $client->textEmpty(),
	articles : array(
		$client->pageRelatedArticle(
			url : 'https://docs.liveproto.dev',
			webpage_id : 2974596595274392689,
			title : 'bL6MB7QhoRtvdW8Z',
			description : 'ugoqm2O6SjZFpc0x',
			photo_id : 4789175739005387738,
			author : 'OrxcYTA1CKbQdfyJ',
			published_date : 85,
		),
	),
);
```