<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\Annotations\Get\Response200\Items\Item;
use \TypedArray\TypedCollection;

final class GetAnnotationsResponse200Items extends TypedCollection
{
    protected Item $type;
}
