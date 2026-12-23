<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\{
    BoxA849f58f84, Button, Code, Excerpt892f9da099, Figshare, Figure740f852a4d, GoogleMap, Image5c16211671,
    ListD2263559aa, MathML, Paragraph, Profile52a68c19ae, Question26e1e21654, QuoteF331c911cf, SectionA4f3b01790,
    TableCded99e71e, TweetCfab109d4f, Video568143ef2f, YouTubeVideoEed28413cb
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class GetArticlesByIdVersionsByVersionResponse2002RecommendationsForAuthorsContent extends TypedCollection
{
    #[Discriminator('type')]
    protected Button|Code|Excerpt892f9da099|Figshare|Figure740f852a4d|Image5c16211671|GoogleMap|ListD2263559aa|MathML|Paragraph|Profile52a68c19ae|Question26e1e21654|QuoteF331c911cf|TableCded99e71e|TweetCfab109d4f|Video568143ef2f|YouTubeVideoEed28413cb|BoxA849f58f84|SectionA4f3b01790 $type;
}
