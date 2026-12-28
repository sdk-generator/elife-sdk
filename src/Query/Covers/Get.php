<?php
declare(strict_types=1);

namespace ElifeSDK\Query\Covers;

use \ElifeSDK\Enums\{QueryOrder, QueryUseDate};
use \ElifeSDK\Enums\Covers\Get\QuerySort;
use \SDKRuntime\Attributes\{Range, Wire};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Wire('end-date')]
    public string $endDate;

    public QueryOrder $order;

    #[Range(min: 1)]
    public int $page;

    #[Wire('per-page'), Range(min: 1, max: 100)]
    public int $perPage;

    public QuerySort $sort;

    #[Wire('start-date')]
    public string $startDate;

    #[Wire('use-date')]
    public QueryUseDate $useDate;
}
