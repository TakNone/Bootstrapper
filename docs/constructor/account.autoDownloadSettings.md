# account.autoDownloadSettings

**Description** : *Media autodownload settings*

**Layer** : 237

```tl
account.autoDownloadSettings#63cacf26 low:AutoDownloadSettings medium:AutoDownloadSettings high:AutoDownloadSettings = account.AutoDownloadSettings;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>low</mark> | [`AutoDownloadSettings`](type/AutoDownloadSettings) | Low data usage preset |
| <mark>medium</mark> | [`AutoDownloadSettings`](type/AutoDownloadSettings) | Medium data usage preset |
| <mark>high</mark> | [`AutoDownloadSettings`](type/AutoDownloadSettings) | High data usage preset |

---

## Type

[account.AutoDownloadSettings](type/account.AutoDownloadSettings)

---

## Example

```php
$accountAutoDownloadSettings = $client->account->autoDownloadSettings(
	low : $client->autoDownloadSettings(
		disabled : true,
		video_preload_large : true,
		audio_preload_next : true,
		phonecalls_less_data : true,
		stories_preload : true,
		photo_size_max : 64,
		video_size_max : 8524876657689524632,
		file_size_max : 8117641574767508212,
		video_upload_maxbitrate : 63,
		small_queue_active_operations_max : 63,
		large_queue_active_operations_max : 70,
	),
	medium : $client->autoDownloadSettings(
		disabled : true,
		video_preload_large : true,
		audio_preload_next : true,
		phonecalls_less_data : true,
		stories_preload : true,
		photo_size_max : 52,
		video_size_max : -5769121620372735721,
		file_size_max : 4831429268224496325,
		video_upload_maxbitrate : 12,
		small_queue_active_operations_max : 10,
		large_queue_active_operations_max : 85,
	),
	high : $client->autoDownloadSettings(
		disabled : true,
		video_preload_large : true,
		audio_preload_next : true,
		phonecalls_less_data : true,
		stories_preload : true,
		photo_size_max : 50,
		video_size_max : 2438964096772418036,
		file_size_max : 2886862584984550326,
		video_upload_maxbitrate : 50,
		small_queue_active_operations_max : 35,
		large_queue_active_operations_max : 100,
	),
);
```