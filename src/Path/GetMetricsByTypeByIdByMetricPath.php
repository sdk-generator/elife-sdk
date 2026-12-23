<?php
declare(strict_types=1);

namespace ElifeSDK\Path;

use \ElifeSDK\Enums\Metrics\ByType\ById\ByMetric\Get\{PathMetric, PathType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class GetMetricsByTypeByIdByMetricPath extends UriParams
{
    #[Required]
    public string $id;

    #[Required]
    public PathMetric $metric;

    #[Required]
    public PathType $type;
}
