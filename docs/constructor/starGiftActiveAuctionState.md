# starGiftActiveAuctionState

**Description** : *Contains info about an auction where the user has placed a bid &raquo;*

**Layer** : 237

```tl
starGiftActiveAuctionState#d31bc45d gift:StarGift state:StarGiftAuctionState user_state:StarGiftAuctionUserState = StarGiftActiveAuctionState;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>gift</mark> | [`StarGift`](type/StarGift) | The collectible gift » currently being distributed in the auction |
| <mark>state</mark> | [`StarGiftAuctionState`](type/StarGiftAuctionState) | Auction state |
| <mark>user_state</mark> | [`StarGiftAuctionUserState`](type/StarGiftAuctionUserState) | Auction state related to the current user (i.e. info about placed bids, won gifts and so on) |

---

## Type

[StarGiftActiveAuctionState](type/StarGiftActiveAuctionState)

---

## Example

```php
$starGiftActiveAuctionState = $client->starGiftActiveAuctionState(
	gift : $client->starGift(
		limited : true,
		sold_out : true,
		birthday : true,
		require_premium : true,
		limited_per_user : true,
		peer_color_available : true,
		auction : true,
		new : true,
		id : 1248695287937709444,
		sticker : $client->documentEmpty(
			id : 5443918896595014973,
		),
		stars : -874070336799840840,
		availability_remains : 63,
		availability_total : 14,
		availability_resale : 2664889359433299980,
		convert_stars : 1927574805661476291,
		first_sale_date : 48,
		last_sale_date : 82,
		upgrade_stars : 3596606930496931785,
		resell_min_stars : -8691629277448209638,
		title : 'HbnCUERwxV08DMkj',
		released_by : $client->peerUser(
			user_id : 280620397832121194,
		),
		per_user_total : 86,
		per_user_remains : 32,
		locked_until_date : 15,
		auction_slug : 'OPqSbF36BEVrTZNt',
		gifts_per_round : 4,
		auction_start_date : 47,
		upgrade_variants : 11,
		background : $client->starGiftBackground(
			center_color : 9,
			edge_color : 23,
			text_color : 70,
		),
	),
	state : $client->starGiftAuctionStateNotModified(),
	user_state : $client->starGiftAuctionUserState(
		returned : true,
		bid_amount : 5262609586165618319,
		bid_date : 96,
		min_bid_amount : 7282332060687545030,
		bid_peer : $client->peerUser(
			user_id : 2254547880948169237,
		),
		acquired_count : 72,
	),
);
```