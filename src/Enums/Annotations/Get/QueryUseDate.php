<?php
declare(strict_types=1);

namespace ElifeSDK\Enums\Annotations\Get;

enum QueryUseDate: string
{
    case Created = 'created';
    case Updated = 'updated';
}
