# messages.recentStickers

**Description** : *Recently used stickers*

**Layer** : 237

```tl
messages.recentStickers#88d37c56 hash:long packs:Vector<StickerPack> stickers:Vector<Document> dates:Vector<int> = messages.RecentStickers;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>hash</mark> | [`long`](type/long) | Hash used for caching, for more info click here |
| <mark>packs</mark> | [`Vector<StickerPack>`](type/StickerPack) | Emojis associated to stickers |
| <mark>stickers</mark> | [`Vector<Document>`](type/Document) | Recent stickers |
| <mark>dates</mark> | [`Vector<int>`](type/int) | When was each sticker last used |

---

## Type

[messages.RecentStickers](type/messages.RecentStickers)

---

## Example

```php
$messagesRecentStickers = $client->messages->recentStickers(
	hash : 0,
	packs : array(
		$client->stickerPack(
			emoticon : 'SVRJd3NXH8ekxGtu',
			documents : array(-423521543297295200),
		),
	),
	stickers : array(
		$client->documentEmpty(
			id : 68518960837011456,
		),
		$client->document(
			id : 890254133925422288,
			access_hash : -5613500159205438188,
			file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			date : 60,
			mime_type : 'z5Ei6prmxe2AnkCV',
			size : -5937711347894988451,
			thumbs : array(
				$client->photoSizeEmpty(
					type : '0WceiotdMZFmL7OJ',
				),
				$client->photoSize(
					type : 'XhqybDtcwHnLxoNC',
					w : 97,
					h : 2,
					size : 61,
				),
				$client->photoCachedSize(
					type : 'P65LkFbCBlNQIYZK',
					w : 2,
					h : 25,
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoStrippedSize(
					type : 'ioLREjsBzdqwu0JQ',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoSizeProgressive(
					type : 'p2r95l38stDjn0NE',
					w : 32,
					h : 28,
					sizes : array(64),
				),
				$client->photoPathSize(
					type : 'WGfJS6QsAXvjTLkM',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
			),
			video_thumbs : array(
				$client->videoSize(
					type : '8matfVI0q9SCYWwD',
					w : 57,
					h : 44,
					size : 32,
					video_start_ts : 1065729.9248046875,
				),
				$client->videoSizeEmojiMarkup(
					emoji_id : 1685966993437139372,
					background_colors : array(12),
				),
				$client->videoSizeStickerMarkup(
					stickerset : $client->inputStickerSetEmpty(),
					sticker_id : 475446683368478310,
					background_colors : array(19),
				),
			),
			dc_id : 87,
			attributes : array(
				$client->documentAttributeImageSize(
					w : 81,
					h : 4,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'JofxQAdhtUcWBiXS',
					stickerset : $client->inputStickerSetEmpty(),
					mask_coords : $client->maskCoords(
						n : 17,
						x : -1540524.060546875,
						y : -552096.9765625,
						zoom : 1794208.0712890625,
					),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : -1231433.0361328125,
					w : 51,
					h : 54,
					preload_prefix_size : 86,
					video_start_ts : -1010709.33984375,
					video_codec : 'mUxFQ5uGCq4N0bst',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 34,
					title : 'zB5tucGqDKed1v38',
					performer : 'ruzMUY8ZInp6N9Cq',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'cvGjLXIHF025fuJU',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'qQRNvu2ClYMThI9D',
					stickerset : $client->inputStickerSetEmpty(),
				),
			),
		),
	),
	dates : array(39),
);
```