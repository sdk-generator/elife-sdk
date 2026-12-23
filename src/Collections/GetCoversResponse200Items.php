<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\Covers\Get\Response200\Items\Item;
use \TypedArray\TypedCollection;

final class GetCoversResponse200Items extends TypedCollection
{
    protected Item $type;
}
