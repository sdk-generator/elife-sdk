<?php
declare(strict_types=1);

namespace ElifeSDK\Query;

use \ElifeSDK\Enums\JobAdverts\Get\{QueryOrder, QueryShow};
use \SDKRuntime\Attributes\{Range, Wire};
use \SDKRuntime\Request\QueryParams;

final class GetJobAdvertsQuery extends QueryParams
{
    public QueryOrder $order;

    #[Range(min: 1)]
    public int $page;

    #[Wire('per-page'), Range(min: 1, max: 100)]
    public int $perPage;

    public QueryShow $show;
}
