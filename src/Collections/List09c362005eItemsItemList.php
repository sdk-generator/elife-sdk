<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\{
    Button, Code, ExcerptE278b35b5f, Figshare, Figure740f852a4d, GoogleMap, Image5c16211671, List09c362005e, MathML,
    Paragraph, Profile52a68c19ae, Question26e1e21654, QuoteF331c911cf, TableCded99e71e, Tweet265a3e4420,
    Video568143ef2f, YouTubeVideoEed28413cb
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class List09c362005eItemsItemList extends TypedCollection
{
    #[Discriminator('type')]
    protected Button|Code|ExcerptE278b35b5f|Figshare|Figure740f852a4d|Image5c16211671|GoogleMap|List09c362005e|MathML|Paragraph|Profile52a68c19ae|Question26e1e21654|QuoteF331c911cf|TableCded99e71e|Tweet265a3e4420|Video568143ef2f|YouTubeVideoEed28413cb $type;
}
