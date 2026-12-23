<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\Enums\Search\Get\QueryElifeAssessmentStrength;
use \TypedArray\TypedCollection;

final class GetSearchQueryElifeAssessmentStrength extends TypedCollection
{
    protected QueryElifeAssessmentStrength $type;
}
