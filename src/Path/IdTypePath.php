<?php
declare(strict_types=1);

namespace ElifeSDK\Path;

use \ElifeSDK\Enums\Type2;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class IdTypePath extends UriParams
{
    #[Required]
    public string $id;

    #[Required]
    public Type2 $type;
}
