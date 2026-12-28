<?php
declare(strict_types=1);

namespace ElifeSDK\Query\Search;

use \ElifeSDK\Collections\Strings;
use \ElifeSDK\Collections\Search\Get\Query\{ElifeAssessmentSignificance, ElifeAssessmentStrength, Type};
use \ElifeSDK\Enums\{QueryOrder, QueryUseDate};
use \ElifeSDK\Enums\Search\Get\QuerySort;
use \SDKRuntime\Attributes\{Range, Required, Wire};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Wire('elifeAssessmentSignificance[]')]
    public ElifeAssessmentSignificance $elifeAssessmentSignificance;

    #[Wire('elifeAssessmentStrength[]')]
    public ElifeAssessmentStrength $elifeAssessmentStrength;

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
    public Type $type;

    #[Wire('use-date')]
    public QueryUseDate $useDate;
}
