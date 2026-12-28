<?php
declare(strict_types=1);

namespace ElifeSDK\Path\Articles\ById\Versions;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\UriParams;

final class ByVersion extends UriParams
{
    public int $id;

    #[Range(min: 1)]
    public int $version;
}
