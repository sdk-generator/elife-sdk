<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Metrics\ByType\ById\ByMetric\Get;

use \ElifeSDK\Collections\GetMetricsByTypeByIdByMetricResponse200Periods;
use \SDKRuntime\Attributes\{Range, Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"periods":{"uniqueItems":true}}}')]
final class Response200 extends DTO
{
    #[Required]
    public GetMetricsByTypeByIdByMetricResponse200Periods $periods;

    #[Required, Range(min: 0)]
    public int $totalPeriods;

    #[Required, Range(min: 0)]
    public int $totalValue;
}
