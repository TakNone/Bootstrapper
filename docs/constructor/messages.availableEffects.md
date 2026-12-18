# messages.availableEffects

**Description** : *The full list of usable animated message effects &raquo;*

**Layer** : 237

```tl
messages.availableEffects#bddb616e hash:int effects:Vector<AvailableEffect> documents:Vector<Document> = messages.AvailableEffects;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>hash</mark> | [`int`](type/int) | Hash used for caching, for more info click here |
| <mark>effects</mark> | [`Vector<AvailableEffect>`](type/AvailableEffect) | Message effects |
| <mark>documents</mark> | [`Vector<Document>`](type/Document) | Documents specified in the effects constructors |

---

## Type

[messages.AvailableEffects](type/messages.AvailableEffects)

---

## Example

```php
$messagesAvailableEffects = $client->messages->availableEffects(
	hash : 0,
	effects : array(
		$client->availableEffect(
			premium_required : true,
			id : 8193605027146978737,
			emoticon : 'Fg5v2DxNlB7uLSOc',
			static_icon_id : 3114939277612463335,
			effect_sticker_id : -1168200215554060200,
			effect_animation_id : 8621350840048790848,
		),
	),
	documents : array(
		$client->documentEmpty(
			id : -7333995847788344949,
		),
		$client->document(
			id : 2385046396255869605,
			access_hash : 5605088195129940870,
			file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			date : 79,
			mime_type : '369XzquwGncUlTxd',
			size : -8933823718875082478,
			thumbs : array(
				$client->photoSizeEmpty(
					type : 'HAMhFgLQW72tkdye',
				),
				$client->photoSize(
					type : 'liVO7zgYTpWHwEa8',
					w : 87,
					h : 95,
					size : 59,
				),
				$client->photoCachedSize(
					type : 'RW5vJOduSKYqUe12',
					w : 87,
					h : 98,
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoStrippedSize(
					type : 'Q3JfCs0pmO8AvIej',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoSizeProgressive(
					type : 'FkmdLDxRUsgu8j6G',
					w : 14,
					h : 17,
					sizes : array(7),
				),
				$client->photoPathSize(
					type : 'ZXR3bS6Wm8zciLOU',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
			),
			video_thumbs : array(
				$client->videoSize(
					type : '3kX0VoYzr7cEfisD',
					w : 79,
					h : 89,
					size : 62,
					video_start_ts : -1405359.94921875,
				),
				$client->videoSizeEmojiMarkup(
					emoji_id : -4689454711693119104,
					background_colors : array(77),
				),
				$client->videoSizeStickerMarkup(
					stickerset : $client->inputStickerSetEmpty(),
					sticker_id : 502331659603833869,
					background_colors : array(74),
				),
			),
			dc_id : 40,
			attributes : array(
				$client->documentAttributeImageSize(
					w : 60,
					h : 81,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'eygp1FjY2c963LIV',
					stickerset : $client->inputStickerSetEmpty(),
					mask_coords : $client->maskCoords(
						n : 47,
						x : 1496854.1318359375,
						y : 1207686.8828125,
						zoom : -297377.94140625,
					),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : -664552.662109375,
					w : 0,
					h : 37,
					preload_prefix_size : 82,
					video_start_ts : 1696234.9267578125,
					video_codec : 'upSnEU8Y5OLhD7re',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 36,
					title : 'mq1EiNe6lXzDgAxt',
					performer : 'nBEufF6esUV2Jt1i',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'yUXo57GH1k83bBwp',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'qwgdinNS7Qsjb0Jp',
					stickerset : $client->inputStickerSetEmpty(),
				),
			),
		),
	),
);
```