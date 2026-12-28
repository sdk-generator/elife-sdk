<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\Metrics\ByType\ById\Citations\Version\ByVersion\Get;

use \ElifeSDK\DTOs\Metrics\ByType\ById\Citations\Version\ByVersion\Get\Response200\Item;
use \TypedArray\TypedCollection;

final class Response200 extends TypedCollection
{
    protected Item $type;
}
