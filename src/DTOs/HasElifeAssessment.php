<?php
declare(strict_types=1);

namespace ElifeSDK\DTOs;

use \ElifeSDK\DTOs\HasElifeAssessment\ElifeAssessment;
use \SDKRuntime\Models\DTO;

final class HasElifeAssessment extends DTO
{
    public ElifeAssessment $elifeAssessment;
}
