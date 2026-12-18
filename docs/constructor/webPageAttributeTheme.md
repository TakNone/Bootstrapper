# webPageAttributeTheme

**Description** : *Page theme*

**Layer** : 237

```tl
webPageAttributeTheme#54b56617 flags:# documents:flags.0?Vector<Document> settings:flags.1?ThemeSettings = WebPageAttribute;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <del style = 'opacity : 0.4'>flags</del> | [`#`](type/#) | Flags, see TL conditional fields |
| **documents** | [`flags.0?Vector<Document>`](type/Document) | Theme files |
| **settings** | [`flags.1?ThemeSettings`](type/ThemeSettings) | Theme settings |

---

## Type

[WebPageAttribute](type/WebPageAttribute)

---

## Example

```php
$webPageAttribute = $client->webPageAttributeTheme(
	documents : array(
		$client->documentEmpty(
			id : -4433762939796777618,
		),
		$client->document(
			id : 6913363143416322038,
			access_hash : 2394376523479194703,
			file_reference : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
			date : 42,
			mime_type : 'gJ6zSDZEsBT2xQAr',
			size : 3282909490780795332,
			thumbs : array(
				$client->photoSizeEmpty(
					type : 'QXAWG8BSlhP0nJYq',
				),
				$client->photoSize(
					type : '38wDl74Zvrh6UCTp',
					w : 67,
					h : 5,
					size : 18,
				),
				$client->photoCachedSize(
					type : 'IFea0kL2oQslWV96',
					w : 5,
					h : 76,
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoStrippedSize(
					type : 'S5tYbr1vUTMdWZ9D',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->photoSizeProgressive(
					type : 'iFY2m6oqubSx5ZfL',
					w : 18,
					h : 16,
					sizes : array(31),
				),
				$client->photoPathSize(
					type : 'QCNo4wyBPIHG7nsc',
					bytes : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
			),
			video_thumbs : array(
				$client->videoSize(
					type : 'IBdZNj6rYmWtG4oT',
					w : 54,
					h : 37,
					size : 90,
					video_start_ts : -1465676.916015625,
				),
				$client->videoSizeEmojiMarkup(
					emoji_id : -99275733348214909,
					background_colors : array(67),
				),
				$client->videoSizeStickerMarkup(
					stickerset : $client->inputStickerSetEmpty(),
					sticker_id : -6507793656222546336,
					background_colors : array(98),
				),
			),
			dc_id : 79,
			attributes : array(
				$client->documentAttributeImageSize(
					w : 87,
					h : 76,
				),
				$client->documentAttributeAnimated(),
				$client->documentAttributeSticker(
					mask : true,
					alt : 'EeLacH8GoqCUXWVr',
					stickerset : $client->inputStickerSetEmpty(),
					mask_coords : $client->maskCoords(
						n : 51,
						x : -1855423.7822265625,
						y : 688610.8115234375,
						zoom : 23493.349609375,
					),
				),
				$client->documentAttributeVideo(
					round_message : true,
					supports_streaming : true,
					nosound : true,
					duration : 1267481.87109375,
					w : 27,
					h : 37,
					preload_prefix_size : 15,
					video_start_ts : -831231.767578125,
					video_codec : 'Iiw5rV3xCFJlHN6u',
				),
				$client->documentAttributeAudio(
					voice : true,
					duration : 74,
					title : 'nxYs1NwP30ClfGj8',
					performer : 'isfX2nel4oJIHBVu',
					waveform : "\x4c\x69\x76\x65\x50\x72\x6f\x74\x6f",
				),
				$client->documentAttributeFilename(
					file_name : 'IlWnwq3F5arbGCpg',
				),
				$client->documentAttributeHasStickers(),
				$client->documentAttributeCustomEmoji(
					free : true,
					text_color : true,
					alt : 'zVWqOvKaA4enHSrR',
					stickerset : $client->inputStickerSetEmpty(),
				),
			),
		),
	),
	settings : $client->themeSettings(
		message_colors_animated : true,
		base_theme : $client->baseThemeClassic(),
		accent_color : 8,
		outbox_accent_color : 72,
		message_colors : array(71),
		wallpaper : $client->wallPaper(
			id : 8053830821261026155,
			creator : true,
			default : true,
			pattern : true,
			dark : true,
			access_hash : -3612858376058749411,
			slug : 'iXjeK9Ec5ruxwIQz',
			document : $client->documentEmpty(
				id : -7467216316766724602,
			),
			settings : $client->wallPaperSettings(
				blur : true,
				motion : true,
				background_color : 78,
				second_background_color : 2,
				third_background_color : 10,
				fourth_background_color : 86,
				intensity : 88,
				rotation : 27,
				emoticon : 'TvS24xLEzykNnD7i',
			),
		),
	),
);
```