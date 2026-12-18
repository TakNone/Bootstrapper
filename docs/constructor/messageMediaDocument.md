# messageMediaDocument

**Description** : *Document \(video, audio, voice, sticker, any media type except photo\)*

**Layer** : 237

```tl
messageMediaDocument#52d8ccd9 flags:# nopremium:flags.3?true spoiler:flags.4?true video:flags.6?true round:flags.7?true voice:flags.8?true document:flags.0?Document alt_documents:flags.5?Vector<Document> video_cover:flags.9?Photo video_timestamp:flags.10?int ttl_seconds:flags.2?int = MessageMedia;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **nopremium** | [`flags.3?true`](type/true) | Whether this is a normal sticker, if not set this is a premium sticker and a premium sticker animation must be played |
| **spoiler** | [`flags.4?true`](type/true) | Whether this media should be hidden behind a spoiler warning |
| **video** | [`flags.6?true`](type/true) | Whether this is a video |
| **round** | [`flags.7?true`](type/true) | Whether this is a round video |
| **voice** | [`flags.8?true`](type/true) | Whether this is a voice message |
| **document** | [`flags.0?Document`](type/Document) | Attached document |
| **alt_documents** | [`flags.5?Vector<Document>`](type/Document) | Videos only, contains alternative qualities of the video |
| **video_cover** | [`flags.9?Photo`](type/Photo) | Custom video cover |
| **video_timestamp** | [`flags.10?int`](type/int) | Start playing the video at the specified timestamp (seconds) |
| **ttl_seconds** | [`flags.2?int`](type/int) | Time to live of self-destructing document, can be 0 to disable self-destruction, 0x7FFFFFFF to self-destruct the document immediately after it's played; otherwise self-destructs ttl_seconds after it's played |

---

## Type

[MessageMedia](type/MessageMedia)

---

## Example

```php
$messageMedia = $client->messageMediaDocument(
	nopremium : true,
	spoiler : true,
	video : true,
	round : true,
	voice : true,
	document : $client->documentEmpty(
		id : -8657778847477811270,
	),
	alt_documents : array(
		$client->documentEmpty(
			id : 1507063806289010609,
		),
		$client->document(
			id : -1709825594902712878,
			access_hash : -474462708171391779,
			file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			date : 80,
			mime_type : 'bDFyGrlqQKCLAMUE',
			size : 6831712114841231895,
			thumbs : array(
				$client->photoSizeEmpty(
					type : 'R512aSAClDkdjxYT',
				),
				$client->photoSize(
					type : 'abMhgSKtXwIc8xzJ',
					w : 67,
					h : 14,
					size : 51,
				),
				$client->photoCachedSize(
					type : 'A7U62e0dsHWLTMtR',
					w : 18,
					h : 35,
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoStrippedSize(
					type : 'hXqvB2LmszRi9Z8Q',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoSizeProgressive(
					type : 'WNaGuxRfAZ3T02o5',
					w : 61,
					h : 9,
					sizes : array(39),
				),
				$client->photoPathSize(
					type : 'MVnHPELYfhWuQ7qy',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
			),
			video_thumbs : array(
				$client->videoSize(
					type : '1QDCvtyRNYzeh4Wb',
					w : 55,
					h : 22,
					size : 38,
					video_start_ts : 2035994.310546875,
				),
				$client->videoSizeEmojiMarkup(
					emoji_id : -6714150631020352258,
					background_colors : array(100),
				),
				$client->videoSizeStickerMarkup(
					stickerset : $client->inputStickerSetEmpty(),
					sticker_id : -405677000838964622,
					background_colors : array(40),
				),
			),
			dc_id : 71,
			attributes : array(
				$client->documentAttributeImageSize(
					w : 80,
					h : 18,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'ZNJLgYsjlmnz9UTb',
					stickerset : $client->inputStickerSetEmpty(),
					mask_coords : $client->maskCoords(
						n : 71,
						x : 1142863.2919921875,
						y : 1033150.169921875,
						zoom : 177131.82421875,
					),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : 2081468.470703125,
					w : 6,
					h : 83,
					preload_prefix_size : 40,
					video_start_ts : -134200.1259765625,
					video_codec : 'Uax2SjVMdyJ8b7of',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 91,
					title : 'ox9tnPcA58Iy6uFZ',
					performer : 'oqPQRgjFDCAI3pyM',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'X5NWdHizYtqcKRme',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : '5cKV7rNCStq8Po1l',
					stickerset : $client->inputStickerSetEmpty(),
				),
			),
		),
	),
	video_cover : $client->photoEmpty(
		id : 1969032104082465901,
	),
	video_timestamp : 80,
	ttl_seconds : 0,
);
```