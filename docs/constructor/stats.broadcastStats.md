# stats.broadcastStats

**Description** : *Channel statistics*

**Layer** : 237

```tl
stats.broadcastStats#396ca5fc period:StatsDateRangeDays followers:StatsAbsValueAndPrev views_per_post:StatsAbsValueAndPrev shares_per_post:StatsAbsValueAndPrev reactions_per_post:StatsAbsValueAndPrev views_per_story:StatsAbsValueAndPrev shares_per_story:StatsAbsValueAndPrev reactions_per_story:StatsAbsValueAndPrev enabled_notifications:StatsPercentValue growth_graph:StatsGraph followers_graph:StatsGraph mute_graph:StatsGraph top_hours_graph:StatsGraph interactions_graph:StatsGraph iv_interactions_graph:StatsGraph views_by_source_graph:StatsGraph new_followers_by_source_graph:StatsGraph languages_graph:StatsGraph reactions_by_emotion_graph:StatsGraph story_interactions_graph:StatsGraph story_reactions_by_emotion_graph:StatsGraph recent_posts_interactions:Vector<PostInteractionCounters> = stats.BroadcastStats;
```

---

## Parameters

| Name | Type | Description |
| :---: | :---: | :--- |
| <mark>period</mark> | [`StatsDateRangeDays`](type/StatsDateRangeDays) | Period in consideration |
| <mark>followers</mark> | [`StatsAbsValueAndPrev`](type/StatsAbsValueAndPrev) | Follower count change for period in consideration |
| <mark>views_per_post</mark> | [`StatsAbsValueAndPrev`](type/StatsAbsValueAndPrev) | total_viewcount/postcount, for posts posted during the period in consideration. Note that in this case, current refers to the period in consideration (min_date till max_date), and prev refers to the previous period ((min_date - (max_date - min_date)) till min_date) |
| <mark>shares_per_post</mark> | [`StatsAbsValueAndPrev`](type/StatsAbsValueAndPrev) | total_sharecount/postcount, for posts posted during the period in consideration. Note that in this case, current refers to the period in consideration (min_date till max_date), and prev refers to the previous period ((min_date - (max_date - min_date)) till min_date) |
| <mark>reactions_per_post</mark> | [`StatsAbsValueAndPrev`](type/StatsAbsValueAndPrev) | total_reactions/postcount, for posts posted during the period in consideration. Note that in this case, current refers to the period in consideration (min_date till max_date), and prev refers to the previous period ((min_date - (max_date - min_date)) till min_date) |
| <mark>views_per_story</mark> | [`StatsAbsValueAndPrev`](type/StatsAbsValueAndPrev) | total_views/storycount, for posts posted during the period in consideration. Note that in this case, current refers to the period in consideration (min_date till max_date), and prev refers to the previous period ((min_date - (max_date - min_date)) till min_date) |
| <mark>shares_per_story</mark> | [`StatsAbsValueAndPrev`](type/StatsAbsValueAndPrev) | total_shares/storycount, for posts posted during the period in consideration. Note that in this case, current refers to the period in consideration (min_date till max_date), and prev refers to the previous period ((min_date - (max_date - min_date)) till min_date) |
| <mark>reactions_per_story</mark> | [`StatsAbsValueAndPrev`](type/StatsAbsValueAndPrev) | total_reactions/storycount, for posts posted during the period in consideration. Note that in this case, current refers to the period in consideration (min_date till max_date), and prev refers to the previous period ((min_date - (max_date - min_date)) till min_date) |
| <mark>enabled_notifications</mark> | [`StatsPercentValue`](type/StatsPercentValue) | Percentage of subscribers with enabled notifications |
| <mark>growth_graph</mark> | [`StatsGraph`](type/StatsGraph) | Channel growth graph (absolute subscriber count) |
| <mark>followers_graph</mark> | [`StatsGraph`](type/StatsGraph) | Followers growth graph (relative subscriber count) |
| <mark>mute_graph</mark> | [`StatsGraph`](type/StatsGraph) | Muted users graph (relative) |
| <mark>top_hours_graph</mark> | [`StatsGraph`](type/StatsGraph) | Views per hour graph (absolute) |
| <mark>interactions_graph</mark> | [`StatsGraph`](type/StatsGraph) | Interactions graph (absolute) |
| <mark>iv_interactions_graph</mark> | [`StatsGraph`](type/StatsGraph) | IV interactions graph (absolute) |
| <mark>views_by_source_graph</mark> | [`StatsGraph`](type/StatsGraph) | Views by source graph (absolute) |
| <mark>new_followers_by_source_graph</mark> | [`StatsGraph`](type/StatsGraph) | New followers by source graph (absolute) |
| <mark>languages_graph</mark> | [`StatsGraph`](type/StatsGraph) | Subscriber language graph (pie chart) |
| <mark>reactions_by_emotion_graph</mark> | [`StatsGraph`](type/StatsGraph) | A graph containing the number of reactions on posts categorized by emotion |
| <mark>story_interactions_graph</mark> | [`StatsGraph`](type/StatsGraph) | A graph containing the number of story views and shares |
| <mark>story_reactions_by_emotion_graph</mark> | [`StatsGraph`](type/StatsGraph) | A graph containing the number of reactions on stories categorized by emotion |
| <mark>recent_posts_interactions</mark> | [`Vector<PostInteractionCounters>`](type/PostInteractionCounters) | Detailed statistics about number of views and shares of recently sent messages and stories |

---

## Type

[stats.BroadcastStats](type/stats.BroadcastStats)

---

## Example

```php
$statsBroadcastStats = $client->stats->broadcastStats(
	period : $client->statsDateRangeDays(
		min_date : 33,
		max_date : 85,
	),
	followers : $client->statsAbsValueAndPrev(
		current : -1202471.7626953125,
		previous : -1144081.4609375,
	),
	views_per_post : $client->statsAbsValueAndPrev(
		current : -963501.2578125,
		previous : -1209552.2490234375,
	),
	shares_per_post : $client->statsAbsValueAndPrev(
		current : 572720.974609375,
		previous : -998241.7763671875,
	),
	reactions_per_post : $client->statsAbsValueAndPrev(
		current : -398169.802734375,
		previous : -835319.453125,
	),
	views_per_story : $client->statsAbsValueAndPrev(
		current : -1511304.39453125,
		previous : 1861521.1357421875,
	),
	shares_per_story : $client->statsAbsValueAndPrev(
		current : -1574017.939453125,
		previous : -998612.443359375,
	),
	reactions_per_story : $client->statsAbsValueAndPrev(
		current : 1410403.638671875,
		previous : -856486.48828125,
	),
	enabled_notifications : $client->statsPercentValue(
		part : 364744.4404296875,
		total : 932639.5869140625,
	),
	growth_graph : $client->statsGraphAsync(
		token : 'i8tZy9qC7MRHPwfD',
	),
	followers_graph : $client->statsGraphAsync(
		token : '2fsCkgrvWLQApa7h',
	),
	mute_graph : $client->statsGraphAsync(
		token : 'hXfPctEmiZ4wJV96',
	),
	top_hours_graph : $client->statsGraphAsync(
		token : 'UV9bTRZk75vFjf2G',
	),
	interactions_graph : $client->statsGraphAsync(
		token : 'ViMULDRu6CNKP8k0',
	),
	iv_interactions_graph : $client->statsGraphAsync(
		token : 'mV1cu6eRobAd0KEv',
	),
	views_by_source_graph : $client->statsGraphAsync(
		token : 'sQhoUutPqkYEiR9L',
	),
	new_followers_by_source_graph : $client->statsGraphAsync(
		token : '5F8WSvQoKB3gJ6El',
	),
	languages_graph : $client->statsGraphAsync(
		token : 'wQZ3VTy6EsI9dlbq',
	),
	reactions_by_emotion_graph : $client->statsGraphAsync(
		token : 'MFbcOTIKfnRdmE4r',
	),
	story_interactions_graph : $client->statsGraphAsync(
		token : 'NOjtQYmf7VyCDZow',
	),
	story_reactions_by_emotion_graph : $client->statsGraphAsync(
		token : 'MnIg2sePkFCDdoVY',
	),
	recent_posts_interactions : array(
		$client->postInteractionCountersMessage(
			msg_id : 30,
			views : 54,
			forwards : 6,
			reactions : 91,
		),
		$client->postInteractionCountersStory(
			story_id : 83,
			views : 26,
			forwards : 89,
			reactions : 35,
		),
	),
);
```