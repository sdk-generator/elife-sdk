<?php
declare(strict_types=1);

namespace ElifeSDK\Enums\HasElifeAssessment;

enum ElifeAssessmentStrength: string
{
    case Compelling = 'compelling';
    case Convincing = 'convincing';
    case Exceptional = 'exceptional';
    case Inadequate = 'inadequate';
    case Incomplete = 'incomplete';
    case Solid = 'solid';
}
