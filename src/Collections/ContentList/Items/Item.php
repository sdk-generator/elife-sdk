<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\ContentList\Items;

use \ElifeSDK\DTOs\{
    Button, Code, ContentExcerpt, ContentFigure, ContentList, Image, MathML, Paragraph, Question, Quote, Table, Video,
    YouTubeVideo
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Item extends TypedCollection
{
    #[Discriminator('type')]
    protected Button|Code|ContentExcerpt|ContentFigure|Image|ContentList|MathML|Paragraph|Question|Quote|Table|Video|YouTubeVideo $type;
}
