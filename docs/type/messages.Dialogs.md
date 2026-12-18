# messages.Dialogs

**Description** : *Object contains a list of chats with messages and auxiliary data*

**Layer** : 237

```tl
messages.dialogs#2dfdd993 flags:# topics:flags.0?Vector<ForumTopic> dialogs:Vector<Dialog> messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.Dialogs;
messages.dialogsSlice#d1747044 flags:# count:int topics:flags.0?Vector<ForumTopic> dialogs:Vector<Dialog> messages:Vector<Message> chats:Vector<Chat> users:Vector<User> = messages.Dialogs;
messages.dialogsNotModified#f0e3e596 count:int = messages.Dialogs;
```

---

## Constructors

| Constructor | Description |
| :---: | :--- |
| [**messages.dialogs**](constructor/messages.dialogs) | Full list of chats with messages and auxiliary data |
| [**messages.dialogsSlice**](constructor/messages.dialogsSlice) | Incomplete list of dialogs with messages and auxiliary data |
| [**messages.dialogsNotModified**](constructor/messages.dialogsNotModified) | Dialogs haven't changed |