<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Metrics\ByType\ById\ByMetric\Get\Response200\Periods;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public string $period;

    #[Required, Range(min: 0)]
    public int $value;
}
