<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\DTOs\Metrics\ByType\ById\ByMetric\Get\Response200\Periods\Item;
use \TypedArray\TypedCollection;

final class GetMetricsByTypeByIdByMetricResponse200Periods extends TypedCollection
{
    protected Item $type;
}
