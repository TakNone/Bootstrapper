# messageActionStarGiftOnchainOffer

**Layer** : 237

```tl
messageActionStarGiftOnchainOffer#444a6568 flags:# accepted:flags.0?true declined:flags.1?true cancelled:flags.2?true expired:flags.3?true settled:flags.6?true buyer:flags.7?true cancelling:flags.8?true offer_id:long gift:StarGift amount:long fee_bps:int expires_at:int offer_address:string buyer_refund:flags.4?long fine:flags.5?long = MessageAction;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | NOTHING |
| **accepted** | [`flags.0?true`](type/true) | NOTHING |
| **declined** | [`flags.1?true`](type/true) | NOTHING |
| **cancelled** | [`flags.2?true`](type/true) | NOTHING |
| **expired** | [`flags.3?true`](type/true) | NOTHING |
| **settled** | [`flags.6?true`](type/true) | NOTHING |
| **buyer** | [`flags.7?true`](type/true) | NOTHING |
| **cancelling** | [`flags.8?true`](type/true) | NOTHING |
| <mark>offer_id</mark> | [`long`](type/long) | NOTHING |
| <mark>gift</mark> | [`StarGift`](type/StarGift) | NOTHING |
| <mark>amount</mark> | [`long`](type/long) | NOTHING |
| <mark>fee_bps</mark> | [`int`](type/int) | NOTHING |
| <mark>expires_at</mark> | [`int`](type/int) | NOTHING |
| <mark>offer_address</mark> | [`string`](type/string) | NOTHING |
| **buyer_refund** | [`flags.4?long`](type/long) | NOTHING |
| **fine** | [`flags.5?long`](type/long) | NOTHING |

---

## Type

[MessageAction](type/MessageAction)

---

## Example

```php
$messageAction = $client->messageActionStarGiftOnchainOffer(
	accepted : true,
	declined : true,
	cancelled : true,
	expired : true,
	settled : true,
	buyer : true,
	cancelling : true,
	offer_id : 8858713347601367807,
	gift : $client->starGift(
		limited : true,
		sold_out : true,
		birthday : true,
		require_premium : true,
		limited_per_user : true,
		peer_color_available : true,
		auction : true,
		new : true,
		id : 6696713911730392170,
		sticker : $client->documentEmpty(
			id : 8693367470510307352,
		),
		stars : -5409477097168224685,
		availability_remains : 68,
		availability_total : 91,
		availability_resale : 3780129868728755751,
		convert_stars : -8599193736899536958,
		first_sale_date : 60,
		last_sale_date : 39,
		upgrade_stars : 5208251236979584421,
		resell_min_stars : -9047385763535920533,
		title : 'H93tvO0S2VaZCQPw',
		released_by : $client->peerUser(
			user_id : -4952641041515219406,
		),
		per_user_total : 49,
		per_user_remains : 15,
		locked_until_date : 46,
		auction_slug : 'bmZqVKptLHQfnIUS',
		gifts_per_round : 37,
		auction_start_date : 96,
		upgrade_variants : 13,
		background : $client->starGiftBackground(
			center_color : 7,
			edge_color : 91,
			text_color : 90,
		),
	),
	amount : -5020031632303299902,
	fee_bps : 37,
	expires_at : 80,
	offer_address : 'H4Cdv6QNLoEXfMxV',
	buyer_refund : 5329600253667572831,
	fine : -3083189546767019324,
);
```