<?php
declare(strict_types=1);

namespace ElifeSDK\Query;

use \ElifeSDK\Collections\Strings;
use \ElifeSDK\Enums\Order;
use \SDKRuntime\Attributes\{Range, Wire};
use \SDKRuntime\Request\QueryParams;

final class GetPromotionalCollectionsQuery extends QueryParams
{
    #[Wire('containing[]')]
    public Strings $containing;

    public Order $order;

    #[Range(min: 1)]
    public int $page;

    #[Wire('per-page'), Range(min: 1, max: 100)]
    public int $perPage;

    #[Wire('subject[]')]
    public Strings $subject;
}
