<?php
declare(strict_types=1);

namespace ElifeSDK\Enums;

enum AccessLevel: string
{
    case PublicModel = 'public';
    case Restricted = 'restricted';
}
