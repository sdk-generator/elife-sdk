<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\Articles\ById\Versions\ByVersion\Get\Response200\VndElifeArticleVorJson\RecommendationsForAuthors;

use \ElifeSDK\DTOs\{
    Box, Button, Code, Excerpt, Figshare, Figure, GoogleMap, Image, ListModel, MathML, Paragraph, Profile, Question,
    Quote, Section, Table, Tweet, Video, YouTubeVideo
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Content extends TypedCollection
{
    #[Discriminator('type')]
    protected Button|Code|Excerpt|Figshare|Figure|Image|GoogleMap|ListModel|MathML|Paragraph|Profile|Question|Quote|Table|Tweet|Video|YouTubeVideo|Box|Section $type;
}
