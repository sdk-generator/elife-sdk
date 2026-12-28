<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\Metrics\ByType\ById\Citations\Version\ByVersion\Get\Response200;

use \SDKRuntime\Attributes\{Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required, Range(min: 0)]
    public int $citations;

    #[Required, Length(min: 1)]
    public string $service;

    #[Required]
    public string $uri;
}
