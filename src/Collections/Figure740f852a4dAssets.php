<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTO\{
    Figure740f852a4dAssetsItemOption1, Figure740f852a4dAssetsItemOption2, Figure740f852a4dAssetsItemOption3
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Figure740f852a4dAssets extends TypedCollection
{
    #[Discriminator('type')]
    protected Figure740f852a4dAssetsItemOption1|Figure740f852a4dAssetsItemOption2|Figure740f852a4dAssetsItemOption3 $type;
}
