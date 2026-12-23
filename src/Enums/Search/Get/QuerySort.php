<?php
declare(strict_types=1);

namespace ElifeSDK\Enums\Search\Get;

enum QuerySort: string
{
    case Date = 'date';
    case Relevance = 'relevance';
}
