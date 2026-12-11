<?php

declare(strict_types=1);

namespace ElifeSDK\Enums\UseDate;

/**
 * Used by:
 * - Covers.Get.Query.Use-date
 * - ReviewedPreprints.Get.Query.Use-date
 * - Search.Get.Query.Use-date
 */
enum CoversEnum: string
{
    case Default_ = 'default';
    case Published = 'published';
}
