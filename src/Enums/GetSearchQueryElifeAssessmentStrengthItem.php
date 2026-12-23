<?php
declare(strict_types=1);

namespace ElifeSDK\Enums;

enum GetSearchQueryElifeAssessmentStrengthItem: string
{
    case Compelling = 'compelling';
    case Convincing = 'convincing';
    case Exceptional = 'exceptional';
    case Inadequate = 'inadequate';
    case Incomplete = 'incomplete';
    case NotApplicable = 'not-applicable';
    case NotAssigned = 'not-assigned';
    case Solid = 'solid';
}
