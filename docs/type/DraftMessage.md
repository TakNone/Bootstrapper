# DraftMessage

**Description** : *Represents a message draft*

**Layer** : 237

```tl
draftMessageEmpty#22c44bc8 flags:# date:flags.0?int ai_style:flags.1?InputAiComposeStyle = DraftMessage;
draftMessage#9cb1d4fa flags:# no_webpage:flags.1?true invert_media:flags.6?true reply_to:flags.4?InputReplyTo message:string entities:flags.3?Vector<MessageEntity> media:flags.5?InputMedia date:int effect:flags.7?long suggested_post:flags.8?SuggestedPost rich_message:flags.9?RichMessage ai_style:flags.10?InputAiComposeStyle = DraftMessage;
```

---

## Constructors

| Constructor | Description |
| :---: | :--- |
| [**draftMessageEmpty**](constructor/draftMessageEmpty) | Empty draft |
| [**draftMessage**](constructor/draftMessage) | Represents a message draft |