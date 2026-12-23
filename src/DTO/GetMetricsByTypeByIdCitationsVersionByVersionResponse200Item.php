<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class GetMetricsByTypeByIdCitationsVersionByVersionResponse200Item extends DTO
{
    #[Required, Range(min: 0)]
    public int $citations;

    #[Required, Length(min: 1)]
    public string $service;

    #[Required]
    public string $uri;
}
