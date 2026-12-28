<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\Digests\ById\Get\Response200;

use \ElifeSDK\DTOs\{
    Button, Code, ContentBox, ContentExcerpt, ContentFigure, ContentList, ContentSection, Image, MathML, Paragraph,
    Question, Quote, Table, Video, YouTubeVideo
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Content extends TypedCollection
{
    #[Discriminator('type')]
    protected Button|Code|ContentExcerpt|ContentFigure|Image|ContentList|MathML|Paragraph|Question|Quote|Table|Video|YouTubeVideo|ContentBox|ContentSection $type;
}
