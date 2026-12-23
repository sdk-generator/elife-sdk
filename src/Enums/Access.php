<?php
declare(strict_types=1);

namespace ElifeSDK\Enums;

enum Access: string
{
    case PublicModel = 'public';
    case Restricted = 'restricted';
}
