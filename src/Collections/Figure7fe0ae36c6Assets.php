<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\Figure7fe0ae36c6\Assets\Item\{Option1, Option2, Option3};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Figure7fe0ae36c6Assets extends TypedCollection
{
    #[Discriminator('type')]
    protected Option1|Option2|Option3 $type;
}
