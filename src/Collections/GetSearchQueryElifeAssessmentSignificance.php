<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\Enums\ElifeAssessmentSignificance;
use \TypedArray\TypedCollection;

final class GetSearchQueryElifeAssessmentSignificance extends TypedCollection
{
    protected ElifeAssessmentSignificance $type;
}
