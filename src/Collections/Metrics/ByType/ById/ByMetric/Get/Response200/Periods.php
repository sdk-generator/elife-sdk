<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\Metrics\ByType\ById\ByMetric\Get\Response200;

use \ElifeSDK\DTOs\Metrics\ByType\ById\ByMetric\Get\Response200\Periods\Item;
use \TypedArray\TypedCollection;

final class Periods extends TypedCollection
{
    protected Item $type;
}
