<?php
declare(strict_types=1);

namespace ElifeSDK\Enums\People\ById\Get\Response200\EmailAddresses;

enum ItemAccess: string
{
    case PublicModel = 'public';
    case Restricted = 'restricted';
}
