<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\{
    BoxF5935ad259, Button, Code, Excerpt3f203b3a0f, FigureC76c49bbcf, Image5c16211671, ListF02a5038ba, MathML,
    Paragraph, Question26e1e21654, QuoteF331c911cf, Section83fb2dce05, TableCded99e71e, Video568143ef2f,
    YouTubeVideoEed28413cb
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class GetDigestsByIdResponse200Content extends TypedCollection
{
    #[Discriminator('type')]
    protected Button|Code|Excerpt3f203b3a0f|FigureC76c49bbcf|Image5c16211671|ListF02a5038ba|MathML|Paragraph|Question26e1e21654|QuoteF331c911cf|TableCded99e71e|Video568143ef2f|YouTubeVideoEed28413cb|BoxF5935ad259|Section83fb2dce05 $type;
}
