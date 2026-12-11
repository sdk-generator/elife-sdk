<?php

declare(strict_types=1);

namespace ElifeSDK\Enums\Type;

/**
 * Used by:
 * - Metrics.ByType.ById.Citations.Get.Path.Type
 * - Metrics.ByType.ById.Citations.Version.ByVersion.Get.Path.Type
 * - Recommendations.ByType.ById.Get.Path.Type
 */
enum IdCitationsEnum: string
{
    case Article = 'article';
}
