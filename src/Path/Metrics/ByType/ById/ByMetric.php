<?php
declare(strict_types=1);

namespace ElifeSDK\Path\Metrics\ByType\ById;

use \ElifeSDK\Enums\Metrics\ByType\ById\ByMetric\{PathMetric, PathType};
use \SDKRuntime\Request\UriParams;

final class ByMetric extends UriParams
{
    public string $id;

    public PathMetric $metric;

    public PathType $type;
}
