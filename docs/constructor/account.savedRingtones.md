# account.savedRingtones

**Description** : *A list of saved notification sounds*

**Layer** : 237

```tl
account.savedRingtones#c1e92cc5 hash:long ringtones:Vector<Document> = account.SavedRingtones;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>hash</mark> | [`long`](type/long) | Hash used for caching, for more info click here |
| <mark>ringtones</mark> | [`Vector<Document>`](type/Document) | Saved notification sounds |

---

## Type

[account.SavedRingtones](type/account.SavedRingtones)

---

## Example

```php
$accountSavedRingtones = $client->account->savedRingtones(
	hash : 0,
	ringtones : array(
		$client->documentEmpty(
			id : -6435304595686664463,
		),
		$client->document(
			id : 1796010774847798515,
			access_hash : 3915227225703930098,
			file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			date : 70,
			mime_type : '5NOhQuJTgfidPeX9',
			size : 3772058016617405821,
			thumbs : array(
				$client->photoSizeEmpty(
					type : 'q8SLuJeNf9nBTv7F',
				),
				$client->photoSize(
					type : 'AUbmv76lt3EDjNxI',
					w : 46,
					h : 90,
					size : 86,
				),
				$client->photoCachedSize(
					type : 'alTS96O3j4FmEiYL',
					w : 62,
					h : 90,
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoStrippedSize(
					type : 'G0svA4Q7CiNWIFxP',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoSizeProgressive(
					type : 'tdQU4NrPF0f93kAz',
					w : 86,
					h : 3,
					sizes : array(40),
				),
				$client->photoPathSize(
					type : 'Kw1Y6j0rgp2mDiTk',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
			),
			video_thumbs : array(
				$client->videoSize(
					type : 'NcqI4PSLvM0CRHxe',
					w : 93,
					h : 83,
					size : 89,
					video_start_ts : 688651.9169921875,
				),
				$client->videoSizeEmojiMarkup(
					emoji_id : 5496072277741102724,
					background_colors : array(80),
				),
				$client->videoSizeStickerMarkup(
					stickerset : $client->inputStickerSetEmpty(),
					sticker_id : 1893606567722210406,
					background_colors : array(59),
				),
			),
			dc_id : 24,
			attributes : array(
				$client->documentAttributeImageSize(
					w : 75,
					h : 47,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'Uq6tpcn97fNvrdPQ',
					stickerset : $client->inputStickerSetEmpty(),
					mask_coords : $client->maskCoords(
						n : 82,
						x : -1847725.435546875,
						y : 610146.369140625,
						zoom : 1749732.890625,
					),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : 1013297.7978515625,
					w : 19,
					h : 19,
					preload_prefix_size : 88,
					video_start_ts : -189866.4990234375,
					video_codec : 'X8hu5PQ0taALc1jm',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 22,
					title : 'MBj0OimFk9ptaNfy',
					performer : '5qzTeA8Wx1RJkHGh',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'nEO0gcMKi5a2RhFk',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'DNQoGTqfMOP3av5d',
					stickerset : $client->inputStickerSetEmpty(),
				),
			),
		),
	),
);
```