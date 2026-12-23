<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\{Code, List09c362005e, MathML, Paragraph, QuoteF331c911cf, YouTubeVideoEed28413cb};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class GetAnnotationsResponse200ItemsItemContent extends TypedCollection
{
    #[Discriminator('type')]
    protected Code|List09c362005e|MathML|Paragraph|QuoteF331c911cf|YouTubeVideoEed28413cb $type;
}
