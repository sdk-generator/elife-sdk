<?php
declare(strict_types=1);

namespace ElifeSDK\Path\Metrics\ByType\ById\Citations\Version;

use \ElifeSDK\Enums\Metrics\ByType\ById\Citations\Version\ByVersion\PathType;
use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\UriParams;

final class ByVersion extends UriParams
{
    public string $id;

    public PathType $type;

    #[Range(min: 1)]
    public int $version;
}
