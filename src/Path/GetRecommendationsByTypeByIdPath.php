<?php
declare(strict_types=1);

namespace ElifeSDK\Path;

use \ElifeSDK\Enums\Recommendations\ByType\ById\Get\PathType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class GetRecommendationsByTypeByIdPath extends UriParams
{
    #[Required]
    public string $id;

    #[Required]
    public PathType $type;
}
