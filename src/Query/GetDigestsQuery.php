<?php
declare(strict_types=1);

namespace ElifeSDK\Query;

use \ElifeSDK\Enums\Digests\Get\QueryOrder;
use \SDKRuntime\Attributes\{Range, Wire};
use \SDKRuntime\Request\QueryParams;

final class GetDigestsQuery extends QueryParams
{
    public QueryOrder $order;

    #[Range(min: 1)]
    public int $page;

    #[Wire('per-page'), Range(min: 1, max: 100)]
    public int $perPage;
}
