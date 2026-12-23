<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\{
    Box2477af7b20, Button, Code, Excerpt27bcd93f89, Figshare, Figure740f852a4d, GoogleMap, Image5c16211671,
    ListA5a8b364ca, MathML, Paragraph, Profile52a68c19ae, Question26e1e21654, QuoteF331c911cf, Section0a70905a16,
    TableCded99e71e, Tweet265a3e4420, Video568143ef2f, YouTubeVideoEed28413cb
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class ArticleVoRSnippet24938433c8ElifeAssessmentContent extends TypedCollection
{
    #[Discriminator('type')]
    protected Button|Code|Excerpt27bcd93f89|Figshare|Figure740f852a4d|Image5c16211671|GoogleMap|ListA5a8b364ca|MathML|Paragraph|Profile52a68c19ae|Question26e1e21654|QuoteF331c911cf|TableCded99e71e|Tweet265a3e4420|Video568143ef2f|YouTubeVideoEed28413cb|Box2477af7b20|Section0a70905a16 $type;
}
