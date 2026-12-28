<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\ContentFigure;

use \ElifeSDK\DTOs\ContentFigure\Assets\Item\{Option1, Option2, Option3};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Assets extends TypedCollection
{
    #[Discriminator('type')]
    protected Option1|Option2|Option3 $type;
}
