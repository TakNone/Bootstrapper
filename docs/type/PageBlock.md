# PageBlock

**Description** : *Represents an instant view page element*

**Layer** : 237

```tl
pageBlockUnsupported#13567e8a = PageBlock;
pageBlockTitle#70abc3fd text:RichText = PageBlock;
pageBlockSubtitle#8ffa9a1f text:RichText = PageBlock;
pageBlockAuthorDate#baafe5e0 author:RichText published_date:int = PageBlock;
pageBlockHeader#bfd064ec text:RichText = PageBlock;
pageBlockSubheader#f12bb6e1 text:RichText = PageBlock;
pageBlockParagraph#467a0766 text:RichText = PageBlock;
pageBlockPreformatted#c070d93e text:RichText language:string = PageBlock;
pageBlockFooter#48870999 text:RichText = PageBlock;
pageBlockDivider#db20b188 = PageBlock;
pageBlockAnchor#ce0d37b0 name:string = PageBlock;
pageBlockList#e4e88011 items:Vector<PageListItem> = PageBlock;
pageBlockBlockquote#66d1670b flags:# collapsed:flags.0?true text:RichText caption:RichText = PageBlock;
pageBlockPullquote#4f4456d3 text:RichText caption:RichText = PageBlock;
pageBlockPhoto#1759c560 flags:# spoiler:flags.1?true photo_id:long caption:PageCaption url:flags.0?string webpage_id:flags.0?long = PageBlock;
pageBlockVideo#7c8fe7b6 flags:# autoplay:flags.0?true loop:flags.1?true spoiler:flags.2?true video_id:long caption:PageCaption = PageBlock;
pageBlockCover#39f23300 cover:PageBlock = PageBlock;
pageBlockEmbed#a8718dc5 flags:# full_width:flags.0?true allow_scrolling:flags.3?true url:flags.1?string html:flags.2?string poster_photo_id:flags.4?long w:flags.5?int h:flags.5?int caption:PageCaption = PageBlock;
pageBlockEmbedPost#f259a80b url:string webpage_id:long author_photo_id:long author:string date:int blocks:Vector<PageBlock> caption:PageCaption = PageBlock;
pageBlockCollage#65a0fa4d items:Vector<PageBlock> caption:PageCaption = PageBlock;
pageBlockSlideshow#31f9590 items:Vector<PageBlock> caption:PageCaption = PageBlock;
pageBlockChannel#ef1751b5 channel:Chat = PageBlock;
pageBlockAudio#804361ea audio_id:long caption:PageCaption = PageBlock;
pageBlockKicker#1e148390 text:RichText = PageBlock;
pageBlockTable#bf4dea82 flags:# bordered:flags.0?true striped:flags.1?true compact:flags.2?true title:RichText rows:Vector<PageTableRow> = PageBlock;
pageBlockOrderedList#1fd6f6c1 flags:# reversed:flags.2?true items:Vector<PageListOrderedItem> start:flags.0?int type:flags.1?string = PageBlock;
pageBlockDetails#76768bed flags:# open:flags.0?true blocks:Vector<PageBlock> title:RichText = PageBlock;
pageBlockRelatedArticles#16115a96 title:RichText articles:Vector<PageRelatedArticle> = PageBlock;
pageBlockMap#a44f3ef6 geo:GeoPoint zoom:int w:int h:int caption:PageCaption = PageBlock;
pageBlockHeading1#baff072f text:RichText = PageBlock;
pageBlockHeading2#96b2aec text:RichText = PageBlock;
pageBlockHeading3#67e731ad text:RichText = PageBlock;
pageBlockHeading4#b532772b text:RichText = PageBlock;
pageBlockHeading5#dbbe6c6a text:RichText = PageBlock;
pageBlockHeading6#682a41a9 text:RichText = PageBlock;
pageBlockMath#59080c20 source:string = PageBlock;
pageBlockThinking#3c29a3e2 text:RichText = PageBlock;
inputPageBlockMap#574b617f geo:InputGeoPoint zoom:int w:int h:int caption:PageCaption = PageBlock;
pageBlockBlockquoteBlocks#2613f896 flags:# collapsed:flags.0?true blocks:Vector<PageBlock> caption:RichText = PageBlock;
pageBlockButtonRow#6d640318 flags:# align_left:flags.0?true align_center:flags.1?true align_right:flags.2?true buttons:Vector<PageButton> = PageBlock;
pageBlockDocument#38fa3ba3 document_id:long caption:PageCaption = PageBlock;
```

---

## Constructors

| Constructor | Description |
| :---: | :--- |
| [**pageBlockUnsupported**](constructor/pageBlockUnsupported) | Unsupported IV element |
| [**pageBlockTitle**](constructor/pageBlockTitle) | Title |
| [**pageBlockSubtitle**](constructor/pageBlockSubtitle) | Subtitle |
| [**pageBlockAuthorDate**](constructor/pageBlockAuthorDate) | Author and date of creation of article |
| [**pageBlockHeader**](constructor/pageBlockHeader) | Page header |
| [**pageBlockSubheader**](constructor/pageBlockSubheader) | Subheader |
| [**pageBlockParagraph**](constructor/pageBlockParagraph) | A paragraph |
| [**pageBlockPreformatted**](constructor/pageBlockPreformatted) | Preformatted (<pre> text) |
| [**pageBlockFooter**](constructor/pageBlockFooter) | Page footer |
| [**pageBlockDivider**](constructor/pageBlockDivider) | An empty block separating a page |
| [**pageBlockAnchor**](constructor/pageBlockAnchor) | Link to section within the page itself (like <a href="#target">anchor</a>) |
| [**pageBlockList**](constructor/pageBlockList) | Unordered list of IV blocks |
| [**pageBlockBlockquote**](constructor/pageBlockBlockquote) | Quote (equivalent to the HTML <blockquote>) |
| [**pageBlockPullquote**](constructor/pageBlockPullquote) | Pullquote |
| [**pageBlockPhoto**](constructor/pageBlockPhoto) | A photo |
| [**pageBlockVideo**](constructor/pageBlockVideo) | Video |
| [**pageBlockCover**](constructor/pageBlockCover) | A page cover |
| [**pageBlockEmbed**](constructor/pageBlockEmbed) | An embedded webpage |
| [**pageBlockEmbedPost**](constructor/pageBlockEmbedPost) | An embedded post |
| [**pageBlockCollage**](constructor/pageBlockCollage) | Collage of media |
| [**pageBlockSlideshow**](constructor/pageBlockSlideshow) | Slideshow |
| [**pageBlockChannel**](constructor/pageBlockChannel) | Reference to a telegram channel |
| [**pageBlockAudio**](constructor/pageBlockAudio) | Audio |
| [**pageBlockKicker**](constructor/pageBlockKicker) | Kicker |
| [**pageBlockTable**](constructor/pageBlockTable) | Table |
| [**pageBlockOrderedList**](constructor/pageBlockOrderedList) | Ordered list of IV blocks |
| [**pageBlockDetails**](constructor/pageBlockDetails) | A collapsible details block |
| [**pageBlockRelatedArticles**](constructor/pageBlockRelatedArticles) | Related articles |
| [**pageBlockMap**](constructor/pageBlockMap) | A map |
| [**pageBlockHeading1**](constructor/pageBlockHeading1) | NOTHING |
| [**pageBlockHeading2**](constructor/pageBlockHeading2) | NOTHING |
| [**pageBlockHeading3**](constructor/pageBlockHeading3) | NOTHING |
| [**pageBlockHeading4**](constructor/pageBlockHeading4) | NOTHING |
| [**pageBlockHeading5**](constructor/pageBlockHeading5) | NOTHING |
| [**pageBlockHeading6**](constructor/pageBlockHeading6) | NOTHING |
| [**pageBlockMath**](constructor/pageBlockMath) | NOTHING |
| [**pageBlockThinking**](constructor/pageBlockThinking) | NOTHING |
| [**inputPageBlockMap**](constructor/inputPageBlockMap) | NOTHING |
| [**pageBlockBlockquoteBlocks**](constructor/pageBlockBlockquoteBlocks) | NOTHING |
| [**pageBlockButtonRow**](constructor/pageBlockButtonRow) | NOTHING |
| [**pageBlockDocument**](constructor/pageBlockDocument) | NOTHING |