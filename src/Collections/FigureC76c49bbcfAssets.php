<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\FigureC76c49bbcf\Assets\Item\{Option1, Option2, Option3};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class FigureC76c49bbcfAssets extends TypedCollection
{
    #[Discriminator('type')]
    protected Option1|Option2|Option3 $type;
}
