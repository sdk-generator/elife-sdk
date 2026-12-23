<?php
declare(strict_types=1);

namespace ElifeSDK\Query;

use \ElifeSDK\Enums\AnnualReports\Get\QueryOrder;
use \SDKRuntime\Attributes\{Range, Wire};
use \SDKRuntime\Request\QueryParams;

final class GetAnnualReportsQuery extends QueryParams
{
    public QueryOrder $order;

    #[Range(min: 1)]
    public int $page;

    #[Wire('per-page'), Range(min: 1, max: 100)]
    public int $perPage;
}
