<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\Metrics\ByType\ById\Citations\Get\Response200\Item;
use \TypedArray\TypedCollection;

final class GetMetricsByTypeByIdCitationsResponse200 extends TypedCollection
{
    protected Item $type;
}
