<?php
declare(strict_types=1);

namespace ElifeSDK\Path;

use \ElifeSDK\Enums\Metrics\ByType\ById\Citations\Version\ByVersion\Get\PathType;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Request\UriParams;

final class GetMetricsByTypeByIdCitationsVersionByVersionPath extends UriParams
{
    #[Required]
    public string $id;

    #[Required]
    public PathType $type;

    #[Required, Range(min: 1)]
    public int $version;
}
