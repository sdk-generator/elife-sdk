<?php
declare(strict_types=1);

namespace ElifeSDK\Path;

use \ElifeSDK\Enums\Metrics\ByType\ById\Citations\Get\PathType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class GetMetricsByTypeByIdCitationsPath extends UriParams
{
    #[Required]
    public string $id;

    #[Required]
    public PathType $type;
}
