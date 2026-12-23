<?php
declare(strict_types=1);

namespace ElifeSDK\Path;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Request\UriParams;

final class NumberPath extends UriParams
{
    #[Required, Range(min: 1)]
    public int $number;
}
