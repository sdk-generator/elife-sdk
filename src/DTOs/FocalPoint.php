<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class FocalPoint extends DTO
{
    #[Required, Range(min: 0, max: 100)]
    public int $x;

    #[Required, Range(min: 0, max: 100)]
    public int $y;
}
