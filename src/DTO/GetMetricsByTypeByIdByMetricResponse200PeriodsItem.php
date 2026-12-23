<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class GetMetricsByTypeByIdByMetricResponse200PeriodsItem extends DTO
{
    #[Required]
    public string $period;

    #[Required, Range(min: 0)]
    public int $value;
}
