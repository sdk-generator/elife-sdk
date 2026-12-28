<?php
declare(strict_types=1);

namespace ElifeSDK\Path\Recommendations\ByType;

use \ElifeSDK\Enums\Metrics\ByType\ById\Citations\PathType;
use \SDKRuntime\Request\UriParams;

final class ById extends UriParams
{
    public string $id;

    public PathType $type;
}
