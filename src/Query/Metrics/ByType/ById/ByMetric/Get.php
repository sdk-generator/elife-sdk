<?php
declare(strict_types=1);

namespace ElifeSDK\Query\Metrics\ByType\ById\ByMetric;

use \ElifeSDK\Enums\QueryOrder;
use \ElifeSDK\Enums\Metrics\ByType\ById\ByMetric\Get\QueryBy;
use \SDKRuntime\Attributes\{Range, Wire};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public QueryBy $by;

    public QueryOrder $order;

    #[Range(min: 1)]
    public int $page;

    #[Wire('per-page'), Range(min: 1, max: 100)]
    public int $perPage;
}
