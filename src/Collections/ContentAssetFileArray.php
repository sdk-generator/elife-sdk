<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\ContentAssetFile;
use \TypedArray\TypedCollection;

final class ContentAssetFileArray extends TypedCollection
{
    protected ContentAssetFile $type;
}
