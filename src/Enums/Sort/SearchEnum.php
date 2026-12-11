<?php

declare(strict_types=1);

namespace ElifeSDK\Enums\Sort;

/**
 * Used by:
 * - Search.Get.Query.Sort
 */
enum SearchEnum: string
{
    case Date = 'date';
    case Relevance = 'relevance';
}
