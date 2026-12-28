<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Metrics\ByType\ById\ByMetric\Get;

use \ElifeSDK\Collections\Metrics\ByType\ById\ByMetric\Get\Response200\Periods;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    #[Required]
    public Periods $periods;

    #[Required, Range(min: 0)]
    public int $totalPeriods;

    #[Required, Range(min: 0)]
    public int $totalValue;
}
