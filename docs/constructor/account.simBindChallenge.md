# account.simBindChallenge

**Layer** : 237

```tl
account.simBindChallenge#7a0a14f5 token:string expires:int numbers:Vector<string> = account.SimBindChallenge;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>token</mark> | [`string`](type/string) | NOTHING |
| <mark>expires</mark> | [`int`](type/int) | NOTHING |
| <mark>numbers</mark> | [`Vector<string>`](type/string) | NOTHING |

---

## Type

[account.SimBindChallenge](type/account.SimBindChallenge)

---

## Example

```php
$accountSimBindChallenge = $client->account->simBindChallenge(
	token : '3MKQjJAUTyCoe5Wz',
	expires : 76,
	numbers : array('prKzgdbEYkZv84GF'),
);
```