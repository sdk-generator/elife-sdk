<?php
declare(strict_types=1);

namespace ElifeSDK\Collections\PromotionalCollectionArticleVoRSnippet\ElifeAssessment;

use \ElifeSDK\Enums\HasElifeAssessment\ElifeAssessmentStrength;
use \TypedArray\TypedCollection;

final class Strength extends TypedCollection
{
    protected ElifeAssessmentStrength $type;
}
