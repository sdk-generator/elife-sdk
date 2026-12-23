<?php
declare(strict_types=1);

namespace ElifeSDK\Query;

use \ElifeSDK\Collections\{
    GetSearchQueryElifeAssessmentSignificance, GetSearchQueryElifeAssessmentStrength, GetSearchQueryType, Strings
};
use \ElifeSDK\Enums\Search\Get\{QueryOrder, QuerySort, QueryUseDate};
use \SDKRuntime\Attributes\{Range, Required, Wire};
use \SDKRuntime\Request\QueryParams;

final class GetSearchQuery extends QueryParams
{
    #[Wire('elifeAssessmentSignificance[]')]
    public GetSearchQueryElifeAssessmentSignificance $elifeAssessmentSignificance;

    #[Wire('elifeAssessmentStrength[]')]
    public GetSearchQueryElifeAssessmentStrength $elifeAssessmentStrength;

    #[Wire('end-date')]
    public string $endDate;

    #[Required]
    public string $for;

    public QueryOrder $order;

    #[Range(min: 1)]
    public int $page;

    #[Wire('per-page'), Range(min: 1, max: 100)]
    public int $perPage;

    public QuerySort $sort;

    #[Wire('start-date')]
    public string $startDate;

    #[Wire('subject[]')]
    public Strings $subject;

    #[Wire('type[]')]
    public GetSearchQueryType $type;

    #[Wire('use-date')]
    public QueryUseDate $useDate;
}
