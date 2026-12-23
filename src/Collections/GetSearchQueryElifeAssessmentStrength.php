<?php
declare(strict_types=1);

namespace ElifeSDK\Collections;

use \ElifeSDK\Enums\ElifeAssessmentStrength;
use \TypedArray\TypedCollection;

final class GetSearchQueryElifeAssessmentStrength extends TypedCollection
{
    protected ElifeAssessmentStrength $type;
}
