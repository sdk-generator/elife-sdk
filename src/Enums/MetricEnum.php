<?php

declare(strict_types=1);

namespace ElifeSDK\Enums;

/**
 * Used by:
 * - Metrics.ByType.ById.ByMetric.Get.Path.Metric
 */
enum MetricEnum: string
{
    case Downloads = 'downloads';
    case PageViews = 'page-views';
}
