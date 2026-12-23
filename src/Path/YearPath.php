<?php
declare(strict_types=1);

namespace ElifeSDK\Path;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Request\UriParams;

final class YearPath extends UriParams
{
    #[Required, Range(min: 2012)]
    public int $year;
}
