<?php
declare(strict_types=1);

namespace ElifeSDK\Query;

use \ElifeSDK\Enums\ReviewedPreprints\Get\{QueryOrder, QueryUseDate};
use \SDKRuntime\Attributes\{Range, Wire};
use \SDKRuntime\Request\QueryParams;

final class GetReviewedPreprintsQuery extends QueryParams
{
    #[Wire('end-date')]
    public string $endDate;

    public QueryOrder $order;

    #[Range(min: 1)]
    public int $page;

    #[Wire('per-page'), Range(min: 1, max: 100)]
    public int $perPage;

    #[Wire('start-date')]
    public string $startDate;

    #[Wire('use-date')]
    public QueryUseDate $useDate;
}
