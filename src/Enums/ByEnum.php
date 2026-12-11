<?php

declare(strict_types=1);

namespace ElifeSDK\Enums;

/**
 * Used by:
 * - Metrics.ByType.ById.ByMetric.Get.Query.By
 */
enum ByEnum: string
{
    case Day = 'day';
    case Month = 'month';
}
