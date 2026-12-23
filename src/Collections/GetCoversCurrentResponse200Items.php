<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\Covers\Current\Get\Response200\Items\Item;
use \TypedArray\TypedCollection;

final class GetCoversCurrentResponse200Items extends TypedCollection
{
    protected Item $type;
}
