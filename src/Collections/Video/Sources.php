<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\Video;

use \ElifeSDK\DTOs\Video\Sources\Item;
use \TypedArray\TypedCollection;

final class Sources extends TypedCollection
{
    protected Item $type;
}
