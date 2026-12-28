<?php
declare(strict_types=1);

namespace ElifeSDK\Enums\Search\Get;

enum QueryUseDate: string
{
    case DefaultModel = 'default';
    case Published = 'published';
}
