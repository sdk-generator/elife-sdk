<?php
declare(strict_types=1);

namespace ElifeSDK\Enums\Annotations\Get;

enum QueryAccess: string
{
    case PublicModel = 'public';
    case Restricted = 'restricted';
}
