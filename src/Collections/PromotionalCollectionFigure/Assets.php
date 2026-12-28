<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\PromotionalCollectionFigure;

use \ElifeSDK\DTOs\PromotionalCollectionFigure\Assets\Item\{Option1, Option2, Option3};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Assets extends TypedCollection
{
    #[Discriminator('type')]
    protected Option1|Option2|Option3 $type;
}
