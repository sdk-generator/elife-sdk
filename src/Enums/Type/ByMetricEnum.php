<?php

declare(strict_types=1);

namespace ElifeSDK\Enums\Type;

/**
 * Used by:
 * - Metrics.ByType.ById.ByMetric.Get.Path.Type
 */
enum ByMetricEnum: string
{
    case Article = 'article';
    case BlogArticle = 'blog-article';
    case Collection = 'collection';
    case Digest = 'digest';
    case Event = 'event';
    case Interview = 'interview';
    case LabsPost = 'labs-post';
    case PressPackage = 'press-package';
}
