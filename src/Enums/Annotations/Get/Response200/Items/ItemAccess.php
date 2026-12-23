<?php
declare(strict_types=1);

namespace ElifeSDK\Enums\Annotations\Get\Response200\Items;

enum ItemAccess: string
{
    case PublicModel = 'public';
    case Restricted = 'restricted';
}
