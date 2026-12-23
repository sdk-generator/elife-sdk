<?php
declare(strict_types=1);

namespace ElifeSDK\Query;

use \ElifeSDK\Enums\{Order, Sort, UseDate2};
use \SDKRuntime\Attributes\{Range, Wire};
use \SDKRuntime\Request\QueryParams;

final class GetCoversQuery extends QueryParams
{
    #[Wire('end-date')]
    public string $endDate;

    public Order $order;

    #[Range(min: 1)]
    public int $page;

    #[Wire('per-page'), Range(min: 1, max: 100)]
    public int $perPage;

    public Sort $sort;

    #[Wire('start-date')]
    public string $startDate;

    #[Wire('use-date')]
    public UseDate2 $useDate;
}
