<?php
declare(strict_types=1);

namespace ElifeSDK\Enums;

enum GetSearchQueryElifeAssessmentSignificanceItem: string
{
    case Fundamental = 'fundamental';
    case Important = 'important';
    case Landmark = 'landmark';
    case NotApplicable = 'not-applicable';
    case NotAssigned = 'not-assigned';
    case Useful = 'useful';
    case Valuable = 'valuable';
}
