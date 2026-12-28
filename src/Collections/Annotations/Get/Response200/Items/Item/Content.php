<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\Annotations\Get\Response200\Items\Item;

use \ElifeSDK\DTOs\{Code, MathML, Paragraph, Quote, YouTubeVideo};
use \ElifeSDK\DTOs\AnnotationList\V1\ListModel;
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Content extends TypedCollection
{
    #[Discriminator('type')]
    protected Code|ListModel|MathML|Paragraph|Quote|YouTubeVideo $type;
}
