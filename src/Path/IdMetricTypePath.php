<?php
declare(strict_types=1);

namespace ElifeSDK\Path;

use \ElifeSDK\Enums\{Metric, Type3};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class IdMetricTypePath extends UriParams
{
    #[Required]
    public string $id;

    #[Required]
    public Metric $metric;

    #[Required]
    public Type3 $type;
}
