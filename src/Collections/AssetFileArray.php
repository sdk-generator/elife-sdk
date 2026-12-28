<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\AssetFile;
use \TypedArray\TypedCollection;

final class AssetFileArray extends TypedCollection
{
    protected AssetFile $type;
}
