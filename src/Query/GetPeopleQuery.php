<?php
declare(strict_types=1);

namespace ElifeSDK\Query;

use \ElifeSDK\Collections\Strings;
use \ElifeSDK\Enums\People\Get\QueryOrder;
use \SDKRuntime\Attributes\{Range, Wire};
use \SDKRuntime\Request\QueryParams;

final class GetPeopleQuery extends QueryParams
{
    public QueryOrder $order;

    #[Range(min: 1)]
    public int $page;

    #[Wire('per-page'), Range(min: 1, max: 100)]
    public int $perPage;

    #[Wire('subject[]')]
    public Strings $subject;

    #[Wire('type[]')]
    public Strings $type;
}
