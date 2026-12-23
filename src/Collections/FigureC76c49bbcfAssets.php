<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTO\{
    FigureC76c49bbcfAssetsItemOption1, FigureC76c49bbcfAssetsItemOption2, FigureC76c49bbcfAssetsItemOption3
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class FigureC76c49bbcfAssets extends TypedCollection
{
    #[Discriminator('type')]
    protected FigureC76c49bbcfAssetsItemOption1|FigureC76c49bbcfAssetsItemOption2|FigureC76c49bbcfAssetsItemOption3 $type;
}
