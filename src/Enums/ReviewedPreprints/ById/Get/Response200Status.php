<?php
declare(strict_types=1);

namespace ElifeSDK\Enums\ReviewedPreprints\ById\Get;

enum Response200Status: string
{
    case FinalModel = 'final';
    case Reviewed = 'reviewed';
}
