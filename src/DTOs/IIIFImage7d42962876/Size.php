<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs\IIIFImage7d42962876;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class Size extends DTO
{
    #[Required, Range(min: 1)]
    public int $height;

    #[Required, Range(min: 1)]
    public int $width;
}
