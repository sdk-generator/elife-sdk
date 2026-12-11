<?php

declare(strict_types=1);

namespace ElifeSDK\Enums\Sort;

/**
 * Used by:
 * - Covers.Get.Query.Sort
 */
enum CoversEnum: string
{
    case Date = 'date';
    case PageViews = 'page-views';
}
