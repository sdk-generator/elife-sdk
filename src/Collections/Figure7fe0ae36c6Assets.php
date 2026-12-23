<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTO\{
    Figure7fe0ae36c6AssetsItemOption1, Figure7fe0ae36c6AssetsItemOption2, Figure7fe0ae36c6AssetsItemOption3
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Figure7fe0ae36c6Assets extends TypedCollection
{
    #[Discriminator('type')]
    protected Figure7fe0ae36c6AssetsItemOption1|Figure7fe0ae36c6AssetsItemOption2|Figure7fe0ae36c6AssetsItemOption3 $type;
}
