<?php
declare(strict_types=1);

namespace ElifeSDK\Path\Metrics\ByType\ById;

use \ElifeSDK\Enums\Metrics\ByType\ById\Citations\PathType;
use \SDKRuntime\Request\UriParams;

final class Citations extends UriParams
{
    public string $id;

    public PathType $type;
}
