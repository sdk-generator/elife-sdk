<?php
declare(strict_types=1);

namespace ElifeSDK\DTO;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class IIIFImage00be8b1611Size extends DTO
{
    #[Required, Range(min: 1)]
    public int $height;

    #[Required, Range(min: 1)]
    public int $width;
}
