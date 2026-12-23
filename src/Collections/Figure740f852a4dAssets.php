<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\Figure740f852a4d\Assets\Item\{Option1, Option2, Option3};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Figure740f852a4dAssets extends TypedCollection
{
    #[Discriminator('type')]
    protected Option1|Option2|Option3 $type;
}
