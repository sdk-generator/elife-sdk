<?php
declare(strict_types=1);

namespace ElifeSDK\Path;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Request\UriParams;

final class IdVersionPath extends UriParams
{
    #[Required]
    public int $id;

    #[Required, Range(min: 1)]
    public int $version;
}
