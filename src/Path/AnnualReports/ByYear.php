<?php
declare(strict_types=1);

namespace ElifeSDK\Path\AnnualReports;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\UriParams;

final class ByYear extends UriParams
{
    #[Range(min: 2012)]
    public int $year;
}
