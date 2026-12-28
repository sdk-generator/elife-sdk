<?php
declare(strict_types=1);

namespace ElifeSDK\Query\Annotations;

use \ElifeSDK\Enums\QueryOrder;
use \ElifeSDK\Enums\Annotations\Get\{QueryAccess, QueryUseDate};
use \SDKRuntime\Attributes\{Range, Required, Wire};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public QueryAccess $access;

    #[Required]
    public string $by;

    public QueryOrder $order;

    #[Range(min: 1)]
    public int $page;

    #[Wire('per-page'), Range(min: 1, max: 100)]
    public int $perPage;

    #[Wire('use-date')]
    public QueryUseDate $useDate;
}
