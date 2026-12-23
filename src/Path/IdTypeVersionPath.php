<?php
declare(strict_types=1);

namespace ElifeSDK\Path;

use \ElifeSDK\Enums\Type2;
use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Request\UriParams;

final class IdTypeVersionPath extends UriParams
{
    #[Required]
    public string $id;

    #[Required]
    public Type2 $type;

    #[Required, Range(min: 1)]
    public int $version;
}
