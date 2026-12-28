<?php
declare(strict_types=1);

namespace ElifeSDK\Enums\HasElifeAssessment;

enum ElifeAssessmentSignificance: string
{
    case Fundamental = 'fundamental';
    case Important = 'important';
    case Landmark = 'landmark';
    case Useful = 'useful';
    case Valuable = 'valuable';
}
