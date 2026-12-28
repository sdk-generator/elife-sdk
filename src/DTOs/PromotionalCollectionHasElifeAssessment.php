<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\DTOs\PromotionalCollectionArticleVoRSnippet\ElifeAssessment;
use \SDKRuntime\Models\DTO;

final class PromotionalCollectionHasElifeAssessment extends DTO
{
    public ElifeAssessment $elifeAssessment;
}
