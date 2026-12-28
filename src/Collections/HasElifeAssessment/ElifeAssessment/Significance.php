<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\HasElifeAssessment\ElifeAssessment;

use \ElifeSDK\Enums\HasElifeAssessment\ElifeAssessmentSignificance;
use \TypedArray\TypedCollection;

final class Significance extends TypedCollection
{
    protected ElifeAssessmentSignificance $type;
}
