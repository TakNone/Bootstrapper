# messageMediaGame

**Description** : *Telegram game*

**Layer** : 237

```tl
messageMediaGame#fdb19008 game:Game = MessageMedia;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>game</mark> | [`Game`](type/Game) | Game |

---

## Type

[MessageMedia](type/MessageMedia)

---

## Example

```php
$messageMedia = $client->messageMediaGame(
	game : $client->game(
		id : 5542877057664295737,
		access_hash : 7435309103903303089,
		short_name : '8EZ5uRantksAUQLD',
		title : 'VxPmvdMsfz0lCJoK',
		description : 'OkmKXa5e8sjNY9q0',
		photo : $client->photoEmpty(
			id : -6881843510789072402,
		),
		document : $client->documentEmpty(
			id : -653368660504597426,
		),
	),
);
```