<?php
declare(strict_types=1);

namespace ElifeSDK\Query;

use \ElifeSDK\Enums\{AccessLevel, Order, UseDate};
use \SDKRuntime\Attributes\{Range, Required, Wire};
use \SDKRuntime\Request\QueryParams;

final class GetAnnotationsQuery extends QueryParams
{
    #[Required]
    public AccessLevel $access;

    #[Required]
    public string $by;

    public Order $order;

    #[Range(min: 1)]
    public int $page;

    #[Wire('per-page'), Range(min: 1, max: 100)]
    public int $perPage;

    #[Wire('use-date')]
    public UseDate $useDate;
}
